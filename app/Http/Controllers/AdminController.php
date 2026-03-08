<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AdminController extends Controller
{
    public function index(Request $request)
{
    // Mengambil keyword dari input 'search'
    $search = $request->input('search');

    // Query dasar
    $query = User::query();

    // Jika ada input search, filter berdasarkan nama atau email
    if ($search) {
        $query->where(function($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%");
        });
    }

    // Mengambil data (bisa ditambah paginate agar lebih rapi)
    $users = $query->latest()->get();

    return view('admin.index', compact('users'));
}

public function create()
{
    return view('admin.create');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'role' => 'required'
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role
    ]);

    return redirect()->route('admin.index')
                     ->with('success', 'User berhasil ditambahkan');
}

public function destroy($id)
{
    $user = User::findOrFail($id);

    if (Auth::user()->id == $user->id) {
        return redirect()->route('admin.index')
                         ->with('error', 'Tidak bisa menghapus akun sendiri.');
    }

    if ($user->role == 'admin') {
        $jumlahAdmin = User::where('role', 'admin')->count();

        if ($jumlahAdmin <= 1) {
            return redirect()->route('admin.index')
                             ->with('error', 'Tidak bisa menghapus admin terakhir.');
        }
    }

    $user->delete();

    return redirect()->route('admin.index')
                     ->with('success', 'User berhasil dihapus.');
}

public function edit($id)
{
    $user = \App\Models\User::findOrFail($id);
    return view('admin.edit', compact('user'));
}

public function update(Request $request, $id)
{
    $user = \App\Models\User::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'role' => 'required|in:admin,penilai',
    ]);

    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'role' => $request->role,
    ]);

    // Kalau password diisi → update
    if ($request->password) {
        $user->update([
            'password' => bcrypt($request->password)
        ]);
    }

    return redirect()->route('admin.index')
                     ->with('success', 'User berhasil diupdate');
}
}
