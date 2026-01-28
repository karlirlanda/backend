<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    public function handle($request, $next)
    {
        return parent::handle($request, $next);
    }

    protected $except = [
        '*'
    ];
}
