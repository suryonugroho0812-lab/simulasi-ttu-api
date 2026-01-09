<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class TestController extends Controller
{
    public function index()
    {
        return response()->json([
            'status' => 'ok',
            'message' => 'Laravel 11 API ready'
        ]);
    }
}
