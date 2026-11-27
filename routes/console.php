<?php

use Illuminate\Foundation\Console\ClosureCommand;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\WorkOrder;

Artisan::command('inspire', function () {
    /** @var ClosureCommand $this */
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    WorkOrder::where('current_step', 'acknowledgement')
        ->whereNotNull('acknowledgement_due_at')
        ->where('acknowledgement_due_at', '<=', now())
        ->update(['status' => 'completed', 'current_step' => null, 'closed_at' => now(), 'updated_at' => now()]);
})->hourly()->name('close-expired-work-order-acknowledgements')->withoutOverlapping();
