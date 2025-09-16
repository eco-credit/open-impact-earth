<?php

namespace App\Http\Controllers;

class DataManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $organization = auth()->user()->organization;
        
        $users = $organization->users()->get();

        return view('data-management.index', compact('organization', 'users'));
    }
}
