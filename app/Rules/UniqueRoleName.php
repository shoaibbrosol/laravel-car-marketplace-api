<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\DB;
use App\Models\Role;

class UniqueRoleName implements ValidationRule
{
    public function __construct(
        protected ?string $guardName = null, 
        protected ?int $ignoreId = null
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $normalizedName = normalizeName($value);

        $query = Role::query()
            ->where('name', $normalizedName);

        // Exclude soft-deleted roles
        /* if (in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses(Role::class))) {
            $query->whereNull('deleted_at');
        } */

        // Filter by guard_name if provided
        if ($this->guardName) {
            $query->where('guard_name', $this->guardName);
        }

        // Ignore a specific role id (for updates)
        if ($this->ignoreId) {
            $query->where('id', '!=', $this->ignoreId);
        }

        if ($query->exists()) {
            $fail("The :attribute has already been taken for this guard.");
        }
    }
}
