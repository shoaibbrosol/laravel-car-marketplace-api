<?php 

namespace App\Actions\Mobile\v1\Quota;

use App\Models\Quota;
use Illuminate\Support\Carbon;

final readonly class GetQuotaDetailAction {
    public function handle() {
        return Quota::where('user_id', auth()->id())
        ->where('validity', '>=', Carbon::now())
        ->where('credit', '>', 0)
        ->first();
    }
}