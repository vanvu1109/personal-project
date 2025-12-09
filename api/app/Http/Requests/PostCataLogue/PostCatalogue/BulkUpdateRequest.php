<?php

namespace App\Http\Requests\PostCataLogue\PostCatalogue;
use Illuminate\Validation\Rule;
use App\Http\Requests\BaseRequest;
class BulkUpdateRequest extends BaseRequest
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
        Rule::unique('user_catalogues', 'canonical')->ignore($id)
     */
     public function rules(): array
    {
        $rules = [
            'data' => 'required|array|min:1',
        ];
        $data = $this->input('data',[]);
        foreach($data as $key => $value){
            $id = $value['id'] ?? null;
            $rules["data.$key.id"] = 'required|integer|exists:post_catalogues,id';
            $rules["data.$key.name"] = 'required|string';
            $rules["data.$key.canonical"] = [
                'required',
                'string',
            ]; 
            $rules["data.$key.publish"] = 'integer|required|in:1,2';
        }
        return $rules;
    }
}
