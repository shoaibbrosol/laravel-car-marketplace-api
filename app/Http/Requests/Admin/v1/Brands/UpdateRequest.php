<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\v1\Brands;

use App\Enums\Admin\v1\BrandStatus;
use App\Models\Brand;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UpdateRequest extends FormRequest
{
    /**
     * The brand instance being updated.
     */
    protected ?Brand $brand = null;

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->brand = $this->route('brand');
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
        //return $this->user() && $this->user()->can('update', $this->brand);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('brands', 'name')->ignore($this->brand->id),
            ],
            'display_name' => ['sometimes', 'string', 'max:255'],
            /* 'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'], // 2MB max
            'banner' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:5120'], // 5MB max
            'remove_logo' => ['nullable', 'boolean'],
            'remove_banner' => ['nullable', 'boolean'], */
            'description' => ['nullable', 'string', 'max:1000'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('brands', 'slug')->ignore($this->brand->id),
            ],
            /* 'logo' => ['nullable', 'string', 'max:255'],
            'banner' => ['nullable', 'string', 'max:255'], */
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'status' => ['sometimes', new Enum(BrandStatus::class)],
            'is_active' => ['sometimes', 'boolean'],
            'is_default' => ['nullable','boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'sub_category_ids' => ['nullable', 'array'],
            'sub_category_ids.*' => ['exists:sub_categories,id'],
        ];
    }

    /**
     * Get the validated data from the request.
     *
     * @return array<string, mixed>
     */
    public function payload(): array
    {
        $payload = $this->validated();
        
        // Remove media-related fields from the payload as they'll be handled separately
       /*  unset(
            $payload['logo'],
            $payload['banner'],
            $payload['remove_logo'],
            $payload['remove_banner']
        ); */
        
        // Add updated_by to the payload
        $payload['updated_by'] = $this->user()?->id;
        
        return $payload;
    }
}
