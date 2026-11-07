<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use App\Permissions\V1\Abilities;

class StoreProductRequest extends BaseProductRequest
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
        $userIdAttr = $this->routeIs('products.store') ? 'data.relationships.user.data.id' : 'user';

        $user = $this->user();
        $userRule = 'required|integer|exists:users,id';
        $rules =  [
            'data' => ['required', 'array'],
            'data.attributes' => ['required', 'array'],
            'data.attributes.product' => ['required', 'string'],
            'data.attributes.description' => ['required', 'string'],
            'data.attributes.status' => ['required', 'string', 'in:A,C,H,X'],
            $userIdAttr => $user ? $userRule.'|size:'.$user->id : $userRule
        ];

        if($user?->tokenCan(Abilities::CreateProduct))
        {
            $rules[$userIdAttr] = $userRule;
        }

        return $rules;
    }

    protected function prepareForValidation(): void
    {
        if($this->routeIs('users.products.store'))
        {
            $this->merge([
                'user' => $this->route('user')->getKey()
            ]);
        }
    }

    // public function bodyParameters(): array
    // {
    //     $documentation = [
    //         'data.attributes.product' => [
    //             'description' => 'The product name',
    //             'example' => 'Wireless headphone'
    //         ],
    //         'data.attributes.description' => [
    //             'description' => 'The product description',
    //             'example' => 'Over-ear noise cancelling headphones'
    //         ],
    //         'data.attributes.status' => [
    //             'description' => 'The status: A, C, H or X',
    //             'example' => 'A'
    //         ]
    //     ];

    //     if($this->routeIs('products.store'))
    //     {
    //         $documentation['data.relationship.user.data.id'] = [
    //             'description' => 'The id of the author assigned to the product.',
    //             'example' => 1
    //         ];
    //     }
    //     else
    //     {
    //         $documentation['user'] = [
    //             'description' => 'The author id. It is taken from the URL, so repeat the {user} path value.' ,
    //             'example' => 1
    //         ];
    //     }

    //     return $documentation;
    // }
}
