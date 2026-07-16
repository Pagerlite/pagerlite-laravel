<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreEventRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'message' => ['nullable', 'string'],
            'service' => ['nullable', 'string', 'max:255'],
        ];
    }
}
