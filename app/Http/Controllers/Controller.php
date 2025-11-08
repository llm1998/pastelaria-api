<?php

namespace App\Http\Controllers;

use App\Traits\HttpResponseTrait;
use Laravel\Lumen\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use HttpResponseTrait;
}
