<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    // L'enunciat envia "name" i "lastname"; "role" permet a l'admin canviar el rol
    protected function prepareForValidation(): void
    {
        foreach (['name' => 'first_name', 'lastname' => 'last_name'] as $from => $to) {
            if ($this->has($from)) {
                $this->merge([$to => $this->input($from)]);
            }
        }
        if ($this->has('email')) {
            $this->merge(['email' => mb_strtolower((string) $this->input('email'))]);
        }
    }

    public function rules(): array
    {
        return [
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'dni' => 'sometimes|required|string|size:9',
            'phone' => 'sometimes|required|string|max:20',
            'email' => ['sometimes', 'required', 'email', Rule::unique('users')->ignore($this->route('user'))],
            'password' => 'sometimes|required|string|min:8',
            'role' => 'sometimes|required|exists:roles,name',
        ];
    }
}
