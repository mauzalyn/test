<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Bahasa
{
    public function handle(Request $request, Closure $next)
    {
        app()->setLocale(session('bahasa', 'id'));
        return $next($request);
    }
}