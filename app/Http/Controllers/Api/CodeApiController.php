<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class CodeApiController extends Controller
{
    public function getLanguageList()
    {
        return response()->json([
            'status' => true,
        ], 201);

    }

    public function executeCode()
    {
        return response()->json([
            'status' => true,
        ], 201);
    }
}
