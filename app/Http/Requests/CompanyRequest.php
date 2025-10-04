<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest {
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */

    public function authorize() {
        return true;
    }

    /**
    * Get the validation rules that apply to the request.
    *
    * @return array<string, mixed>
    */

    public function rules() {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
        ];

        // logo validation for create/update
        if ( $this->hasFile( 'logo' ) ) {
            $rules[ 'logo' ] = 'image|mimes:jpg,png,jpeg|dimensions:min_width=100,min_height=100|max:2048';
            // dimensions optional;
        }

        return $rules;
    }

}
