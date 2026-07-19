<?php

$basePath = __DIR__ . '/../../';

// Generate Models
$models = [
    'Grade' => [
        'fillable' => "['name', 'slug', 'description', 'sort_order', 'status', 'icon', 'color']",
        'relations' => "
    public function subjects() { return \$this->hasMany(Subject::class); }
    public function courses() { return \$this->hasMany(Course::class); }
"
    ],
    'Subject' => [
        'fillable' => "['grade_id', 'name', 'slug', 'description', 'icon', 'color', 'status']",
        'relations' => "
    public function grade() { return \$this->belongsTo(Grade::class); }
    public function courses() { return \$this->hasMany(Course::class); }
"
    ],
    'Category' => [
        'fillable' => "['parent_id', 'name', 'slug', 'description', 'image', 'status', 'sort_order']",
        'relations' => "
    public function parent() { return \$this->belongsTo(Category::class, 'parent_id'); }
    public function children() { return \$this->hasMany(Category::class, 'parent_id'); }
    public function courses() { return \$this->hasMany(Course::class); }
"
    ],
    'Course' => [
        'fillable' => "['uuid', 'teacher_id', 'grade_id', 'subject_id', 'category_id', 'title', 'slug', 'short_description', 'full_description', 'price', 'discount', 'is_free', 'status', 'thumbnail', 'cover', 'published_at', 'is_featured', 'seo_title', 'seo_description']",
        'relations' => "
    protected \$casts = [
        'is_free' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'published_at' => 'datetime',
    ];

    public function teacher() { return \$this->belongsTo(User::class, 'teacher_id'); }
    public function grade() { return \$this->belongsTo(Grade::class); }
    public function subject() { return \$this->belongsTo(Subject::class); }
    public function category() { return \$this->belongsTo(Category::class); }
    public function sections() { return \$this->hasMany(CourseSection::class); }
"
    ],
    'CourseSection' => [
        'fillable' => "['course_id', 'title', 'description', 'sort_order']",
        'relations' => "
    public function course() { return \$this->belongsTo(Course::class); }
"
    ]
];

foreach ($models as $model => $data) {
    $file = $basePath . "app/Models/{$model}.php";
    $content = <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class {$model} extends Model
{
    use HasFactory;

    protected \$fillable = {$data['fillable']};
{$data['relations']}
}
PHP;

    // Special case for course (SoftDeletes)
    if ($model === 'Course') {
        $content = str_replace('use HasFactory;', 'use HasFactory, SoftDeletes;', $content);
    }
    
    file_put_contents($file, $content);
}

// Ensure Interface Directory exists
@mkdir($basePath . 'app/Repositories/Interfaces', 0755, true);

// Create Repositories
$entities = ['Grade', 'Subject', 'Category', 'Course', 'CourseSection'];

foreach ($entities as $entity) {
    // Interface
    $interfaceContent = <<<PHP
<?php

namespace App\Repositories\Interfaces;

interface {$entity}RepositoryInterface
{
    public function all();
    public function find(\$id);
    public function create(array \$data);
    public function update(\$id, array \$data);
    public function delete(\$id);
}
PHP;
    file_put_contents($basePath . "app/Repositories/Interfaces/{$entity}RepositoryInterface.php", $interfaceContent);

    // Repository
    $repoContent = <<<PHP
<?php

namespace App\Repositories;

use App\Models\\{$entity};
use App\Repositories\Interfaces\\{$entity}RepositoryInterface;

class {$entity}Repository implements {$entity}RepositoryInterface
{
    public function all()
    {
        return {$entity}::all();
    }

    public function find(\$id)
    {
        return {$entity}::findOrFail(\$id);
    }

    public function create(array \$data)
    {
        return {$entity}::create(\$data);
    }

    public function update(\$id, array \$data)
    {
        \$model = \$this->find(\$id);
        \$model->update(\$data);
        return \$model;
    }

    public function delete(\$id)
    {
        return \$this->find(\$id)->delete();
    }
}
PHP;
    file_put_contents($basePath . "app/Repositories/{$entity}Repository.php", $repoContent);

    // Service
    @mkdir($basePath . 'app/Services', 0755, true);
    $serviceContent = <<<PHP
<?php

namespace App\Services;

use App\Repositories\Interfaces\\{$entity}RepositoryInterface;
use Illuminate\Support\Str;

class {$entity}Service
{
    protected \$repository;

    public function __construct({$entity}RepositoryInterface \$repository)
    {
        \$this->repository = \$repository;
    }

    public function getAll()
    {
        return \$this->repository->all();
    }

    public function findById(\$id)
    {
        return \$this->repository->find(\$id);
    }

    public function create(array \$data)
    {
        if (isset(\$data['name']) && empty(\$data['slug'])) {
            \$data['slug'] = Str::slug(\$data['name']);
        }
        if (isset(\$data['title']) && empty(\$data['slug'])) {
            \$data['slug'] = Str::slug(\$data['title']);
        }
        return \$this->repository->create(\$data);
    }

    public function update(\$id, array \$data)
    {
        return \$this->repository->update(\$id, \$data);
    }

    public function delete(\$id)
    {
        return \$this->repository->delete(\$id);
    }
}
PHP;
    file_put_contents($basePath . "app/Services/{$entity}Service.php", $serviceContent);
}

echo "Phase 5 Models, Repositories, and Services generated successfully.\n";
