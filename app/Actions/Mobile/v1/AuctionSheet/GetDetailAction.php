<?php 

namespace App\Actions\Mobile\v1\AuctionSheet;

use App\Services\AuctionSheetService;

final readonly class GetDetailAction {
    public function handle(string $auction_id, string $chassis_number, string $lotId) {
        return AuctionSheetService::checkAuctionRecord($auction_id, $chassis_number, $lotId);
    }
}