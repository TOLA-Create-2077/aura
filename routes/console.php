<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Scheduled Commands
|--------------------------------------------------------------------------
*/

// 🟢 Update Analytics Cache រាល់ ១ នាទី (សម្រាប់ Realtime)
Schedule::command('analytics:update')->everyMinute();

// 🟢 Clear Application Cache រាល់ថ្ងៃម៉ោង 00:00
Schedule::command('cache:clear')->daily();

// 🟢 Clear View Cache រាល់ថ្ងៃម៉ោង 00:00
Schedule::command('view:clear')->daily();

// 🟢 Clear Config Cache រាល់ថ្ងៃម៉ោង 00:00
Schedule::command('config:clear')->daily();