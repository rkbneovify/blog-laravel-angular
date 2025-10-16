<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BuildAndCopyAngular extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'build:angular';

    /**
     * The console command description.
     */
    protected $description = 'Build Angular frontend and copy files to Laravel public directory';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🚀 Building Angular app...');

        $angularPath = base_path('resources/frontend/angular');

        // Build command
        $buildCommand = "cd \"$angularPath\" && ng build --configuration production --base-href=/";

        passthru($buildCommand, $buildResult);

        if ($buildResult !== 0) {
            $this->error('❌ Angular build failed!');
            return 1;
        }

        $source = public_path('angular/browser');
        $destination = public_path('/');

        $this->info("📁 Copying Angular files from {$source} to {$destination}...");

        if (!File::exists($source)) {
            $this->error("❌ Source folder not found: {$source}");
            return 1;
        }

        // Create destination if it doesn't exist
        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        // Copy folder recursively
        File::copyDirectory($source, $destination);

        $this->info("✅ Angular build complete and files copied successfully.");
        return 0;
    }
}