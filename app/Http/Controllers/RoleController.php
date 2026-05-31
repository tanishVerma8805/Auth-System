<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    // This will show roles page
    public function index(){

    }

    // This will show create roles page
    public function create(){
        $permissions = Permission::orderBy('name','ASC')->get();

        return view('roles.create',[
            'permissions' => $permissions
        ]);
    }

    // This will insert a new role in DB
    public function store(){

    }
}
