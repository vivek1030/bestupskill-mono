<?php

namespace App\Http\Controllers;

use App\Models\MasterProgrammingLanguage;

/**
 * CodeController
 */
class CodeController extends Controller
{
    /**
     * Method showCodingLanguage
     *
     * @return void
     */
    public function showCodingLanguage()
    {
        $languages = MasterProgrammingLanguage::select('name', 'language', 'version')->get()->toArray();

        return view('playground.list', [
            'languages' => $languages,
        ]);
    }

    /**
     * Method showBySlug
     *
     * @param  $slug  $slug [explicite description]
     * @return void
     */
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

        $langName = $currentLanguage['name']; // Assuming 'name' holds the display name like "Java", "Python"

        $pageTitle = "Online {$langName} Compiler - Run {$langName} Code Online | BestUpSkill";
        $pageDescription = "Free online {$langName} compiler and playground. Write, run, and test {$langName} code instantly in your browser with our powerful online editor.";

        return view('playground.code', [
            'current_language' => $currentLanguage,
            'languages' => json_encode($languages),
            'pageTitle' => $pageTitle,
            'pageDescription' => $pageDescription,
        ]);
    }
}
