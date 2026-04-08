<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * List all registered buyer accounts.
     */
    public function index(): View
    {
        return view('admin.users', [
            'users' => User::where('role', 'user')->latest()->paginate($this->perPage),
        ]);
    }
}
