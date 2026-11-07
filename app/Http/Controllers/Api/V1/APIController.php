<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\ApiResponses;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
class APIController extends Controller
{
    use ApiResponses, AuthorizesRequests;

    public function include(string $relationship)
    {
        $params = request()->query('include');

        if(!isset($params)) return false;
    
        $includes = explode(',', strtolower($params));
        return in_array(strtolower($relationship), $includes);  
    }

    public function isAble(string $ability, mixed $target): bool
    {
        try{
            $this->authorize($ability, $target);
            return true;
        } catch (AuthorizationException $e) {
            return false;
            // return $e->getMessage();
        }
        
    }
}
