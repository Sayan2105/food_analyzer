<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FoodRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'name' => 'sometimes|string',
            'calories' => 'sometimes|integer',
            'protein' => 'sometimes|numeric',
            'carbs' => 'sometimes|numeric',
            'fats' => 'sometimes|numeric',
            'fiber' => 'sometimes|numeric',
            'price' => 'sometimes|numeric',
            'sugar' => 'sometimes|numeric',
            'remarks' => 'sometimes|string'
        ];
    }
}
