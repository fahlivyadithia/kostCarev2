<?php

namespace App\Http\Requests\Cleaner;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJobRequest extends FormRequest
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
            'status' => ['required', 'in:sedang_dikerjakan,selesai'],
            'photo_before' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:5120'],
            'photo_after' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:5120'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status pekerjaan wajib dipilih.',
            'status.in' => 'Status pekerjaan tidak valid.',
            'photo_before.image' => 'File harus berupa gambar.',
            'photo_before.mimes' => 'Format gambar yang diperbolehkan: JPEG, JPG, PNG, GIF.',
            'photo_before.max' => 'Ukuran gambar maksimal 5MB.',
            'photo_after.image' => 'File harus berupa gambar.',
            'photo_after.mimes' => 'Format gambar yang diperbolehkan: JPEG, JPG, PNG, GIF.',
            'photo_after.max' => 'Ukuran gambar maksimal 5MB.',
            'description.max' => 'Catatan maksimal 2000 karakter.',
        ];
    }
}
