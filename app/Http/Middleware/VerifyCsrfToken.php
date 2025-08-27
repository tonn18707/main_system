<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        '/get-table-first-load',
        '/filter-request',
        // '/login_check'
        // '/login_checks'
    ];
}
//  tap
//  all 4
//  MP 3
//  CRM 1
