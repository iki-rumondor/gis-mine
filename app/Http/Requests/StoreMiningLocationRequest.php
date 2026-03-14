<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMiningLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'status' => 'required|in:legal,illegal',
            'district_id' => 'required|exists:districts,id',
            'permit_id' => 'nullable|exists:mining_permits,id',
            'description' => 'nullable|string',
        ];
    }
}
