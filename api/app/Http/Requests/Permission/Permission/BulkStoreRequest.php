<?php

namespace App\Http\Requests\Permission\Permission;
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
            'data.*.name' => 'required|string',
            'data.*.publish' => 'required|in:1,2',
            'data.*.module' => 'required|string',
            'data.*.canonical' => 'required|string|unique:permissions',
            'data.*.user_catalogues' => 'sometimes|array',
            'data.*.user_catalogues.*' => 'integer|exists:user_catalogues   ,id',
        ];
    }
}
