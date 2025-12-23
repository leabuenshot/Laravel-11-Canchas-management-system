<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CargarResultadoPartidoRequest extends FormRequest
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
            'goles_local' => ['required', 'integer', 'min:0'],
            'goles_visitante' => ['required', 'integer', 'min:0'],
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
            'goles_local.required' => 'Los goles del equipo local son obligatorios.',
            'goles_local.integer' => 'Los goles del equipo local deben ser un número entero.',
            'goles_local.min' => 'Los goles del equipo local no pueden ser negativos.',
            'goles_visitante.required' => 'Los goles del equipo visitante son obligatorios.',
            'goles_visitante.integer' => 'Los goles del equipo visitante deben ser un número entero.',
            'goles_visitante.min' => 'Los goles del equipo visitante no pueden ser negativos.',
        ];
    }
}

