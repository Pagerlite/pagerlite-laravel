<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Pagerlite\Laravel\Models\Shift;

final class StoreShiftRequest extends FormRequest
{
    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $overlaps = Shift::query()
                    ->whereHas('member')
                    ->where('starts_at', '<', $this->date('ends_at'))
                    ->where('ends_at', '>', $this->date('starts_at'))
                    ->exists();

                if ($overlaps) {
                    $validator->errors()->add('starts_at', 'Someone is already on call during this time.');
                }
            },
        ];
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'member_id' => ['required', 'string', Rule::exists('pagerlite_members', 'id')->withoutTrashed()],
            'starts_at' => ['required', 'date', 'after_or_equal:today'],
            'ends_at' => ['required', 'date', 'after:starts_at', 'after:now'],
        ];
    }
}
