<?php

namespace App\Http\Filters\V1;

class AuthorFilter extends QueryFilter
{
    /**
     * Create a new class instance.
     */
    protected array $sortable = [
        'product',
        'status',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    public function id(string $value)
    {
        return $this->builder->whereIn('user_id', explode(',', $value));
    }

    public function name(string $value)
    {
        $likeStr = str_replace('*', '%', $value);
        return $this->builder->where('name', 'like', $likeStr);
    }

    public function email(string $value)
    {
        $likeStr = str_replace('*', '%', $value);
        return $this->builder->where('email', 'like', $likeStr);
    }

    public function createdAt(string $value)
    {
        $dates = explode(',', $value);
        if(count($dates) > 1) return $this->builder->whereBetween('created_at', $dates);

        return $this->builder->whereDate('created_at', $value);
    }

    public function updatedAt(string $value)
    {
        $dates = explode(',', $value);
        if(count($dates) > 1) return $this->builder->whereBetween('updated_at', $dates);

        return $this->builder->whereDate('updated_at', $value);
    }
    
    public function include(string $value)
    {
        $allowed = array_intersect(explode(',', $value), ['products']);
        return $this->builder->with($allowed);
    }
}
