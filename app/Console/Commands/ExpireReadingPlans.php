<?php

namespace App\Console\Commands;

use App\Enums\ReadingPlanStatus;
use App\Models\ReadingPlan;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ExpireReadingPlans extends Command
{
    protected $signature = 'reading-plans:expire';

    protected $description = '期限切れの読書計画を失効させる';

    public function handle()
    {
        $today = Carbon::today();

        ReadingPlan::query()
            ->where('status', ReadingPlanStatus::Planned)
            ->whereDate('target_date', '<', $today)
            ->update([
                'status' => ReadingPlanStatus::Overdue,
            ]);

        return self::SUCCESS;
    }
}
