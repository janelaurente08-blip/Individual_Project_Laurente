<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BaseProductRequest extends FormRequest
{
   public function mappedAttributes(array $otherAttributes = []): array
   {
      $attributeMap = array_merge([
         'data.attributes.product' => 'product',
         'data.attributes.description' => 'description',
         'data.attributes.status' => 'status',
         'data.relationships.user.data.id' => 'user_id'
      ], $otherAttributes);

      $attributesToUpdate = [];

      foreach ($attributeMap as $key => $attribute) {
         if ($this->has($key)) {
            $attributesToUpdate[$attribute] = $this->input($key);
         }
      }
    
      return $attributesToUpdate;
   }

   public function messages()
   {
        return [
            'data.attributes.status.in' => 'The status must be one of the following values: A, C, H, X.',
        ];
   }
    
}
