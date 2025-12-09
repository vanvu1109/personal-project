<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Response;
use Illuminate\Contracts\Validation\Validator;
class BaseRequest extends FormRequest
{
      public function failedValidation(Validator $validator ) {
        $resource = ApiResource::error($validator->errors(), 'Email hoac mat khau khong chinh xac', Response::HTTP_UNPROCESSABLE_ENTITY);
        throw new HttpResponseException($resource);
      }
}
