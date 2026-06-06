<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminNotLogged
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('admin')) {
            return redirect()->to('/admin');
        }

        return $next($request);
    }
}
