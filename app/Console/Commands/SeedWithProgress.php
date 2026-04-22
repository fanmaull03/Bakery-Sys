<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class SeedWithProgress extends Command
{
  protected $signature = 'db:seed-optimized {--class=BakerySeeder}';
  protected $description = 'Seed database dengan optimasi untuk laptop kentang';

  public function handle()
  {
    // Set time limit unlimited
    set_time_limit(0);
    ini_set('memory_limit', '512M');

    // Disable query log untuk performa
    DB::connection()->disableQueryLog();

    $this->info('🚀 Starting optimized seeding...');
    $this->info('⏱️  Time limit: Unlimited');
    $this->info('💾 Memory limit: 512M');
    $this->newLine();

    $class = $this->option('class');

    try {
      $startTime = microtime(true);

      Artisan::call('db:seed', [
        '--class' => $class,
      ]);

      $endTime = microtime(true);
      $duration = round($endTime - $startTime, 2);

      $this->newLine();
      $this->info("✅ Seeding completed in {$duration} seconds");

    } catch (\Exception $e) {
      $this->error('❌ Seeding failed: ' . $e->getMessage());
      return 1;
    }

    return 0;
  }
}
