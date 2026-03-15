<?php

declare(strict_types=1);

namespace App\Http\Payloads\Admin\v1\Users;

use App\Enums\Admin\v1\UserStatus;
use App\Enums\Admin\v1\UserRole;

final readonly class UpdateUserPayload
{
    public function __construct(
        public ?int $id,
        public string $name,
        public string $email, 
        public ?string $password = null, 
        public ?string $phone_number,
        public ?array $roles = [],
        public ?bool $is_active = true,
        public ?int $sort_order = 0,
        public ?bool $email_verify = false,
        public ?bool $phone_verify = false,
        public ?string $user_type = 'individual',
        public ?array $dealer_ids = [],
        public ?string $street_address = null,
        public ?string $country_id = null,
        public ?string $province_id = null,
        public ?string $city_id = null,
        public ?string $area_id = null,
        public ?string $zip_code = null,
        public ?string $slogan = null,
    ) {}

    /**
     * Convert the payload to an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'email'         => $this->email,
            'password'      => $this->password,
            'phone_number'  => $this->phone_number,
            'is_active'     => $this->is_active,
            'roles'         => $this->roles,
            'sort_order'    => $this->sort_order,
            'email_verify'  => $this->email_verify,
            'phone_verify'  => $this->phone_verify,
            'user_type'     => $this->user_type,
            'dealer_ids'    => $this->dealer_ids,
            'street_address'=> $this->street_address,
            'country_id'    => $this->country_id,
            'province_id'   => $this->province_id,
            'city_id'       => $this->city_id,
            'area_id'       => $this->area_id,
            'zip_code'      => $this->zip_code,
            'slogan'        => $this->slogan,
        ];
    }
}
