<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;

abstract class BaseApiController extends Controller
{
    use ApiResponses;
}