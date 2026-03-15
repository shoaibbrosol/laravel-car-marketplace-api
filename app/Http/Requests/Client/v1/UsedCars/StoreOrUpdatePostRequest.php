<?php

declare(strict_types=1);

namespace App\Http\Requests\Client\v1\UsedCars;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreOrUpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        // If post_id is provided, check if user owns the post
        if ($this->has('post_id') && $this->input('post_id')) {
            $post = \App\Models\Post::find($this->input('post_id'));
            if ($post && $post->user_id !== auth()->id()) {
                return false;
            }
        }

        return true;
    }

    public function rules(): array
    {
        return [
            'post_id' => ['nullable', 'integer', 'exists:posts,id'],
            'name' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1950', 'max:' . date('Y')],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0' , 'max:500000000'],
            'user_id' => ['exists:users,id'],
            'mileage' => ['nullable', 'integer', 'min:0'],
            'battery_capacity' => ['nullable', 'string', 'max:255'],

            // Variant and Model
            'variant_id' => ['nullable', 'integer', 'exists:variants,id'],
            'model_id' => ['nullable', 'integer', 'exists:models,id'],

            'area_id' => ['nullable', 'integer', 'exists:areas,id'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'registered_city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'registered_province_id' => ['nullable', 'integer', 'exists:provinces,id'],

            // Engine and transmission
            'engine_type' => ['nullable'],
            'engine_capacity' => ['nullable', 'string', 'max:255'],
            'transmission' => ['nullable'],
            'assembly' => ['nullable'],
            'fuel_type' => ['nullable'],

            // Car details
            'color_id' => ['nullable', 'integer', 'exists:colors,id'],
            'seat_capacity' => ['nullable', Rule::in([2, 4, 5, 7, 8])],
            'no_of_doors' => ['nullable', Rule::in([2, 3, 4, 5])],

            // Contact information
            'phone_number' => ['nullable', 'string', 'max:20'],
            'whatsapp_no' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'show_my_number' => ['nullable', 'boolean'],

            // Media
            'feature_media_id' => ['nullable', 'integer', 'exists:media,id'],

            'auction_id' => ['nullable', 'integer', 'exists:auction_sheets,id'],

            'auction_url' => ['nullable', 'string', 'max:2048'],
            'inspection_url' => ['nullable', 'string', 'max:2048'],

            // Attributes - dynamic features (grouped per attribute)
            'attributes' => ['nullable', 'array'],
            'attributes.*.id' => ['required', 'integer', 'exists:attributes,id'],
            'attributes.*.attribue_value_ids' => ['nullable', 'array'],
            'attributes.*.attribue_value_ids.*' => ['integer', 'exists:attribute_values,id'],
            'attributes.*.custum_value' => ['nullable'],

            // Description tips (many-to-many)
            'description_tip_ids' => ['nullable', 'array'],
            'description_tip_ids.*' => ['integer', 'exists:description_tips,id'],

            // Optional: allow creating new tips while updating/creating a post
            'description_tips' => ['nullable', 'array'],
            'description_tips.*.content' => ['required', 'string'],
            'description_tips.*.content_name' => ['nullable', 'string', 'max:255'],
            'on_behalf' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'post_id.exists' => 'The selected post does not exist.',
            'model_id.exists' => 'The selected car model is invalid.',
            'variant_id.exists' => 'The selected car variant is invalid.',
            'year.min' => 'Year must be 1950 or later.',
            'year.max' => 'Year cannot be in the future.',
        ];
    }
}
