<?php

namespace App\Http\Requests\Auth;
use App\Http\Requests\BaseRequest;


class AuthRequest extends BaseRequest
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
    public function rules(): array
    {
        return [
            'email' => 'string|required|email',
            'password' => 'required|min:6'
         ];
    }

   public function messages()
{
    return [
        'email.required' => 'Vui lòng nhập email.',
        'email.string'   => 'Email phải là chuỗi ký tự.',
        'email.email'    => 'Email không đúng định dạng.',

        'password.required' => 'Vui lòng nhập mật khẩu.',
        'password.min'      => 'Mật khẩu phải có ít nhất :min ký tự.',
    ];
}

}
