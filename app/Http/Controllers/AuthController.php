<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller {
    public function showLoginForm() {
        return view( 'auth.login' );
    }

    public function login( Request $request ) {
        $credentials = $request->only( 'email', 'password' );

        if ( Auth::attempt( $credentials ) ) {
            // Only allow admin user
            if ( Auth::user()->email === 'admin@admin.com' ) {
                return redirect()->route( 'companies.index' );
            }

            Auth::logout();
            return back()->withErrors( [ 'email' => 'Unauthorized user.' ] );
        }

        return back()->withErrors( [ 'email' => 'Invalid credentials.' ] );
    }

    public function logout( Request $request ) {
        Auth::logout();
        return redirect()->route( 'login' );
    }
}