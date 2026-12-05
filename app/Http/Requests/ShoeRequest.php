<?php

namespace App\Http\Requests;

use App\Models\Shoe;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShoeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // access is restricted by the admin middleware on the routes
    }

    public function rules(): array
    {
        return [
            'brand_id' => ['required', 'exists:brands,id'],
            'model' => [
                'required', 'string', 'max:150',
                // model name must be unique within the same brand (ignore the shoe being edited)
                Rule::unique('shoes', 'model')
                    ->where(fn ($q) => $q->where('brand_id', $this->input('brand_id')))
                    ->ignore($this->route('shoe')),
            ],
            'category' => ['required', Rule::in(Shoe::CATEGORIES)],
            'release_date' => ['nullable', 'date'],
            'release_region' => ['nullable', 'string', 'max:20'],
            'weight_g' => ['nullable', 'numeric', 'between:50,600'],
            'heel_drop_mm' => ['nullable', 'numeric', 'between:0,30'],
            'stack_height_mm' => ['nullable', 'numeric', 'between:10,80'],
            'has_carbon_plate' => ['required', 'boolean'],
            'midsole' => ['nullable', 'string', 'max:255'],
            'outsole' => ['nullable', 'string', 'max:255'],
            'score' => ['nullable', 'integer', 'between:0,100'],
            'msrp_idr' => ['nullable', 'integer', 'between:0,100000000'],
            // Only real web links; javascript: and other schemes are rejected.
            'image_url' => ['nullable', 'url:http,https', 'max:2048'],
            'product_url' => ['nullable', 'url:http,https', 'max:2048'],
            'official_url' => ['nullable', 'url:http,https', 'max:2048'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'brand_id' => 'brand',
            'model' => 'model name',
            'weight_g' => 'weight',
            'heel_drop_mm' => 'heel drop',
            'stack_height_mm' => 'stack height',
            'msrp_idr' => 'price',
            'score' => 'overall score',
            'image_url' => 'image link',
            'product_url' => 'store link',
            'official_url' => 'official page link',
        ];
    }

    public function messages(): array
    {
        return [
            'model.unique' => 'That brand already has a shoe with this model name.',
            'image_url.url' => 'The image link must be a full web address starting with http:// or https://.',
            'product_url.url' => 'The store link must be a full web address starting with http:// or https://.',
            'official_url.url' => 'The official page link must be a full web address starting with http:// or https://.',
        ];
    }
}
