<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\View\View;

class MessageController extends Controller
{
    /**
     * Show incoming messages from visitors and users.
     */
    public function index(): View
    {
        return view('admin.messages.index', [
            'messages' => Contact::latest()->paginate($this->perPage),
        ]);
    }
}
