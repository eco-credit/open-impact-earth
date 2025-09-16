<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Models\User;

class ClientOwnerController extends Controller
{
    public function index()
    {
        abort_if(auth()->user()->role !== RoleEnum::ADMIN, 403);

        $clientOwners = User::where('role', RoleEnum::CLIENT_OWNER)->with('organization')->get();

        return view('admin.client-owners.index', compact('clientOwners'));
    }
}
