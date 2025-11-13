<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function createSession(Request $request): string {
        $request->session()->put('name', 'Rifki');
        $request->session()->put('isMember', true);
        return 'OK';
    }

    public function getSesion(Request $request): string {
        $userId = $request->session()->get('name', 'guest');
        $isMember = $request->session()->get('isMember', false);

        return 'User Id : ' . $userId . ', Is Member : ' . $isMember;
    }
}
