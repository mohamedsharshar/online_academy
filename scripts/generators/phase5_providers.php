<?php

$basePath = __DIR__ . '/../../';

$providerPath = $basePath . 'app/Providers/RepositoryServiceProvider.php';

$content = <<<PHP
<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        \$this->app->bind(\App\Repositories\Interfaces\GradeRepositoryInterface::class, \App\Repositories\GradeRepository::class);
        \$this->app->bind(\App\Repositories\Interfaces\SubjectRepositoryInterface::class, \App\Repositories\SubjectRepository::class);
        \$this->app->bind(\App\Repositories\Interfaces\CategoryRepositoryInterface::class, \App\Repositories\CategoryRepository::class);
        \$this->app->bind(\App\Repositories\Interfaces\CourseRepositoryInterface::class, \App\Repositories\CourseRepository::class);
        \$this->app->bind(\App\Repositories\Interfaces\CourseSectionRepositoryInterface::class, \App\Repositories\CourseSectionRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
PHP;

file_put_contents($providerPath, $content);

// Register it in bootstrap/providers.php
$bootstrapPath = $basePath . 'bootstrap/providers.php';
$bootstrapContent = file_get_contents($bootstrapPath);
if (strpos($bootstrapContent, 'App\Providers\RepositoryServiceProvider::class') === false) {
    $bootstrapContent = str_replace(
        'App\Providers\AppServiceProvider::class,',
        "App\Providers\AppServiceProvider::class,\n    App\Providers\RepositoryServiceProvider::class,",
        $bootstrapContent
    );
    file_put_contents($bootstrapPath, $bootstrapContent);
}

echo "Repository bindings generated and registered.\n";
