<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ImageUrl implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value)) {
            $fail('The :attribute must be a string.');
            return;
        }

        // Check if it's a valid URL
        if (!filter_var($value, FILTER_VALIDATE_URL)) {
            $fail('The :attribute must be a valid URL.');
            return;
        }

        // Check file extension
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension = strtolower(pathinfo(parse_url($value, PHP_URL_PATH), PATHINFO_EXTENSION));
        
        if (!in_array($extension, $allowedExtensions)) {
            $fail('The :attribute must be an image with one of the following extensions: ' . implode(', ', $allowedExtensions) . '.');
            return;
        }

        // Optional: Check if the URL is accessible and returns an image
        // This can be disabled for performance reasons
        if (config('app.debug', false)) {
            $headers = get_headers($value, 1);
            if ($headers && isset($headers['Content-Type'])) {
                $contentType = is_array($headers['Content-Type']) ? $headers['Content-Type'][0] : $headers['Content-Type'];
                if (!str_starts_with($contentType, 'image/')) {
                    $fail('The :attribute must point to a valid image file.');
                }
            }
        }
    }
}
