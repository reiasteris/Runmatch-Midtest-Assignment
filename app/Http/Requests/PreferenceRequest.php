<?php

namespace App\Http\Requests;

use App\Models\Preference;
use App\Models\Shoe;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PreferenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ownership is checked in the controller through PreferencePolicy
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'max:60',
                // a user cannot have two profiles with the same name
                Rule::unique('preferences', 'name')
                    ->where(fn ($q) => $q->where('user_id', $this->user()->id))
                    ->ignore($this->route('preference')),
            ],
            // Empty select values become null ("Any") and pass "nullable".
            'purpose' => ['nullable', Rule::in(Shoe::CATEGORIES)],
            'max_budget_idr' => ['nullable', 'integer', 'between:100000,100000000'],
            'cushioning' => ['nullable', Rule::in(array_keys(Preference::CUSHIONING))],
            'weight_pref' => ['nullable', Rule::in(array_keys(Preference::WEIGHT))],
            'drop_pref' => ['nullable', Rule::in(array_keys(Preference::DROP))],
            'carbon_pref' => ['nullable', Rule::in(array_keys(Preference::CARBON))],
            'brand_id' => ['nullable', 'exists:brands,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'profile name',
            'max_budget_idr' => 'budget',
            'weight_pref' => 'weight preference',
            'drop_pref' => 'heel drop preference',
            'carbon_pref' => 'carbon plate preference',
            'brand_id' => 'brand',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Give this profile a name so you can find it later.',
            'name.unique' => 'You already have a profile with that name. Try another one.',
            'max_budget_idr.integer' => 'Enter the budget as a whole number, like 3000000.',
            'max_budget_idr.between' => 'Pick a budget between Rp100.000 and Rp100.000.000, or leave it empty for no limit.',
        ];
    }
}
