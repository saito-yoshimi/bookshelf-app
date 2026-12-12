<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReadingPlanRequest extends FormRequest
{
    /**
     * 認可
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * バリデーションルール
     */
    public function rules(): array
    {
        return [

            'target_date' => [
                'required',
                'date',
                'after_or_equal:today',
            ],
        ];
    }

    /**
     * 項目名
     */
    public function attributes(): array
    {
        return [
            'target_date' => '読了予定日',
        ];
    }

    /**
     * エラーメッセージ
     */
    public function messages(): array
    {
        return [

            'target_date.required' => '読了予定日を入力してください。',
            'target_date.date' => '読了予定日は正しい日付で入力してください。',
            'target_date.after_or_equal' => '読了予定日は今日以降の日付を入力してください。',
        ];
    }
}
