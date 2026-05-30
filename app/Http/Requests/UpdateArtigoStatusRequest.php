<?php

namespace App\Http\Requests;

use App\Enums\StatusArtigo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Enum;

class UpdateArtigoStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'status' => ['required', new Enum(StatusArtigo::class)],
        ];
    }
}
