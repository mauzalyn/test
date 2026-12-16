<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Bahasa
{
    public function handle(Request $request, Closure $next)
{
    $bahasa = session('bahasa', 'id');
    app()->setLocale($bahasa);
    \Carbon\Carbon::setLocale($bahasa);
    return $next($request);
}
    
}