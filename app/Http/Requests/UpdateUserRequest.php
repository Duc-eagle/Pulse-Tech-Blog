<?php

namespace App\Http\Requests;

<<<<<<< HEAD
use Illuminate\Contracts\Validation\ValidationRule;
=======
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
<<<<<<< HEAD
        return true;
=======
        return false;
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
    }

    /**
     * Get the validation rules that apply to the request.
     *
<<<<<<< HEAD
     * @return array<string, ValidationRule|array<mixed>|string>
=======
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
>>>>>>> 486e5a380a7316138abb94b489037c83eaaf6555
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}
