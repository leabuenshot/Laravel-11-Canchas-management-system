<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEquipoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'categoria_id' => ['required', 'exists:categorias,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'color1' => ['nullable', 'string', 'max:7'],
            'color2' => ['nullable', 'string', 'max:7'],
            'logo_url' => ['nullable', 'url', 'max:255'],
            'estado' => ['required', 'in:activo,suspendido,retirado'],
            'dt_user_id' => ['nullable', 'exists:users,id'],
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
            'categoria_id.required' => 'La categoría es obligatoria.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede tener más de 255 caracteres.',
            'color1.max' => 'El color 1 no puede tener más de 7 caracteres.',
            'color2.max' => 'El color 2 no puede tener más de 7 caracteres.',
            'logo_url.url' => 'La URL del logo debe ser válida.',
            'logo_url.max' => 'La URL del logo no puede tener más de 255 caracteres.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado debe ser: activo, suspendido o retirado.',
            'dt_user_id.exists' => 'El DT seleccionado no existe.',
        ];
    }
}

