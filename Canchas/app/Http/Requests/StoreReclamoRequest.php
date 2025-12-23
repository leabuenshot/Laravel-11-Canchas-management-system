<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReclamoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isDT();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'partido_id' => ['required', 'exists:partidos,id'],
            'tipo' => ['required', 'string', 'max:255'],
            'descripcion' => ['required', 'string', 'max:2000'],
            'evidencia_url' => ['nullable', 'url', 'max:255'],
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
            'partido_id.required' => 'El partido es obligatorio.',
            'partido_id.exists' => 'El partido seleccionado no existe.',
            'tipo.required' => 'El tipo de reclamo es obligatorio.',
            'tipo.max' => 'El tipo no puede tener más de 255 caracteres.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.max' => 'La descripción no puede tener más de 2000 caracteres.',
            'evidencia_url.url' => 'La URL de evidencia debe ser válida.',
            'evidencia_url.max' => 'La URL de evidencia no puede tener más de 255 caracteres.',
        ];
    }
}


