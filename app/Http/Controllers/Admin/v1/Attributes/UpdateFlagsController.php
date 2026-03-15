<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\v1\Attributes;

use App\Actions\Admin\v1\Attributes\UpdateAttributeActiveAction;
use App\Actions\Admin\v1\Attributes\UpdateAttributeDefaultAction;
use App\Actions\Admin\v1\Attributes\UpdateAttributeRequiredAction;
use App\Http\Requests\Admin\v1\Attributes\PatchActiveDefaultRequest;
use App\Http\Responses\Admin\v1\MessageResponse;
use App\Models\Attribute;
use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;

final readonly class UpdateFlagsController
{
    public function __construct(
        private UpdateAttributeActiveAction $updateActiveAction,
        private UpdateAttributeDefaultAction $updateDefaultAction,
        private UpdateAttributeRequiredAction $updateRequiredAction,
    ) {}

    public function __invoke(PatchActiveDefaultRequest $request): Response|Responsable
    {
        $validated = $request->validated();
        $attributeIds = $validated['attribute_ids'];
        $action = $validated['action'];
        $success = true;

        foreach ($attributeIds as $attributeId) {
            $attribute = Attribute::findOrFail($attributeId);

            switch ($action) {
                case 'active':
                    $success = $this->updateActiveAction->execute($attribute, true);
                    break;
                case 'in-active':
                    $success = $this->updateActiveAction->execute($attribute, false);
                    break;
                case 'default':
                    $success = $this->updateDefaultAction->execute($attribute, true);
                    break;
                case 'not-default':
                    $success = $this->updateDefaultAction->execute($attribute, false);
                    break;
                case 'required':
                    $success = $this->updateRequiredAction->execute($attribute, true);
                    break;
                case 'not-required':
                    $success = $this->updateRequiredAction->execute($attribute, false);
                    break;
            }

            if (!$success) {
                break;
            }
        }

        if (!$success) {
            return new MessageResponse(
                message: __('attribute.v1.update.failure'),
                status: Response::HTTP_INTERNAL_SERVER_ERROR,
            );
        }

        return new MessageResponse(
            message: __('attribute.v1.update.success'),
            status: Response::HTTP_ACCEPTED,
        );
    }
}

