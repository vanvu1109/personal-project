<?php

namespace App\Http\Requests\Permission\Permission;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;
class BulkDestroyRequest extends BaseRequest
{
    /**
     * Determine if the Permission is authorized to make this request.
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
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:permissions,id,deleted_at,NULL'
        ];
    }
}
