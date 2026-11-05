<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\ApiResponses;

class APIController extends Controller
{
    use ApiResponses;
    
    public function include(string $relationship)
    {
        $params = request()->query('include');

        if(!isset($params)) return false;
    
        $includes = explode(',', strtolower($params));
        return in_array(strtolower($relationship), $includes);
    }
}
