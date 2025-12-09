<?php

namespace App\Http\Requests\Post\Post;

use App\Http\Requests\BaseRequest;
use Illuminate\Validation\Rule;
class BulkDestroyRequest extends BaseRequest
{
    /**
     * Determine if the Post is authorized to make this request.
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
            'ids.*' => 'integer|exists:posts,id,deleted_at,NULL'
        ];
    }
}
