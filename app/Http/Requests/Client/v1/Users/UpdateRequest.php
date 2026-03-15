<?php

declare(strict_types=1);

namespace App\Http\Requests\Client\v1\Users;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Payloads\Client\v1\Users\UpdateUserPayload;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'name' => 'string|nullable|max:255',
            'first_name' => 'nullable|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'email' => [
                'nullable',
                'email',
                Rule::unique('users', 'email')->ignore($userId)->whereNull('deleted_at'),
            ],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'phone_number' => [
                'nullable', 
                'regex:/^\+?\d{10,20}$/',
                Rule::unique('users', 'phone_number')->ignore($userId)->whereNull('deleted_at'),    
            ],
            'bio' => ['nullable', 'string'],
            'street_address' => ['nullable', 'string'],
            'zip_code' => ['nullable', 'string'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'province_id' => ['nullable', 'integer', 'exists:provinces,id'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'image' => ['file', 'nullable'],

        ];
    }

    public function payload(): UpdateUserPayload
    {
        $userId = $this->user()->id;

        // Get raw inputs
        $inputFirstName = $this->input('first_name', '');
        $inputLastName  = $this->input('last_name', '');
        $inputName      = $this->input('name');

        // If 'name' is provided, split into first_name and last_name
        if ($inputName) {
            $parts = preg_split('/\s+/', trim($inputName), 2);
            $firstName = $parts[0] ?? '';
            $lastName  = $parts[1] ?? '';
            $fullName  = $inputName; // Keep full name as entered
        } else {
            // If name is not provided, combine first_name and last_name
            $firstName = $inputFirstName;
            $lastName  = $inputLastName;
            $fullName  = trim("{$inputFirstName} {$inputLastName}");
        }

        return new UpdateUserPayload(
            id: $userId,
            name: $fullName,
            first_name: $firstName,
            last_name: $lastName,
            email: $this->input('email'),
            password: $this->input('password'),
            phone_number: $this->input('phone_number'),
            bio: $this->input('bio'),
            street_address: $this->input('street_address'),
            zip_code: $this->input('zip_code'),
            country_id: $this->input('country_id'),
            province_id: $this->input('province_id'),
            city_id: $this->input('city_id'),
            image: $this->file('image'),
        );
    }
}
