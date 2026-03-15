<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Variants;

use App\Actions\Admin\v1\Variants\BulkDeleteVariantsAction;
use App\Models\Variant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

final class ForceRestoreController
{

    public function __invoke(Request $request): JsonResponse
    {
        DB::enableQueryLog();

        $variant = Variant::recursiveRestoreFromArchive($request->input('delete_model_id'));


        $queries = DB::getQueryLog();
        return response()->json([
            'message' => 'Variant restored.',
        ]);
    }
}
