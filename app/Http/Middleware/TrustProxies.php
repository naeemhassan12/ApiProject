<?php

namespace App\Http\Middleware;

use Symfony\Component\HttpFoundation\Request as SymfonyRequest;

class TrustProxies extends \Illuminate\Http\Middleware\TrustProxies
{
    /**
     * The trusted proxies for this application.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies;

}
