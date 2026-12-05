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

    // Correct symbolic link already exists.
    if (is_link($publicStorage)) {
        return;
    }

    // Check whether public/storage is only an empty
    // deployment-created directory containing .gitignore.
    if (is_dir($publicStorage)) {
        $contents = array_values(array_diff(
            scandir($publicStorage),
            ['.', '..']
        ));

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

    if (!file_exists($publicStorage)) {
        if (!symlink($storagePath, $publicStorage)) {
            logger()->error('Failed to create Laravel storage symbolic link.');
        }
    }
}

}
