<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Permissions\V1\Abilities;

class UpdateProductRequest extends BaseProductRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules =  [
            'data.attributes.product' => ['sometimes', 'string'],
            'data.attributes.description' => ['sometimes', 'string'],
            'data.attributes.status' => ['sometimes', 'string', 'in:A,C,H,X'],
            'data.relationships.user.data.id' => 'prohibited'
        ];

        if($this->user()?->tokenCan(Abilities::UpdateProduct))
        {
            $rules['data.relationships.user.data.id'] = ['sometimes', 'integer', 'exists:users,id'];
        }

        return $rules;
    }
}
