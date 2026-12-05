<?php

namespace App\Providers;


use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (!app()->environment('production')) {
            return;
        }

        $publicStorage = public_path('storage');
        $storagePath = storage_path('app/public');

        if (!is_dir($storagePath)) {
            return;
        }

        // Do nothing if the correct symbolic link already exists.
        if (is_link($publicStorage)) {
            return;
        }

        // Remove the deployment-created empty directory
        // only when it contains nothing except .gitignore.
        if (is_dir($publicStorage)) {
            $contents = array_diff(
                scandir($publicStorage),
                ['.', '..']
            );

            if ($contents === ['.gitignore']) {
                unlink($publicStorage . '/.gitignore');
                rmdir($publicStorage);
            } else {
                logger()->warning(
                    'Cannot create storage link: public/storage is not empty.'
                );
                return;
            }
        }

        // Create the symbolic link.
        if (!file_exists($publicStorage)) {
            symlink($storagePath, $publicStorage);
        }
    }
}
