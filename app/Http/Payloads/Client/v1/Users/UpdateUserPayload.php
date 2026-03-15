<?php

declare(strict_types=1);

namespace App\Http\Payloads\Client\v1\Users;

use Illuminate\Http\UploadedFile;

final readonly class UpdateUserPayload
{
    public function __construct(
        public int $id,
        public string $name = '',
        public ?string $email = '',
        public ?string $first_name = null,
        public ?string $last_name = null,
        public ?string $password = null,
        public ?string $phone_number = null,
        public ?string $bio = null,
        public ?string $street_address = null,
        public ?string $zip_code = null,
        public ?string $country_id = null,
        public ?string $province_id = null,
        public ?string $city_id = null,
        public ?UploadedFile $image = null
    ) {}

    public function toArray(): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'first_name'     => $this->first_name,
            'last_name'      => $this->last_name,
            'email'          => $this->email,
            'password'       => $this->password,
            'phone_number'   => $this->phone_number,
            'bio'            => $this->bio,
            'street_address' => $this->street_address,
            'zip_code'       => $this->zip_code,
            'country_id'     => $this->country_id,
            'province_id'    => $this->province_id,
            'city_id'        => $this->city_id,
            'image'          => $this->image 
        ];
    }
}
