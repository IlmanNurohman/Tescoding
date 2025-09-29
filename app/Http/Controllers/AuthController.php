<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Account;

class AuthController extends Controller
{
     public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $account = Account::where('username', $request->username)->first();

        if ($account && Hash::check($request->password, $account->password)) {
            session([
                'username' => $account->username,
                'role' => $account->role,
                'name' => $account->name
            ]);
            return redirect('/');
        }

        return back()->with('error', 'Username/Password salah');
    }

   public function logout()
{
    session()->flush();
    return redirect('/'); // arahkan ke beranda/home
}

}