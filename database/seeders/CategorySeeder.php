<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Seed course categories with parent categories and their subcategories.
     * Covers the main technology disciplines used on the platform.
     */
    public function run(): void
    {
        $categories = [
            [
                'name'        => 'البرمجة',
                'description' => 'تعلم أساسيات البرمجة والخوارزميات وهياكل البيانات بلغات مختلفة.',
                'sort_order'  => 1,
                'children'    => [
                    ['name' => 'Python',           'sort_order' => 1],
                    ['name' => 'Java',              'sort_order' => 2],
                    ['name' => 'C++',               'sort_order' => 3],
                    ['name' => 'C#',                'sort_order' => 4],
                    ['name' => 'Go (Golang)',        'sort_order' => 5],
                    ['name' => 'Rust',              'sort_order' => 6],
                    ['name' => 'خوارزميات وهياكل البيانات', 'sort_order' => 7],
                ],
            ],
            [
                'name'        => 'تطوير الواجهات (Frontend)',
                'description' => 'بناء واجهات المستخدم التفاعلية باستخدام أحدث التقنيات.',
                'sort_order'  => 2,
                'children'    => [
                    ['name' => 'HTML & CSS',        'sort_order' => 1],
                    ['name' => 'JavaScript',        'sort_order' => 2],
                    ['name' => 'TypeScript',        'sort_order' => 3],
                    ['name' => 'React.js',          'sort_order' => 4],
                    ['name' => 'Vue.js',            'sort_order' => 5],
                    ['name' => 'Angular',           'sort_order' => 6],
                    ['name' => 'Next.js',           'sort_order' => 7],
                    ['name' => 'Tailwind CSS',      'sort_order' => 8],
                ],
            ],
            [
                'name'        => 'تطوير الخادم (Backend)',
                'description' => 'بناء واجهات برمجية وخوادم قوية وقابلة للتوسع.',
                'sort_order'  => 3,
                'children'    => [
                    ['name' => 'Node.js',           'sort_order' => 1],
                    ['name' => 'Laravel (PHP)',      'sort_order' => 2],
                    ['name' => 'Django (Python)',    'sort_order' => 3],
                    ['name' => 'Spring Boot (Java)', 'sort_order' => 4],
                    ['name' => 'ASP.NET Core',      'sort_order' => 5],
                    ['name' => 'Express.js',        'sort_order' => 6],
                    ['name' => 'GraphQL & REST API','sort_order' => 7],
                ],
            ],
            [
                'name'        => 'قواعد البيانات',
                'description' => 'تصميم وإدارة قواعد البيانات العلائقية وغير العلائقية.',
                'sort_order'  => 4,
                'children'    => [
                    ['name' => 'MySQL',             'sort_order' => 1],
                    ['name' => 'PostgreSQL',        'sort_order' => 2],
                    ['name' => 'MongoDB',           'sort_order' => 3],
                    ['name' => 'Redis',             'sort_order' => 4],
                    ['name' => 'SQLite',            'sort_order' => 5],
                    ['name' => 'Firebase',          'sort_order' => 6],
                ],
            ],
            [
                'name'        => 'تطوير التطبيقات (Mobile)',
                'description' => 'بناء تطبيقات الجوال لأنظمة Android وiOS.',
                'sort_order'  => 5,
                'children'    => [
                    ['name' => 'Flutter',           'sort_order' => 1],
                    ['name' => 'React Native',      'sort_order' => 2],
                    ['name' => 'Android (Kotlin)',  'sort_order' => 3],
                    ['name' => 'iOS (Swift)',        'sort_order' => 4],
                ],
            ],
            [
                'name'        => 'الذكاء الاصطناعي وتعلم الآلة',
                'description' => 'أساسيات وتطبيقات الذكاء الاصطناعي والتعلم العميق.',
                'sort_order'  => 6,
                'children'    => [
                    ['name' => 'Machine Learning',  'sort_order' => 1],
                    ['name' => 'Deep Learning',     'sort_order' => 2],
                    ['name' => 'Natural Language Processing (NLP)', 'sort_order' => 3],
                    ['name' => 'Computer Vision',   'sort_order' => 4],
                    ['name' => 'TensorFlow & Keras','sort_order' => 5],
                    ['name' => 'PyTorch',           'sort_order' => 6],
                    ['name' => 'LLMs & Prompt Engineering', 'sort_order' => 7],
                ],
            ],
            [
                'name'        => 'DevOps والبنية التحتية',
                'description' => 'أتمتة النشر وإدارة السحابة والبنية التحتية الحديثة.',
                'sort_order'  => 7,
                'children'    => [
                    ['name' => 'Docker & Kubernetes', 'sort_order' => 1],
                    ['name' => 'CI/CD Pipelines',   'sort_order' => 2],
                    ['name' => 'AWS',               'sort_order' => 3],
                    ['name' => 'Google Cloud (GCP)','sort_order' => 4],
                    ['name' => 'Azure',             'sort_order' => 5],
                    ['name' => 'Linux & Shell',     'sort_order' => 6],
                    ['name' => 'Nginx & Apache',    'sort_order' => 7],
                ],
            ],
            [
                'name'        => 'الأمن السيبراني',
                'description' => 'حماية الأنظمة والشبكات من الاختراق والهجمات الإلكترونية.',
                'sort_order'  => 8,
                'children'    => [
                    ['name' => 'أمن الشبكات',       'sort_order' => 1],
                    ['name' => 'الاختبار الاختراقي (Penetration Testing)', 'sort_order' => 2],
                    ['name' => 'أمن تطبيقات الويب', 'sort_order' => 3],
                    ['name' => 'Ethical Hacking',   'sort_order' => 4],
                    ['name' => 'التشفير وحماية البيانات', 'sort_order' => 5],
                ],
            ],
            [
                'name'        => 'تصميم واجهة المستخدم (UI/UX)',
                'description' => 'تصميم تجارب مستخدم جذابة وسهلة الاستخدام.',
                'sort_order'  => 9,
                'children'    => [
                    ['name' => 'Figma',             'sort_order' => 1],
                    ['name' => 'Adobe XD',          'sort_order' => 2],
                    ['name' => 'مبادئ UI/UX',       'sort_order' => 3],
                    ['name' => 'نماذج الأولية (Prototyping)', 'sort_order' => 4],
                    ['name' => 'تجربة المستخدم (UX Research)', 'sort_order' => 5],
                ],
            ],
            [
                'name'        => 'علم البيانات',
                'description' => 'تحليل البيانات واستخراج الرؤى بأدوات احترافية.',
                'sort_order'  => 10,
                'children'    => [
                    ['name' => 'تحليل البيانات',    'sort_order' => 1],
                    ['name' => 'Pandas & NumPy',    'sort_order' => 2],
                    ['name' => 'Data Visualization','sort_order' => 3],
                    ['name' => 'Power BI',          'sort_order' => 4],
                    ['name' => 'Tableau',           'sort_order' => 5],
                    ['name' => 'Statistics for Data Science', 'sort_order' => 6],
                ],
            ],
        ];

        foreach ($categories as $parentData) {
            $children = $parentData['children'] ?? [];
            unset($parentData['children']);

            $slug = Str::slug($parentData['name'], '-');
            // Ensure uniqueness in case of re-run
            $parentData['slug']   = $this->uniqueSlug($slug);
            $parentData['status'] = 'active';

            $parent = Category::create($parentData);

            foreach ($children as $index => $childData) {
                $childSlug = Str::slug($parentData['slug'] . '-' . $childData['name'], '-');
                Category::create([
                    'parent_id'   => $parent->id,
                    'name'        => $childData['name'],
                    'slug'        => $this->uniqueSlug($childSlug),
                    'status'      => 'active',
                    'sort_order'  => $childData['sort_order'],
                ]);
            }
        }
    }

    /**
     * Generate a unique slug by appending a suffix if already taken.
     */
    private function uniqueSlug(string $slug): string
    {
        $original = $slug;
        $count    = 1;

        while (Category::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }
}

