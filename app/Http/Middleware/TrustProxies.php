<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies;

    public function handle(Request $request, Closure $next)
    {
        $trusted = config('app.trusted_proxies');
        if ($trusted === '*') {
            $this->proxies = '*';
        } elseif (is_string($trusted) && $trusted !== '') {
            $this->proxies = array_values(array_filter(array_map('trim', explode(',', $trusted))));
        } else {
            $this->proxies = null;
        }

        return parent::handle($request, $next);
    }

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}
