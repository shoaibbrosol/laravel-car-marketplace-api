<?php

namespace App\Http\Controllers\Client\v1\Auction;

use App\Services\AuctionSheetService;

final readonly class AuctionReportController
{
    public function __invoke($chassis_number, $auction_id) {
        $auctionSheetDetail = AuctionSheetService::checkIfAuctionSheetReportAlreadyExists($chassis_number, $auction_id);

        $auctionSheet = null;
        if ($auctionSheetDetail && $auctionSheetDetail->auctionSheet) {
            $auctionSheet = $auctionSheetDetail->auctionSheet;
        } 

        if (!$auctionSheet) {
            abort(404, 'Auction Sheet not found.');
        }

        $data = json_decode($auctionSheet->report_data);

        foreach ($auctionSheet->medias as $key => $image) {
            $data->data[0]->images[$key] = $image->path;
        }

        // $pdf = PDF::loadView('front.auctionsheet.auction-report-pdf', ['data' => $data]);
        return view('pdfs.auction_report', ['data' => $data,'chassis_no'=>$chassis_number]);
        // return response()->json([
        //     'success' => true,
        //     'message' => 'Auction sheet retrieved',
        //     'auction_sheet' => $data
        // ]);

        // $fileName = 'auction-sheet-' . $chassis_no . '.pdf';
        // return $pdf->download($fileName);
    }
}
