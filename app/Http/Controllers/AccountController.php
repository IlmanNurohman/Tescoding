<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    // Semua akun (hanya admin)
    public function index()
    {
        $accounts = Account::all();
        return view('accounts.index', compact('accounts'));
    }

    // Form tambah akun
    public function create()
    {
        return view('accounts.create');
    }

    // Simpan akun
    public function store(Request $request)
    {
        Account::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'name'     => $request->name,
            'role'     => $request->role,
        ]);

        return redirect()->route('accounts.index')->with('success','Akun berhasil dibuat');
    }

    // Detail akun
    public function show($username)
    {
        $account = Account::findOrFail($username);
        return view('accounts.show', compact('account'));
    }

    // Form edit
    public function edit($username)
    {
        $account = Account::findOrFail($username);
        return view('accounts.edit', compact('account'));
    }

    // Update akun
    public function update(Request $request, $username)
    {
        $account = Account::findOrFail($username);

        $account->update([
            'name' => $request->name,
            'role' => $request->role,
            'password' => $request->password ? Hash::make($request->password) : $account->password
        ]);

        return redirect()->route('accounts.index')->with('success','Akun berhasil diupdate');
    }

    // Hapus akun
    public function destroy($username)
    {
        $account = Account::findOrFail($username);
        $account->delete();

        return redirect()->route('accounts.index')->with('success','Akun berhasil dihapus');
    }
}