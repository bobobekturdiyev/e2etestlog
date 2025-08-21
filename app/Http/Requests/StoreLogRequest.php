<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLogRequest extends FormRequest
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
	 * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
	 */
	public function rules(): array
	{
		return [
			'name' => 'required|string|max:255',
			'image' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
		];
	}

	/**
	 * Get custom error messages for validation rules.
	 */
	public function messages(): array
	{
		return [
			'name.required' => 'The name field is required.',
			'name.string' => 'The name must be a string.',
			'name.max' => 'The name may not be greater than 255 characters.',
			'image.required' => 'The image file is required.',
			'image.image' => 'The uploaded file must be an image.',
			'image.mimes' => 'The image must be a file of type: jpg, jpeg, png, gif, webp.',
			'image.max' => 'The image may not be greater than 5MB.',
		];
	}
}
