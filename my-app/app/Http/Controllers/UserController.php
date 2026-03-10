<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index() {
        $users = User::all();

        return response()->json([
            'success' => true,
            'message' => 'List Data User',
            'data'    => $users
        ], 200);
    }


}
