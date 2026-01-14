<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class CodeApiController extends Controller
{
    /**
     * Method executeCode
     *
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function executeCode(Request $request)
    {
        try {
            $validated = $request->validate([
                'language' => 'required|string',
                'version' => 'required|string',
                'content' => 'required|string',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => false,
                'errors' => $e->errors(),
            ], 422);
        }

        $url = Config::get('app.external_api.code_executer_base').'api/v2/piston/execute';

        $response = Http::post($url, [
            'language' => $validated['language'],
            'version' => $validated['version'],
            'files' => [
                [
                    'name' => 'main',
                    'content' => $validated['content'],
                ],
            ],
        ]);

        if ($response->successful()) {
            $result = $response->json();

            return response()->json([
                'status' => true,
                'output' => $result['run']['output'] ?? '',
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Failed to execute code',
        ], $response->status() ?: 500);
    }
}
