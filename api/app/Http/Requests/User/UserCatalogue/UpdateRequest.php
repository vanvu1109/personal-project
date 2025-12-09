<?php

namespace App\Http\Requests\User\UserCatalogue;
use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends BaseRequest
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
        $method = $this->getmethod();
        $sometimes = $method == 'PATCH' ? 'sometimes' : '';
        return [
            'name' => "{$sometimes}|required|string",
            'publish' => "{$sometimes}|required|in:1,2",
            'canonical' => [
                "{$sometimes}",
                'required',
                'string',
                Rule::unique('user_catalogues', 'canonical')->ignore($this->user_catalogue)
            ],
        ];
    }
}
