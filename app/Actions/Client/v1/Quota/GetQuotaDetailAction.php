<?php 

namespace App\Actions\Client\v1\Quota;

use App\Models\Quota;
use Carbon\Carbon;

final readonly class GetQuotaDetailAction {
    public function handle() {
        return Quota::where('user_id', auth()->id())
        ->where('credit', '>=', 0)
        ->where('validity', '>=', Carbon::now())
        ->first();
    }
}