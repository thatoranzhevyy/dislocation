<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportStoreRequest extends FormRequest
{
  public function authorize(): bool
  {
    return auth()->check();
  }

  public function rules(): array
  {
    return [
      'file' => ['required', 'file', 'mimes:xlsx', 'max:102400'], // до ~100 МБ
    ];
  }

  public function messages(): array
  {
    return [
      'file.mimes' => 'Допустим только XLSX.',
    ];
  }
}
