<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Users;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Admin\v1\Users\UpdateUserPayload;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use App\Enums\Admin\v1\UserStatus;
use App\Enums\Admin\v1\UserRole;
use App\Rules\UniqueEmailWithRole;

class UpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('user')?->id; // or $this->user depending on route binding
        $role = $this->input('role');
        return [
            'name'         => 'required|string|max:255',
            'email'        => [
                                'required',
                                'email',
                                 Rule::unique('users', 'email')->ignore($userId)->whereNull('deleted_at'),
                                        ],
            'password'     => ['nullable', 'confirmed', Password::defaults()],
            'phone_number' => ['nullable', 'regex:/^\+?\d{10,20}$/'],
            'roles' => [
                'nullable',
                'array',
            ],
            'roles.*' => [
                'integer',
                'exists:roles,id',
            ],
            'is_active'    => ['required', 'boolean'],
            'sort_order'   => ['nullable', 'integer', 'min:0'],
            'email_verify' => ['nullable'],
            'phone_verify' => ['nullable'],
            'user_type'    => [
                'nullable',
                'string'
            ],
            'dealer_ids'   => [
                'nullable',
                'array'
            ],
            'street_address' => [
                'nullable',
                'string',
                'max:255'
            ],
            'country_id'   => [
                'nullable'
            ],
            'province_id'  => [ 
                'nullable'
            ],
            'city_id'      => [
                'nullable'
            ],  
            'area_id'      => [
                'nullable'
            ],  
            'zip_code'  => [
                'nullable',
                'string',
                'max:20'
            ],
            'slogan' => [
                'nullable'
            ]
        ];
    }

    /**
     * Get the payload for updating a user.
     *
     * @return UpdateUserPayload
     */
    public function payload(): UpdateUserPayload
    {
        $user = $this->route('user');
        $userId = $user instanceof \App\Models\User ? $user->id : $user;
        return new UpdateUserPayload(
            id: $userId,
            name: $this->input('name'),
            email: $this->input('email'),
            password: $this->input('password'), 
            phone_number: $this->input('phone_number'), 
            roles: $this->validated('roles', []),
            is_active: (bool) $this->validated('is_active'),
            sort_order: $this->input('sort_order', 0),
            email_verify: $this->input('email_verify'),
            phone_verify: $this->input('phone_verify'),
            user_type: $this->input('user_type'),
            dealer_ids: $this->input('dealer_ids'),
            street_address: $this->input('street_address'),
            country_id: $this->input('country_id'), 
            province_id: $this->input('province_id'),
            city_id: $this->input('city_id'),
            area_id: $this->input('area_id'),
            zip_code: $this->input('zip_code'),
            slogan: $this->input('slogan'),
        );
    }

    public function messages(): array
    {
        return [
            'role.in' => __('Invalid role selected.'),
            'phone_number.regex' => __('Phone number must be between 10 and 15 digits.'),
        ];
    }
}
