<?php

namespace Database\Seeders;

use App\Models\MasterProgrammingLanguage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

/**
 * MasterProgrammingLanguageSeeder
 */
class MasterProgrammingLanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $languages = $this->getCodeListExternal();
        if (! empty($languages)) {
            foreach ($languages as $language) {
                MasterProgrammingLanguage::updateOrCreate(
                    ['language' => $language['language']],
                    [
                        'name' => $language['language'],
                        'sample_code' => '',
                        'version' => $language['version'],
                    ]
                );
            }
        }
    }

    /**
     * Method getCodeListExternal
     *
     * @return void
     */
    private function getCodeListExternal()
    {
        $url = Config::get('app.external_api.code_executer_base').'api/v2/piston/runtimes';
        $response = Http::get($url);

        if ($response->successful()) {
            return $response->json();
        }

        return [];
    }
}
