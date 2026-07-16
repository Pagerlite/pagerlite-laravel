<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Pagerlite\Laravel\Models\Member;

final class UpdateMemberRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var Member $member */
        $member = $this->route('member');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('pagerlite_members', 'email')->ignore($member->id),
            ],
        ];
    }
}
