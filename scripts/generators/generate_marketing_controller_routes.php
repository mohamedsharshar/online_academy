<?php

$basePath = __DIR__ . '/../../';

// Create MarketingController
$controllerPath = $basePath . 'app/Http/Controllers/MarketingController.php';
file_put_contents($controllerPath, <<<'PHP'
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MarketingController extends Controller
{
    public function home()
    {
        return view('landing.home');
    }

    public function about()
    {
        return view('landing.about');
    }

    public function teachers()
    {
        return view('landing.teachers');
    }

    public function courses()
    {
        return view('landing.courses');
    }

    public function pricing()
    {
        return view('landing.pricing');
    }

    public function faq()
    {
        return view('landing.faq');
    }

    public function blog()
    {
        return view('landing.blog');
    }

    public function contact()
    {
        return view('landing.contact');
    }

    public function terms()
    {
        return view('landing.legal', ['page' => 'terms']);
    }

    public function privacy()
    {
        return view('landing.legal', ['page' => 'privacy']);
    }
}
PHP);

echo "Marketing Controller created.\n";
