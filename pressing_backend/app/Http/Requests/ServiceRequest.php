<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $serviceId = $this->route('service')?->id ?? 'NULL';

        return [
            'libelle' => 'required|string|max:255|unique:services,libelle,' . $serviceId,
            'description' => 'nullable|string',
            'prix_unitaire' => 'required|numeric|min:0',
            'actif' => 'sometimes|boolean',
        ];
    }
}
