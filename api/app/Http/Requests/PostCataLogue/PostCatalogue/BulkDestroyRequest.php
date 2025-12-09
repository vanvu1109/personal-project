<?php

namespace App\Http\Requests\PostCataLogue\PostCatalogue;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;
class BulkDestroyRequest extends BaseRequest
{
    /**
     * Determine if the PostCatalogue is authorized to make this request.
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
            'ids.*' => 'integer|exists:post_catalogues,id,deleted_at,NULL'
        ];
    }
}
