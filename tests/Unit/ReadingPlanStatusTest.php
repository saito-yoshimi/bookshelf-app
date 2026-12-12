<?php

namespace Tests\Unit;

use App\Enums\ReadingPlanStatus;
use PHPUnit\Framework\TestCase;

class ReadingPlanStatusTest extends TestCase
{
    /**
     * ステータスの値を確認
     */
    public function test_ステータス値は正しい(): void
    {
        $this->assertEquals('planned', ReadingPlanStatus::Planned->value);
        $this->assertEquals('overdue', ReadingPlanStatus::Overdue->value);
        $this->assertEquals('completed', ReadingPlanStatus::Completed->value);
    }

    /**
     * ラベルを取得できる
     */
    public function test_ステータスラベルを取得できる(): void
    {
        $this->assertEquals(
            '未着手',
            ReadingPlanStatus::Planned->label()
        );

        $this->assertEquals(
            '期限超過',
            ReadingPlanStatus::Overdue->label()
        );

        $this->assertEquals(
            '読了',
            ReadingPlanStatus::Completed->label()
        );
    }

    /**
     * Enumの件数確認
     */
    public function test_enumには3つの状態がある(): void
    {
        $this->assertCount(
            3,
            ReadingPlanStatus::cases()
        );
    }
}
