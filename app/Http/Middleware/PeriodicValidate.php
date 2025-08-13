<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Periodic;

class PeriodicValidate
{

    public function handle(Request $request, Closure $next): Response
    {
        if(! ($periodic = Periodic::current()) && $request->path() !== 'periodics/new' ) {
            return redirect('/periodics/new');
        }

        $request->attributes->set('periodic', $periodic);

        return $next($request);
    }
}
