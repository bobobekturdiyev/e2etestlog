<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class StoreLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'images'   => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'images.required'   => 'At least one image is required.',
            'images.array'      => 'The images field must be an array.',
            'images.*.image'    => 'Each file must be an image.',
            'images.*.mimes'    => 'Each image must be of type: jpg, jpeg, png, gif, webp.',
            'images.*.max'      => 'Each image may not be greater than 10MB.',
        ];
    }
}
