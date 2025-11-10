<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class PintCommand extends Command
{
    protected $signature = 'format:fix {--path=* : Optional paths to format}';

    protected $description = 'Run Laravel Pint to format PHP code';

    public function handle()
    {
        $paths = $this->option('path');

        // If no paths are provided, use default Laravel directories
        if (empty($paths)) {
            $paths = ['app', 'routes', 'database', 'tests', 'config'];
        }

        // Determine correct Pint executable for OS
        $pintExecutable = file_exists(base_path('vendor/bin/pint.bat'))
            ? base_path('vendor/bin/pint.bat')   // Windows
            : base_path('vendor/bin/pint');      // Linux/macOS

        $command = array_merge([$pintExecutable], $paths);

        $process = new Process($command);
        $process->run(function ($type, $buffer) {
            echo $buffer;
        });

        return $process->getExitCode();
    }
}
