<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {

        switch ($this->method()) {

            case 'GET':
                return [];
                break;

            case 'POST':
                return [

                    'title' => 'required|min:5|max:255',
                    'slug' => 'required|min:5|max:255'
                ];

            case 'PUT':
                return [
                    'title' => 'required|min:5|max:255',
                    'slug' => 'required|min:5|max:255'
                ];
                break;
        }
    }


    public function messages()
    {
        return [

            "title.required" => "El title es requerido",
            "title.min" => "El title debe tener al menos 5 caracteres",
            "slug.required" => "El slug es requerido",
            "slug.min" => "El slug debe tener al menos 5 caracteres",
        ];
    }
}
