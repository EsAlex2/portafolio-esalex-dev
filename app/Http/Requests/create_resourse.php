<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class create_resourse extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'perfil' => 'required|array',
            'perfil.nombres' => 'required|string|max:150',
            'perfil.apellidos' => 'required|string|max:150',
            'perfil.titular' => 'required|string|max:100',
            'perfil.ubicacion' => 'nullable|string|max:150',
            'perfil.telefono' => 'nullable|string|max',
            'perfil.correo' => 'required|email|max:255'
        ];
    }

    public function messages(): array
    {
        return [
            'perfil.required' => 'Los campos para el perfil del portafolio son obligatorios',
            'perfil.array' => 'Los datos para el perfil del portafolio, deben ser un arreglo de datos',
            'perfil.nombres.required' => 'Los nombres del perfil son obligatorios para la creacion del perfil',
            'perfil.apellidos.required' => 'Los apellidos del perfil son obligatorios para la creacion del perfil',
            'perfil.titular.required' => 'El Titular debe es un campo obligatorio para la creacion del perfil',
            'perfil.correo.required' => 'El correo electronico es un campo obligatorio para la creacion del perfil'
        ];
    }
}
