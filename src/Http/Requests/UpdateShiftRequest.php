<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use Pagerlite\Laravel\Models\Shift;

final class UpdateShiftRequest extends FormRequest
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

                /** @var Shift $shift */
                $shift = $this->route('shift');

                $overlaps = Shift::query()
                    ->whereKeyNot($shift->id)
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
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at', 'after:now'],
        ];
    }
}
