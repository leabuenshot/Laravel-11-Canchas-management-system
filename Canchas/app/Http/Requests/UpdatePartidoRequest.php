<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePartidoRequest extends FormRequest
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
            'torneo_id' => ['required', 'exists:torneos,id'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'fecha' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
            'cancha_id' => ['required', 'exists:canchas,id'],
            'local_id' => ['required', 'exists:equipos,id', 'different:visitante_id'],
            'visitante_id' => ['required', 'exists:equipos,id', 'different:local_id'],
            'estado' => ['required', Rule::in(['programado', 'finalizado', 'reprogramado', 'suspendido', 'cancelado_clima', 'en_evaluacion', 'cambio_cancha'])],
            'motivo' => ['nullable', 'string', 'max:500'],
            'fixture_version' => ['nullable', 'integer', 'min:1'],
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
            'torneo_id.required' => 'El torneo es obligatorio.',
            'torneo_id.exists' => 'El torneo seleccionado no existe.',
            'categoria_id.required' => 'La categoría es obligatoria.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'fecha.required' => 'La fecha es obligatoria.',
            'fecha.date' => 'La fecha debe ser válida.',
            'hora.required' => 'La hora es obligatoria.',
            'hora.date_format' => 'La hora debe tener el formato HH:mm.',
            'cancha_id.required' => 'La cancha es obligatoria.',
            'cancha_id.exists' => 'La cancha seleccionada no existe.',
            'local_id.required' => 'El equipo local es obligatorio.',
            'local_id.exists' => 'El equipo local seleccionado no existe.',
            'local_id.different' => 'El equipo local y visitante deben ser diferentes.',
            'visitante_id.required' => 'El equipo visitante es obligatorio.',
            'visitante_id.exists' => 'El equipo visitante seleccionado no existe.',
            'visitante_id.different' => 'El equipo visitante y local deben ser diferentes.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado seleccionado no es válido.',
            'motivo.max' => 'El motivo no puede tener más de 500 caracteres.',
        ];
    }
}

