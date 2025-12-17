<?php

namespace App\Http\Controllers;

use App\Models\MasterProgrammingLanguage;

class CodeController extends Controller
{
    public function showCodingLanguage()
    {
        return view('playground.list');
    }

    public function showBySlug($slug)
    {
        $languages = MasterProgrammingLanguage::select('name', 'language', 'sample_code', 'version')->get()->toArray();
        $filtered = array_values(array_filter($languages, function ($item) use ($slug) {
            return $item['language'] === $slug;
        }));

        if (empty($filtered)) {
            abort(404);
        }

        $currentLanguage = $filtered[0];

        return view('playground.code', [
            'current_language' => $currentLanguage,
            'languages' => json_encode($languages),
        ]);
    }
}
