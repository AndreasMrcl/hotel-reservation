<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class UserController extends Controller
{
    public function index()
    {
        if (! Auth::check()) {
            return redirect('/');
        }

        $cacheKey = 'users_all';

        $users = Cache::remember($cacheKey, 180, function () {
            return User::orderBy('name')->get();
        });

        return view('user', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|string',
            'phone' => 'nullable|string',
        ]);

        $data['password'] = bcrypt($data['password']);
        $data['is_active'] = true;

        $user = User::create($data);

        $this->logActivity(
            'Create User',
            "Menambahkan staf baru: {$user->name} (Role: {$user->role})"
        );

        $this->clearCache();

        return redirect()->route('user')->with('success', 'Staf berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
            'role' => 'required|string',
            'phone' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $user = User::findOrFail($id);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }

        $data['is_active'] = $request->has('is_active');

        $oldName = $user->name;

        $user->update($data);

        $this->logActivity(
            'Update User',
            "Mengubah data staf '{$oldName}'"
        );

        $this->clearCache();

        return redirect()->route('user')->with('success', 'Data staf berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->withErrors(['msg' => 'Tidak dapat menghapus akun sendiri.']);
        }

        $name = $user->name;

        $user->delete();

        $this->logActivity(
            'Delete User',
            "Menghapus staf: {$name}"
        );

        $this->clearCache();

        return redirect()->route('user')->with('success', 'Staf berhasil dihapus!');
    }

    private function clearCache()
    {
        Cache::forget('users_all');
    }

    private function logActivity($type, $description)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity_type' => $type,
            'description' => $description,
            'created_at' => now(),
        ]);
    }
}
