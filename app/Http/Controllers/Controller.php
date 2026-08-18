<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public $response = [
        'success' => true,
        'status' => 0,
        'msg' => '',
        'error' => '',
        'error_array' => [],
        'data' => [],
        'redirect_url' => '',
    ];
}
