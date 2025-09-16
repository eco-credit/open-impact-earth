<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ClientOwnerController extends Controller
{
    public function edit()
    {
        $user = auth()->user();

        return view('users.client_owners.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        dd($request->all());
        $user->update($request->all());

        return redirect()->route('account.edit', $user)
            ->with('success', 'Account updated successfully.');
    }
}
