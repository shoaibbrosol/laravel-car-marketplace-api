<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Variants;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Http\Payloads\Admin\v1\Variants\CreateVariantPayload;
use Carbon\Carbon;
use App\Models\VehicleModel;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $currentPlusTen = Carbon::now()->year + 10;
        $modelId = (int) $this->input('model_id');

        return [
            'title' => [
                'required', 'string', 'max:255','unique:variants,name'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:variants,slug'],
            'model_id' => ['required', 'integer', 'exists:models,id'],
            'sub_category_id' => ['required', 'integer', 'exists:sub_categories,id'],
            'price' => ['required', 'numeric', 'min:0', 'max:500000000'],
            'currency' => ['required', Rule::in(['PKR'])],
            'status' => ['required', Rule::in(['coming_soon', 'pre_booking', 'launched', 'discontinued'])],
            'launch_year' => ['nullable', 'integer', 'min:1950', 'max:'.$currentPlusTen],
            'is_active' => ['sometimes', 'boolean'],
            'is_default' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $isActive = (bool) $this->input('is_active', true);
            $modelId = (int) $this->input('model_id');
            if ($isActive && $modelId) {
                $model = VehicleModel::query()->find($modelId);
                if ($model && ! $model->is_active) {
                    $v->errors()->add('model_id', __('Model is archived; cannot create an active variant.'));
                }
            }
        });
    }

    public function payload(): CreateVariantPayload
    {
        return new CreateVariantPayload(
            title: (string) $this->input('title'),
            slug: (string) $this->input('slug'),
            modelId: (int) $this->input('model_id'),
            subCategoryId: (int) $this->input('sub_category_id'),
            price: (float) $this->input('price'),
            currency: (string) $this->input('currency', 'PKR'),
            status: (string) $this->input('status'),
            launchYear: $this->input('launch_year') !== null ? (int) $this->input('launch_year') : null,
            isActive: (bool) $this->input('is_active', true),
            isDefault: (bool) $this->input('is_default', false),
            sortOrder: $this->input('sort_order') !== null ? (int) $this->input('sort_order') : null,
        );
    }
}
