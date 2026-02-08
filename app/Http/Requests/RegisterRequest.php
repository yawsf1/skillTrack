<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'last_name' => 'nullable|string|max:255|min:3',
            'first_name' => 'nullable|string|max:255|min:3',
            'user_name' => 'required|string|max:500|min:3|unique:users,user_name',
            'avatar' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'email' => 'required|email|unique:users,email|max:255|min:3',
            'password' => 'required|confirmed|min:8',
        ];
    }
 public function messages(){
        return [
            'first_name.string' => 'Le prénom doit être une chaîne de caractères.',
            'first_name.min' => 'Le prénom doit contenir au moins 3 caractères.',
            'first_name.max' => 'Le prénom ne peut pas dépasser 255 caractères.',
            
            'last_name.string' => 'Le nom doit être une chaîne de caractères.',
            'last_name.min' => 'Le nom doit contenir au moins 3 caractères.',
            'last_name.max' => 'Le nom ne peut pas dépasser 255 caractères.',

            'user_name.required' => "Le nom d'utilisateur est obligatoire.",
            'user_name.string' => "Le nom d'utilisateur doit être une chaîne de caractères.",
            'user_name.min' => "Le nom d'utilisateur doit contenir au moins 3 caractères.",
            'user_name.max' => "Le nom d'utilisateur ne peut pas dépasser 500 caractères.",
            'user_name.unique' => "Ce nom d'utilisateur est déjà utilisé.",

            'avatar.image' => "L'avatar doit être une image.",
            'avatar.mimes' => "L'avatar doit être au format PNG, JPG ou JPEG.",
            'avatar.max' => "L'avatar ne peut pas dépasser 2 Mo.",

            'email.required' => "L'email est obligatoire.",
            'email.email' => "L'email n'est pas valide.",
            'email.min' => "L'email doit contenir au moins 3 caractères.",
            'email.max' => "L'email ne peut pas dépasser 255 caractères.",
            'email.unique' => "Cet email est déjà utilisé.",

            'password.required' => "Le mot de passe est obligatoire.",
            'password.min' => "Le mot de passe doit contenir au moins 8 caractères.",
            'password.confirmed' => "La confirmation du mot de passe ne correspond pas au mot de passe.",
        ];
    }
}
