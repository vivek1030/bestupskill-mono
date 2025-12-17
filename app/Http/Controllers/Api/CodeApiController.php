<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MasterProgrammingLanguage;

class CodeApiController extends Controller
{
    public function getLanguageList()
    {
        $languages = MasterProgrammingLanguage::select('id', 'name', 'language', 'sample_code', 'version')->get()->toArray();
        dd($languages);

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
