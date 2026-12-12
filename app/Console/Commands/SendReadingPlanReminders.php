<?php

namespace App\Console\Commands;

use App\Models\ReadingPlan;
use App\Notifications\ReadingPlanReminderNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendReadingPlanReminders extends Command
{
    protected $signature = 'reading-plans:remind';

    protected $description = '読書計画のリマインド通知';

    public function handle()
    {
        $today = Carbon::today();

        ReadingPlan::with([
            'user',
            'book',
        ])->get()->each(function ($plan) use ($today) {

            $targetDate = Carbon::parse(
                $plan->target_date
            );

            // 3日前
            if ($targetDate->copy()->subDays(3)->isSameDay($today)) {

                $exists = $plan->user
                    ->notifications()
                    ->where('type', ReadingPlanReminderNotification::class)
                    ->where('data->reading_plan_id', $plan->id)
                    ->where('data->timing', 'three_days_before')
                    ->exists();

                if (! $exists) {

                    $plan->user->notify(
                        new ReadingPlanReminderNotification(
                            $plan,
                            '読書期限まであと3日です。',
                            'three_days_before'
                        )
                    );
                }
            }

            // 当日
            if ($targetDate->isSameDay($today)) {

                $exists = $plan->user
                    ->notifications()
                    ->where('type', ReadingPlanReminderNotification::class)
                    ->where('data->reading_plan_id', $plan->id)
                    ->where('data->timing', 'on_due_date')
                    ->exists();

                if (! $exists) {

                    $plan->user->notify(
                        new ReadingPlanReminderNotification(
                            $plan,
                            '本日が読書期限です。',
                            'on_due_date'
                        )
                    );
                }
            }

            // 3日超過
            if (
                $targetDate->copy()
                    ->addDays(3)
                    ->isSameDay($today)
            ) {

                $exists = $plan->user
                    ->notifications()
                    ->where('type', ReadingPlanReminderNotification::class)
                    ->where('data->reading_plan_id', $plan->id)
                    ->where('data->timing', 'three_days_after')
                    ->exists();

                if (! $exists) {

                    $plan->user->notify(
                        new ReadingPlanReminderNotification(
                            $plan,
                            '期限を3日超過しています。',
                            'three_days_after'
                        )
                    );
                }
            }

        });

        return self::SUCCESS;
    }
}
