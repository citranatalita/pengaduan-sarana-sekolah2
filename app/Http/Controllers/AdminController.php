<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Aspirasi;
use App\Models\User;
use App\Models\Response;

class AdminController extends Controller
{
    // DASHBOARD ADMIN
    public function index(Request $request)
    {
        $keyword = $request->cari;

        $aspirasi = Aspirasi::with(['user','responses.user'])
            ->when($keyword, function ($q) use ($keyword) {
                $q->whereHas('user', function ($u) use ($keyword) {
                    $u->where('name','like',"%$keyword%")
                      ->orWhere('nis','like',"%$keyword%");
                });
            })
            ->where('status','!=','selesai')
            ->get();

        return view('admin.index', compact('aspirasi','keyword'));
    }

    // HISTORI
    public function histori()
    {
        $aspirasi = Aspirasi::with(['user','responses.user'])
            ->where('status','selesai')
            ->get();

        return view('admin.histori', compact('aspirasi'));
    }

    // UPDATE STATUS
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required'
        ]);

        $aspirasi = Aspirasi::findOrFail($id);
        $aspirasi->status = $request->status;
        $aspirasi->save();

        return redirect('/admin')->with('success','Status berhasil diperbarui');
    }

    // KOMENTAR ADMIN
    public function komentarAdmin(Request $request, $id)
    {
        $request->validate([
            'pesan' => 'required'
        ]);

        Response::create([
            'aspirasi_id' => $id,
            'user_id' => auth()->id(),
            'pesan' => $request->pesan
        ]);

        return back();
    }

    // MANAJEMEN AKUN
    public function users()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create-user');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
            'role' => 'required',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'nis' => $request->nis,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect('/admin/users')->with('success','Pengguna berhasil ditambahkan');
    }

    // FORM EDIT USER
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit-user', compact('user'));
    }

    // UPDATE USER
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users,username,'.$user->id,
            'role' => 'required',
        ]);

        $user->name = $request->name;
        $user->username = $request->username;
        $user->nis = $request->nis;
        $user->role = $request->role;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect('/admin/users')->with('success','Akun berhasil diperbarui');
    }

    // DELETE USER
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        // admin tidak boleh hapus dirinya sendiri
        if ($user->id == auth()->id()) {
            return back();
        }

        $user->delete();
        return redirect('/admin/users')->with('success','Akun berhasil dihapus');
    }
}
