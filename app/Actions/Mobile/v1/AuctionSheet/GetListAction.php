<?php 

namespace App\Actions\Mobile\v1\AuctionSheet;

use App\Services\AuctionSheetService;
use Illuminate\Support\Facades\Cache;

final readonly class GetListAction {
    public function handle(string $chassis_number) {
       return AuctionSheetService::getLotOfAuctionSheets($chassis_number);
    }
}