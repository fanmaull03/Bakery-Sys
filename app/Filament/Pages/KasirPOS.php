<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\User;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Notification;
use Livewire\Attributes\Computed;

class KasirPOS extends Page
{
  protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

  protected static string $view = 'filament.pages.kasir-pos';

  protected static ?string $title = 'Point of Sales';

  // Route path untuk halaman ini di panel kasir
  protected static string $routePath = 'dashboard';

  // Lazy load products untuk performa lebih baik
  protected $queryString = ['search'];

  // Hanya Kasir yang bisa akses
  public static function canAccess(): bool
  {
    /** @var User|null $user */
    $user = \Illuminate\Support\Facades\Auth::user();
    return $user instanceof User && $user->isKasir();
  }

  public static function shouldRegisterNavigation(): bool
  {
    return false; // Ini jadi home page, ga perlu di menu
  }

  public $cart = [];
  public $search = '';
  public $customer_name = '';
  public $payment_amount = 0;
  public $payment_method = 'cash';

  // Cache products to avoid re-querying
  protected $cachedProducts = null;

  public function mount()
  {
    $this->cart = [];
  }

  #[Computed]
  public function products()
  {
    // Cache dengan Livewire Computed untuk menghindari query berulang
    return Product::where('stock', '>', 0)
      ->when($this->search, function ($query) {
        $query->where(function ($q) {
          $q->where('name', 'like', '%' . $this->search . '%')
            ->orWhere('sku', 'like', '%' . $this->search . '%');
        });
      })
      ->select('id', 'name', 'sku', 'price', 'stock', 'image')
      ->orderBy('name')
      ->get();
  }

  public function addToCart($productId)
  {
    $product = Product::select('id', 'name', 'price', 'stock')->find($productId);

    if (!$product || $product->stock <= 0) {
      $this->dispatch('notify', [
        'type' => 'error',
        'message' => 'Produk tidak tersedia atau stok habis.'
      ]);
      return;
    }

    if (isset($this->cart[$productId])) {
      // Cek stok
      if ($this->cart[$productId]['quantity'] >= $product->stock) {
        $this->dispatch('notify', [
          'type' => 'warning',
          'message' => 'Stok produk hanya tersedia ' . $product->stock . ' unit.'
        ]);
        return;
      }
      $this->cart[$productId]['quantity']++;
    } else {
      $this->cart[$productId] = [
        'id' => $product->id,
        'name' => $product->name,
        'price' => $product->price,
        'quantity' => 1,
        'stock' => $product->stock,
      ];
    }

    // Notifikasi ringan tanpa server round-trip
    $this->dispatch('notify', [
      'type' => 'success',
      'message' => $product->name . ' ditambahkan'
    ]);
  }

  public function updateQuantity($productId, $quantity)
  {
    if ($quantity <= 0) {
      unset($this->cart[$productId]);
      return;
    }

    $product = Product::select('stock')->find($productId);
    if ($quantity > $product->stock) {
      $this->dispatch('notify', [
        'type' => 'warning',
        'message' => 'Stok hanya tersedia ' . $product->stock . ' unit.'
      ]);
      return;
    }

    $this->cart[$productId]['quantity'] = $quantity;
  }

  public function removeFromCart($productId)
  {
    unset($this->cart[$productId]);

    $this->dispatch('notify', [
      'type' => 'success',
      'message' => 'Item dihapus'
    ]);
  }

  public function clearCart()
  {
    $this->cart = [];
    $this->customer_name = '';
    $this->payment_amount = 0;
    $this->payment_method = 'cash';

    $this->dispatch('notify', [
      'type' => 'success',
      'message' => 'Keranjang dikosongkan'
    ]);
  }

  #[Computed]
  public function subtotal()
  {
    return collect($this->cart)->sum(fn($item) => $item['price'] * $item['quantity']);
  }

  #[Computed]
  public function change()
  {
    return max(0, $this->payment_amount - $this->subtotal);
  }

  public function openCheckout()
  {
    if (empty($this->cart)) {
      Notification::make()
        ->title('Keranjang Kosong')
        ->body('Tambahkan produk terlebih dahulu.')
        ->warning()
        ->send();
      return;
    }

    $this->payment_amount = $this->subtotal;
    $this->dispatch('open-modal', id: 'checkout-modal');
  }

  public function processCheckout()
  {
    if (empty($this->cart)) {
      Notification::make()
        ->title('Keranjang Kosong')
        ->danger()
        ->send();
      return;
    }

    if ($this->payment_amount < $this->subtotal) {
      Notification::make()
        ->title('Pembayaran Kurang')
        ->body('Jumlah pembayaran harus minimal Rp ' . number_format($this->subtotal, 0, ',', '.'))
        ->danger()
        ->send();
      return;
    }

    DB::beginTransaction();

    try {
      // Create Sale with pending status first
      $sale = Sale::create([
        'customer_name' => $this->customer_name ?: 'Walk-in Customer',
        'total_amount' => $this->subtotal,
        'payment_amount' => $this->payment_amount,
        'change_amount' => $this->change,
        'payment_method' => $this->payment_method,
        'status' => 'pending', // Buat pending dulu
        'user_id' => \Illuminate\Support\Facades\Auth::id(),
      ]);

      // Create Sale Items
      foreach ($this->cart as $item) {
        SaleItem::create([
          'sale_id' => $sale->id,
          'product_id' => $item['id'],
          'quantity' => $item['quantity'],
          'unit_price' => $item['price'],
          'subtotal' => $item['price'] * $item['quantity'],
        ]);
      }

      // Update status to completed - ini akan trigger Observer untuk reduce stock
      $sale->update(['status' => 'completed']);

      DB::commit();

      Notification::make()
        ->title('Transaksi Berhasil!')
        ->body('Total: Rp ' . number_format($this->subtotal, 0, ',', '.') . ' | Kembalian: Rp ' . number_format($this->change, 0, ',', '.'))
        ->success()
        ->duration(5000)
        ->send();

      // Reset
      $this->clearCart();
      $this->dispatch('close-modal', id: 'checkout-modal');

      // Redirect to print (optional)
      // return redirect()->route('sales.print', $sale->id);

    } catch (\Exception $e) {
      DB::rollBack();

      Notification::make()
        ->title('Transaksi Gagal')
        ->body($e->getMessage())
        ->danger()
        ->send();
    }
  }
}
