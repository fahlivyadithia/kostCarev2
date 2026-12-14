<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CleanerController extends Controller
{
    public function index()
    {
        $cleaners = User::where('role', 'cleaner')->withCount('assignments')->orderBy('name')->paginate(15);

        return view('admin.cleaners.index', compact('cleaners'));
    }
}
