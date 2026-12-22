<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CleanerController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['sometimes', 'string', 'max:255'],
        ]);

        $cleaners = User::query()
            ->where('role', 'cleaner')
            ->withCount('assignments')
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $search = $request->input('search');
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%');
            }))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return response()->json($cleaners);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8'],
        ]);
        $data['role'] = 'cleaner';

        $cleaner = User::create($data);

        return response()->json(['data' => $cleaner], 201);
    }

    public function show(User $cleaner): JsonResponse
    {
        $this->ensureCleaner($cleaner);
        $cleaner->loadCount('assignments');

        return response()->json(['data' => $cleaner]);
    }

    public function update(Request $request, User $cleaner): JsonResponse
    {
        $this->ensureCleaner($cleaner);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($cleaner->id)],
            'phone' => ['sometimes', 'nullable', 'string', 'max:30'],
            'password' => ['sometimes', 'nullable', 'string', 'min:8'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $cleaner->update($data);

        return response()->json(['data' => $cleaner->fresh()]);
    }

    public function destroy(User $cleaner): JsonResponse
    {
        $this->ensureCleaner($cleaner);

        if ($cleaner->assignments()->exists()) {
            return response()->json([
                'message' => 'Cleaner tidak dapat dihapus karena masih memiliki riwayat penugasan.',
            ], 409);
        }

        $cleaner->delete();

        return response()->json(['message' => 'Cleaner berhasil dihapus.']);
    }

    private function ensureCleaner(User $user): void
    {
        abort_unless($user->role === 'cleaner', 404, 'Cleaner tidak ditemukan.');
    }
}
