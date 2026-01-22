<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MasterProgrammingLanguage;
use Illuminate\Http\Request;

class ProgrammingLanguageController extends Controller
{
    public function index()
    {
        $languages = MasterProgrammingLanguage::all();

        return view('admin.programming_languages', compact('languages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'language' => 'required|string|max:255|unique:master_programming_language,language',
            'version' => 'nullable|string|max:255',
            'sample_code' => 'nullable|string',
        ]);

        MasterProgrammingLanguage::create([
            MasterProgrammingLanguage::NAME => $request->name,
            MasterProgrammingLanguage::LANGUAGE => $request->language,
            MasterProgrammingLanguage::VERSION => $request->version,
            MasterProgrammingLanguage::SAMPLE_CODE => $request->sample_code,
        ]);

        return back()->with('success', 'Programming language added successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'language' => 'required|string|max:255|unique:master_programming_language,language,'.$id,
            'version' => 'nullable|string|max:255',
            'sample_code' => 'nullable|string',
        ]);

        $language = MasterProgrammingLanguage::findOrFail($id);
        $language->update([
            MasterProgrammingLanguage::NAME => $request->name,
            MasterProgrammingLanguage::LANGUAGE => $request->language,
            MasterProgrammingLanguage::VERSION => $request->version,
            MasterProgrammingLanguage::SAMPLE_CODE => $request->sample_code,
        ]);

        return back()->with('success', 'Programming language updated successfully.');
    }

    public function destroy($id)
    {
        $language = MasterProgrammingLanguage::findOrFail($id);
        $language->delete();

        return back()->with('success', 'Programming language deleted successfully.');
    }
}
