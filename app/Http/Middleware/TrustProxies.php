<?php

namespace App\Http\Middleware;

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

    /**
     * Trust the calling proxy while developing so a public tunnel
     * (Cloudflare, ngrok) keeps HTTPS and the real host on generated URLs.
     *
     * @return array<int, string>|string|null
     */
    protected function proxies()
    {
        if ($this->proxies !== null) {
            return $this->proxies;
        }

        if (app()->environment('local')) {
            return '*';
        }

        return null;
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
