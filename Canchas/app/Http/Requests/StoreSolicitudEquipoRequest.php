<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSolicitudEquipoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Público
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre_equipo' => ['required', 'string', 'max:255'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'responsable_nombre' => ['required', 'string', 'max:255'],
            'responsable_contacto' => ['required', 'string', 'max:255'],
            'colores' => ['nullable', 'string', 'max:500'],
            'logo_url' => ['nullable', 'url', 'max:255'],
            'comentario' => ['nullable', 'string', 'max:1000'],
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
            'nombre_equipo.required' => 'El nombre del equipo es obligatorio.',
            'nombre_equipo.max' => 'El nombre del equipo no puede tener más de 255 caracteres.',
            'categoria_id.required' => 'La categoría es obligatoria.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'responsable_nombre.required' => 'El nombre del responsable es obligatorio.',
            'responsable_nombre.max' => 'El nombre del responsable no puede tener más de 255 caracteres.',
            'responsable_contacto.required' => 'El contacto del responsable es obligatorio.',
            'responsable_contacto.max' => 'El contacto del responsable no puede tener más de 255 caracteres.',
            'colores.max' => 'Los colores no pueden tener más de 500 caracteres.',
            'logo_url.url' => 'La URL del logo debe ser válida.',
            'logo_url.max' => 'La URL del logo no puede tener más de 255 caracteres.',
            'comentario.max' => 'El comentario no puede tener más de 1000 caracteres.',
        ];
    }
}

