<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CleanerController extends Controller
{
    public function index(Request $request)
    {
        $cleaners = User::where('role', 'cleaner')
            ->withCount('assignments')
            ->withCount([
                'assignments as completed_assignments_count' => fn ($query) => $query->where('status', 'selesai'),
            ])
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%')
                    ->orWhere('phone', 'like', '%'.$request->search.'%');
            }))
            ->when($request->filled('status'), fn ($query) => $request->status === 'busy'
                ? $query->whereHas('assignments', fn ($assignment) => $assignment->whereIn('status', ['diterima', 'sedang_dikerjakan']))
                : $query->whereDoesntHave('assignments', fn ($assignment) => $assignment->whereIn('status', ['diterima', 'sedang_dikerjakan'])))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.cleaners.index', compact('cleaners'));
    }

    public function completedJobs(User $cleaner)
    {
        abort_unless($cleaner->role === 'cleaner', 404);

        $assignments = $cleaner->assignments()
            ->with(['order.user', 'order.service'])
            ->where('status', 'selesai')
            ->latest('completed_at')
            ->paginate(12);

        return view('admin.cleaners.completed-jobs', compact('cleaner', 'assignments'));
    }

    public function create()
    {
        return view('admin.cleaners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
        ]);
        $data['role'] = 'cleaner';
        User::create($data);

        return redirect()->route('admin.cleaners.index')->with('success', 'Akun petugas berhasil ditambahkan.');
    }

    public function edit(User $cleaner)
    {
        abort_unless($cleaner->role === 'cleaner', 404);

        return view('admin.cleaners.edit', compact('cleaner'));
    }

    public function update(Request $request, User $cleaner)
    {
        abort_unless($cleaner->role === 'cleaner', 404);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($cleaner->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $cleaner->update($data);

        return redirect()->route('admin.cleaners.index')->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function destroy(User $cleaner)
    {
        abort_unless($cleaner->role === 'cleaner', 404);
        if ($cleaner->assignments()->exists()) {
            return back()->with('error', 'Petugas tidak dapat dihapus karena masih memiliki riwayat penugasan.');
        }
        $cleaner->delete();

        return back()->with('success', 'Akun petugas berhasil dihapus.');
    }
}
