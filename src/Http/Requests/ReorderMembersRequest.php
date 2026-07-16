<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ReorderMembersRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'members' => ['required', 'array'],
            'members.*' => ['string', 'distinct', Rule::exists('pagerlite_members', 'id')->withoutTrashed()],
        ];
    }
}
