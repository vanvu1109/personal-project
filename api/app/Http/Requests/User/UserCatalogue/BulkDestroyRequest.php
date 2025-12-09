<?php

namespace App\Http\Requests\User\UserCatalogue;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;
class BulkDestroyRequest extends BaseRequest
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
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:user_catalogues,id,deleted_at,NULL'
        ];
    }
}
