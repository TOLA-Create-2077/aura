<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // 🟢 Update Analytics Cache រាល់ ៣០ នាទី
        $schedule->command('analytics:update')->everyThirtyMinutes();

        // 🟢 Clear Cache រាល់ថ្ងៃ
        $schedule->command('cache:clear')->daily();

        // 🟢 Clear View Cache រាល់ថ្ងៃ
        $schedule->command('view:clear')->daily();

        // 🟢 Clear Config Cache រាល់ថ្ងៃ
        $schedule->command('config:clear')->daily();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}