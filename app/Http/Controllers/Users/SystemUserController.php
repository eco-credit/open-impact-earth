<?php

namespace App\Http\Controllers\Users;

use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Models\User;

class SystemUserController extends Controller
{
	public function index()
    {
        $systemUsers = auth()->user()
            ->organization
            ->systemUsers;

        return view('users.system-users.index', compact('systemUsers'));
    }
}