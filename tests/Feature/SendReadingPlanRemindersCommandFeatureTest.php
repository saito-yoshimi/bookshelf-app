<?php

namespace Tests\Feature;

use App\Enums\ReadingPlanStatus;
use App\Models\Book;
use App\Models\ReadingPlan;
use App\Models\User;
use App\Notifications\ReadingPlanReminderNotification;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SendReadingPlanRemindersCommandFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_3日前通知が送信される()
    {
        Notification::fake();

        Carbon::setTestNow('2026-11-29');

        $user = User::factory()->create();

        $book = Book::factory()->create();

        $plan = ReadingPlan::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'target_date' => '2026-12-02', // 3日後
        ]);

        $this->artisan('reading-plans:remind');

        Notification::assertSentTo(
            $user,
            ReadingPlanReminderNotification::class,
            function ($notification) {
                return true;
            }
        );
    }

    public function test_当日通知が送信される(): void
    {
        Notification::fake();

        Carbon::setTestNow('2026-11-29');

        $user = User::factory()->create();

        $book = Book::factory()->create();

        $plan = ReadingPlan::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'target_date' => '2026-11-29',
        ]);

        $this->artisan('reading-plans:remind');

        Notification::assertSentTo(
            $user,
            ReadingPlanReminderNotification::class,
            function ($notification) use ($plan, $user) {

                $data = $notification->toArray($user);

                return $data['reading_plan_id'] === $plan->id
                    && $data['timing'] === 'on_due_date';
            }
        );
    }

    public function test_3日超過通知が送信される(): void
    {
        Notification::fake();

        Carbon::setTestNow('2026-11-29');

        $user = User::factory()->create();

        $book = Book::factory()->create();

        $plan = ReadingPlan::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'target_date' => '2026-11-26',
        ]);

        $this->artisan('reading-plans:remind');

        Notification::assertSentTo(
            $user,
            ReadingPlanReminderNotification::class,
            function ($notification) use ($plan, $user) {

                $data = $notification->toArray($user);

                return $data['reading_plan_id'] === $plan->id
                    && $data['timing'] === 'three_days_after';
            }
        );
    }

    public function test_対象外の日は通知されない(): void
    {
        Notification::fake();

        Carbon::setTestNow('2026-11-29');

        $user = User::factory()->create();

        $book = Book::factory()->create();

        ReadingPlan::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'target_date' => '2026-12-10',
        ]);

        $this->artisan('reading-plans:remind');

        Notification::assertNothingSent();
    }

    public function test_同じ通知は重複作成されない(): void
    {
        Carbon::setTestNow('2026-11-29');

        $user = User::factory()->create();

        $book = Book::factory()->create();

        ReadingPlan::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'target_date' => '2026-12-02',
        ]);

        $this->artisan('reading-plans:remind');
        $this->artisan('reading-plans:remind');

        $this->assertDatabaseCount(
            'notifications',
            1
        );
    }

    public function test_期限超過の読書計画は自動失効になる(): void
    {
        Carbon::setTestNow('2026-11-29');

        $plan = ReadingPlan::factory()->create([
            'target_date' => '2026-11-28',
            'status' => ReadingPlanStatus::Planned,
        ]);

        $this->artisan('reading-plans:expire');

        $this->assertDatabaseHas(
            'reading_plans',
            [
                'id' => $plan->id,
                'status' => ReadingPlanStatus::Overdue->value,
            ]
        );
    }

    public function test_当日の読書計画は失効しない(): void
    {
        Carbon::setTestNow('2026-11-29');

        $plan = ReadingPlan::factory()->create([
            'target_date' => '2026-11-29',
            'status' => ReadingPlanStatus::Planned,
        ]);

        $this->artisan('reading-plans:expire');

        $this->assertDatabaseHas(
            'reading_plans',
            [
                'id' => $plan->id,
                'status' => ReadingPlanStatus::Planned->value,
            ]
        );
    }

    public function test_複数の期限切れ読書計画を失効できる(): void
    {
        Carbon::setTestNow('2026-11-29');

        ReadingPlan::factory()->count(3)->create([
            'target_date' => '2026-11-20',
            'status' => ReadingPlanStatus::Planned,
        ]);

        $this->artisan('reading-plans:expire');

        $this->assertDatabaseCount(
            'reading_plans',
            3
        );

        $this->assertEquals(
            3,
            ReadingPlan::where(
                'status',
                ReadingPlanStatus::Overdue
            )->count()
        );
    }
}
