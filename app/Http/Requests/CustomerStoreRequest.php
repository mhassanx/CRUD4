<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CustomerStoreRequest extends FormRequest
{
   
    public function rules(): array
    {
        return [
            'name' => ['required'],
            'email' => ['required'],
            'mobile_number' => ['required'],
            'bank_account_number' => ['required'],
            'gender' => ['required'],
            'image' => ['nullable', 'image', 'mimes:jpeg, jpg, png'],
        ];
    }
}
