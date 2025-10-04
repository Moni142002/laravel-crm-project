<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminOnly
 {
    /**
    * Handle an incoming request.
    */

    public function handle( Request $request, Closure $next )
 {
        if ( !Auth::check() ) {
            return redirect()->route( 'login' );
        }

        if ( Auth::user()->email !== 'admin@admin.com' ) {
            Auth::logout();
            return redirect()->route( 'login' )
            ->withErrors( [ 'email' => 'Unauthorized user.' ] );
        }

        return $next( $request );
    }
}