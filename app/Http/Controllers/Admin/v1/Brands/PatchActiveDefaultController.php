<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Brands;

use App\Actions\Admin\v1\Brands\UpdateBrandActiveAction;
use App\Actions\Admin\v1\Brands\UpdateBrandDefaultAction;
use App\Http\Requests\Admin\v1\Brands\PatchActiveDefaultRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\Access\AuthorizationException;
use App\Models\Brand;

class PatchActiveDefaultController
{
    public function __construct(
        private UpdateBrandActiveAction $updateActiveAction,
        private UpdateBrandDefaultAction $updateDefaultAction,
    ) {}

    public function __invoke(PatchActiveDefaultRequest $request): Response|Responsable
    {
        try {
            $validated = $request->validated();
            $brandIds = $validated['brand_id'];
            $action = $validated['action'];
            $success = true;

            foreach ($brandIds as $brandId) {
                $brand = Brand::findOrFail($brandId);
                
                switch ($action) {
                    case 'active':
                        $success = $this->updateActiveAction->execute($brand, true);
                        break;
                    case 'in-active':
                        $success = $this->updateActiveAction->execute($brand, false);
                        break;
                    case 'default':
                    $success = $this->updateDefaultAction->execute($brand, true);
                        break;
                    case 'not-default':
                        $success = $this->updateDefaultAction->execute($brand, false);
                        break;
                }

                if (!$success) {
                    break;
                }
            }

            if (!$success) {
                return new MessageResponse(
                    message: __('brand.v1.update.failure'),
                    status: Response::HTTP_INTERNAL_SERVER_ERROR,
                );
            }

            return new MessageResponse(
                message: __('brand.v1.update.success'),
                status: Response::HTTP_ACCEPTED,
            );

        } catch (AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to view this data.',
                'data'  => [],
                'last_page' => 0,
                'total' => 0,
            ], 403); // AF-3
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to found brand(s). Please try again later.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500); // AF-2
        }
    }
}
