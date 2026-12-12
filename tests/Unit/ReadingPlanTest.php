<?php

namespace Tests\Unit;

use App\Enums\ReadingPlanStatus;
use App\Models\ReadingPlan;
use PHPUnit\Framework\TestCase;

class ReadingPlanTest extends TestCase
{
    /**
     * ステータスラベルを取得できる
     */
    public function test_ステータスラベルを返すことができる(): void
    {
        $status = ReadingPlanStatus::Planned;

        $this->assertEquals(
            '未着手',
            $status->label()
        );
    }

    /**
     * ReadingPlanモデルに属性を設定できる
     */
    public function test_読書計画の属性を設定できる(): void
    {
        $plan = new ReadingPlan([
            'book_id' => 1,
            'user_id' => 1,
            'status' => ReadingPlanStatus::Planned,
        ]);

        $this->assertEquals(
            ReadingPlanStatus::Planned,
            $plan->status
        );
    }
}
