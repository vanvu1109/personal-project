<?php

namespace App\Http\Requests\User\UserCatalogue;
use App\Http\Requests\BaseRequest;

class BulkStoreRequest extends BaseRequest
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
            'data' => 'required|array',
            'data.*.name' => 'sometimes|required|string',
            'data.*.canonical' => 'sometimes|required|string|unique:user_catalogues',
            'data.*.publish' => 'required|in:1,2',
            'data.*.users' => 'sometimes',
            'data.*.users.*' => 'integer|exists:users,id',
        ];
    }
}
