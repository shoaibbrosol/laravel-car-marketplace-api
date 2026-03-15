<?php

namespace App\Services;

use App\Models\AuctionSheet;
use App\Models\AuctionSheetDetail;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Support\Facades\Log;

use function Pest\Laravel\json;

class AuctionSheetService
{
    private static $url = 'https://api.aleado.com/stats/v1';
    public static function getLotOfAuctionSheets(string $chassis_no)
    {

        try {
            $client = new Client();
            $headers = [
                'Aleado-Api-User-Id' => 'wisewheels',
                'Aleado-Api-Key' => 'xuR5Oe5alaDcqOqmHS5xubGxkqFWyD9F'
            ];
            $request = new Request('GET', self::$url . '/chassis-info?chassis_number=' . $chassis_no, $headers);
            $response = $client->sendAsync($request)->wait();
            return self::filterAuctionLot(json_decode($response->getBody(), true), false);
        } catch (\GuzzleHttp\Exception\ClientException $e) {

            $response = $e->getResponse();
            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);
            if ($statusCode == 422) {

                return [
                    'error' => true,
                    'message' => $body['error']['message'] ?? 'Invalid chassis number. Please check and try again.',
                    'data' => []
                ];
            }

            if ($statusCode == 402) {
                return [
                    'error' => true,
                    'message' => 'Service is currently unavailable. Please contact our helpline at 042 1111 09473 to get your auction sheet report.',
                    'popup' => true,
                    'data' => []
                ];
            }

            throw new \Exception("Unexpected Error: " . $e->getMessage());
        } catch (\Exception $e) {
            throw new \Exception($e);
        }
    }

    private static function filterAuctionLot($auctionLot, $cached = true)
    {
        if (empty($auctionLot) || !is_array($auctionLot) || !isset($auctionLot['data'])) {
            throw new \Exception("Unexpected Error");
        }
        if (!empty($auctionLot['data'])) {
            $lots = $auctionLot['data'];
            if (!$cached) {
                $firstLot = $auctionLot['data'][0];
                $validTypes = ['exact', 'manual', 'recognized'];
                if (in_array($firstLot['type'], $validTypes) && $firstLot['diff'] == 0) {
                    return ['status' => 'success', 'data' => [$firstLot], 'error' => []];
                }
            }
        }
        return [
            'error' => true,
            'message' => 'Chassis number not found',
            'popup' => true,
            'data' => []
        ];
    }

    public static function checkAuctionRecord(string $auctionId, string $chassisNo, string $lotId)
    {
        try {
            $detail = AuctionSheet::where('chassis_number', $chassisNo)
                ->where('auction_id', $auctionId)
                ->first();
            if (empty($detail)) {
                $client = new Client();
                $headers = [
                    'Aleado-Api-User-Id' => 'wisewheels',
                    'Aleado-Api-Key' => 'xuR5Oe5alaDcqOqmHS5xubGxkqFWyD9F',
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'User-Agent' => 'WiseWheels/2.0'
                ];
                if (empty($auctionId)) {
                    throw new \InvalidArgumentException('Auction ID cannot be empty');
                }
                $request = new Request('GET', 'https://api.aleado.com/stats/v1/lot-info?id=' . $auctionId, $headers);
                $response = $client->sendAsync($request)->wait();

                return json_decode($response->getBody(), true);
            }

            return json_decode($detail->report_data, true);
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            $response = $e->getResponse();
            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody(), true);

            if ($statusCode == 422) {
                $errorMessage = $body['error']['message'] ?? json_encode($body);
                throw new HttpException($statusCode, "API Error: {$errorMessage}");
            }

            throw new \Exception("Unexpected Error: " . $e->getMessage());
        } catch (\Exception $e) {
            throw new \Exception($e);
        }
    }

    public static function checkIfAuctionSheetReportAlreadyExists($chassis_no, $auction_id_no = null, $userId = null)
    {
        return AuctionSheetDetail::where('chassis_number', $chassis_no)
            ->when(!is_null($userId), function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->whereHas('auctionSheet', function ($query) use ($auction_id_no) {
                $query->when(!is_null($auction_id_no), function ($q) use ($auction_id_no) {
                    $q->where('auction_id', $auction_id_no)->with('medias');
                });
            })
            ->with('auctionSheet')
            ->first();
    }
}
