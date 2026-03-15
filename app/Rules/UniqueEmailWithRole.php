<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Models\User;
use App\Enums\Admin\v1\UserStatus;

class UniqueEmailWithRole implements ValidationRule
{
    public function __construct(
        protected array $roles = [],
        protected ?int $ignoreId = null
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $query = User::where('email', $value)
            ->where('is_active', true);

        if ($this->ignoreId) {
            $query->where('id', '!=', $this->ignoreId);
        }

        if (!empty($this->roles)) {
            $query->whereHas('roles', function ($q) {
                $q->whereIn('id', $this->roles);
            });
        }

        if ($query->exists()) {
            $fail('The :attribute has already been taken for one of the selected roles.');
        }
    }
}
