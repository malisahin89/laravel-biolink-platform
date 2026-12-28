<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfilePhotoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // The pixel limit keeps GD from running out of memory on huge images.
            'profile_photo' => ['required', 'image', 'mimes:jpeg,png,jpg,gif', 'max:4096', 'dimensions:max_width=6000,max_height=6000'],
        ];
    }

    public function messages(): array
    {
        return [
            'profile_photo.required' => 'Bir fotoğraf seçin.',
            'profile_photo.uploaded' => 'Fotoğraf yüklenemedi. Dosya çok büyük olabilir.',
            'profile_photo.image' => 'Seçilen dosya bir görsel değil.',
            'profile_photo.mimes' => 'Yalnızca JPG, PNG veya GIF yükleyebilirsiniz.',
            'profile_photo.max' => 'Fotoğraf en fazla 4 MB olabilir.',
            'profile_photo.dimensions' => 'Fotoğraf en fazla 6000×6000 piksel olabilir.',
        ];
    }
}
