<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $isPublicLanding = $request->is('/') || $request->is('language/*');
        $locale = $isPublicLanding ? session('locale', 'id') : 'id';

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
