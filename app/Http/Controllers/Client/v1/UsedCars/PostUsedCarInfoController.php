<?php

declare(strict_types=1);

namespace App\Http\Controllers\Client\v1\UsedCars;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;

final class PostUsedCarInfoController extends BaseController
{
    public function __invoke(): JsonResponse
    {
        return response()->json([
            'data' => [
                'description_hints' => [
                    'Mention key features and condition',
                    'Include service history',
                    'Specify any modifications',
                    'Note accident history if any',
                    'Highlight recent maintenance',
                ],
                'sections_1' => [
                    [
                        'icon' => '🔄',
                        'key' => 'dont_allow_duplicates',
                        'label' => "Don't allow duplicates",
                        'description' => "With our smart control, We don't allow duplicates of same ad.",
                        'type' => 'info',
                    ],
                    [
                        'icon' => '👍',
                        'key' => 'realistic_price',
                        'label' => 'Realistic price',
                        'description' => 'Please enter a realistic price to get more genuine responses',
                        'type' => 'tip',
                    ],
                    [
                        'icon' => '👍',
                        'key' => 'how_to_sale_quickly',
                        'label' => 'How to sale your car quickly',
                        'type' => 'tip',
                        'tips' => [
                            'Upload Good Quality Photos',
                            'Adding clear Front, Back and Interior pictures',
                            'Photos should be in jpeg, jpg, png, gif format only',
                            'Pictures should be 800×600 centre frame image',
                        ],
                    ],
                ],
                'sections_2' => [
                    [
                        'icon' => '👍',
                        'key' => 'how_to_sale_quickly',
                        'label' => 'How to sale your car quickly',
                        'type' => 'tip',
                        'tips' => [
                            'Upload Good Quality Photos',
                            'Adding clear Front, Back and Interior pictures',
                            'Photos should be in jpeg, jpg, png, gif format only',
                            'Pictures should be 800×600 centre frame image',
                        ],
                    ],
                ],
                'sections_3' => [
                    [
                        'icon' => '👍',
                        'key' => 'how_to_sale_quickly',
                        'label' => 'How to sale your car quickly',
                        'type' => 'tip',
                        'tips' => [
                            'Upload Good Quality Photos',
                            'Adding clear Front, Back and Interior pictures',
                            'Photos should be in jpeg, jpg, png, gif format only',
                            'Pictures should be 800×600 centre frame image',
                        ],
                    ],
                ],
            ],
            'message' => 'Used car posting information retrieved successfully',
        ]);
    }
}
