<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class BaseController extends Controller
{
    protected function successMessage($message = "Operation successful")
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
        ]);
    }

    protected function errorMessage($message = "Something went wrong")
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
        ]);
    }
}
