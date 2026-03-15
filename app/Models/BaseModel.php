<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\RecursiveDeleteArchivable;

class BaseModel extends Model
{
    use RecursiveDeleteArchivable;
}
