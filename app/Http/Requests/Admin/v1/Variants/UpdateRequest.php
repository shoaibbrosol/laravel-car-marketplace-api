<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Variants;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use App\Models\VehicleModel;
use App\Http\Payloads\Admin\v1\Variants\UpdateVariantPayload;

class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $currentPlusTen = Carbon::now()->year + 10;
        $variant = $this->route('variant');
        $variantId = (int) ($variant?->id ?? 0);
        $modelId = (int) $this->input('model_id', $variant?->model_id);

        return [
            'title' => [
                'sometimes', 'string', 'max:255',
                Rule::unique('variants', 'name')
                    ->ignore($variantId, 'id')
                    ->where(fn ($q) => $q->where('model_id', $modelId)),
            ],
            'slug' => [
                'sometimes', 'string', 'max:255',
                Rule::unique('variants', 'slug')->ignore($variantId, 'id'),
            ],
            'model_id' => ['sometimes', 'integer', 'exists:models,id'],
            'sub_category_id' => ['sometimes', 'integer', 'exists:sub_categories,id'],
            'price' => ['sometimes', 'numeric', 'min:0', 'max:500000000'],
            'currency' => ['sometimes', Rule::in(['PKR'])],
            'status' => ['sometimes', Rule::in(['coming_soon', 'pre_booking', 'launched', 'discontinued'])],
            'launch_year' => ['sometimes', 'integer', 'min:1950', 'max:'.$currentPlusTen],
            'is_active' => ['sometimes', 'boolean'],
            'is_default' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $isActive = $this->has('is_active') ? (bool) $this->input('is_active') : null;
            $modelId = (int) ($this->input('model_id') ?? optional($this->route('variant'))->model_id);
            if ($isActive === true && $modelId) {
                $model = VehicleModel::query()->find($modelId);
                if ($model && ! $model->is_active) {
                    $v->errors()->add('model_id', __('Model is archived; cannot activate variant.'));
                }
            }
            // Enforce single sub_category
            if ($this->has('sub_category_id') && $this->input('sub_category_id') === null) {
                $v->errors()->add('sub_category_id', __('Sub Category is required.'));
            }
        });
    }

    public function payload(): UpdateVariantPayload
    {
        return new UpdateVariantPayload(
            title: $this->has('title') ? (string) $this->input('title') : null,
            slug: $this->has('slug') ? (string) $this->input('slug') : null,
            modelId: $this->has('model_id') ? (int) $this->input('model_id') : null,
            subCategoryId: $this->has('sub_category_id') ? (int) $this->input('sub_category_id') : null,
            price: $this->has('price') ? (float) $this->input('price') : null,
            currency: $this->has('currency') ? (string) $this->input('currency') : null,
            status: $this->has('status') ? (string) $this->input('status') : null,
            launchYear: $this->has('launch_year') ? (int) $this->input('launch_year') : null,
            isActive: $this->has('is_active') ? (bool) $this->input('is_active') : null,
            isDefault: $this->has('is_default') ? (bool) $this->input('is_default') : null,
            sortOrder: $this->has('sort_order') ? (int) $this->input('sort_order') : null,
        );
    }
}
