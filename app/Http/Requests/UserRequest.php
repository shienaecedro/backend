<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Route; //Import the Route facade to access the current route information

class UserRequest extends FormRequest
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
        if(Route::is('user.store')) {
            return [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ];
        } elseif(Route::is('user.login')) {
            return [
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
            ];

        } elseif(Route::is('user.update')) {
            return [
                'name' => 'required|string|max:255',
            ];
        } elseif(Route::is('user.email')) {
            return [
                'email' => 'required|string|email|max:255',
            ];
        } elseif(Route::is('user.password')) {
            return [
                'password' => 'required|string|min:8|confirmed',
            ];
        } elseif(Route::is('user.image') || Route::is('profile.image')) {
            return [ 
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ];
        }
        return [];
    }
}