<?php 

namespace App\Actions\Client\v1\AuctionSheet;

use App\Services\AuctionSheetService;

final readonly class GetDetailAction {
    public function handle(string $auction_id, string $chassis_number, string $lot_id) {
        return AuctionSheetService::checkAuctionRecord($auction_id, $chassis_number, $lot_id);
    }
}