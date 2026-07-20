<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class OptimizeResponse
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($this->isHtmlResponse($response)) {
            $output = $response->getContent();

            // Perform simple HTML minification
            $output = preg_replace(
                ['/<!--[^\[](.*?)[^\]]-->/s', "/<\?php/", "/\n([\S])/", "/\r/", "/\n/", "/\t/", "/ +/"],
                ['', "<?php\n", "$1", "", "", "", " "],
                $output
            );

            // Add deferred loading to custom JS automatically if script tags are not already deferred or async
            $output = preg_replace('/<script src="(?!.*(defer|async)).*?"><\/script>/', '<script src="$1" defer></script>', $output);

            $response->setContent($output);
        }

        return $response;
    }

    /**
     * Determine if the response is HTML.
     */
    protected function isHtmlResponse($response): bool
    {
        $contentType = $response->headers->get('Content-Type');
        return is_string($contentType) && strpos($contentType, 'text/html') !== false;
    }
}
