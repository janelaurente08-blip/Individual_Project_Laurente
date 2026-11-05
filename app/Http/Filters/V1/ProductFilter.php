<?php

namespace App\Http\Filters\V1;



class ProductFilter extends QueryFilter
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
        $allowed = array_intersect(explode(',', $value), ['author']);
        return $this->builder->with($allowed);
    }

    public function status(string $value)
    {
        return $this->builder->whereIn('status', explode(',', $value));
    }

    public function product(string $value)
    {
        $likeStr = str_replace('*', '%', $value);
        return $this->builder->where('product', 'like', $likeStr);
    }
    
}
