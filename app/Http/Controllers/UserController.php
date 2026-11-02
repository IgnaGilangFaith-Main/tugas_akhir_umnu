<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserStoreRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    // Menampilkan daftar user
    public function index(Request $request)
    {
        $cari = $request->cari;

        $kolomCari = ['name', 'email'];
        $user = Auth::user();
        if ($user->can('admin-user')) {
            if (! empty($cari)) {
                $data = User::where(function ($query) use ($kolomCari, $cari) {
                    foreach ($kolomCari as $kolom) {
                        $query->orWhere($kolom, 'LIKE', '%'.$cari.'%');
                    }
                })->latest()->paginate(10);
            } else {
                $data = User::latest()->paginate(10);
            }
        } else {
            $data = User::where('id', $user->id)->latest()->paginate(1);
        }

        // $data = User::orderBy('id', 'desc')->paginate(10);

        return view('users.index', [
            'data' => $data,
        ]);
    }

    // Menampilkan form tambah user
    public function create()
    {
        Gate::authorize('create', User::class);
        $permission = Permission::get();

        return view('users.create', ['permission' => $permission]);
    }

    // Menyimpan user baru
    public function store(UserStoreRequest $request)
    {
        Gate::authorize('create', User::class);
        $request->validated();

        $email_verified_at = $request->email_verified_at ? Carbon::now() : null;

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'email_verified_at' => $email_verified_at,
        ];

        $newUser = User::create($data);
        $newUser->syncPermissions($request->permission ?? []);
        $this->audit('user-dibuat', [
            'target_id' => $newUser->id,
            'target_email' => $newUser->email,
            'permission' => $request->permission ?? [],
        ]);
        sweetalert()->success('User berhasil ditambahkan!');

        return redirect('/user');
    }

    // Menampilkan form edit user
    public function edit($id)
    {
        $user = User::findOrFail($id);
        Gate::authorize('edit', $user);
        $permissions = Permission::get();
        $userPermissions = $user->getPermissionNames()->toArray();
        $data = $user;

        return view('users.edit', [
            'data' => $data,
            'permissions' => $permissions,
            'userPermissions' => $userPermissions,
        ]);
    }

    // Mengupdate data user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        Gate::authorize('edit', $user);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
            'new_password' => ['nullable', Password::defaults(), 'same:new_password_confirmation', 'required_with:new_password_confirmation'],
            'new_password_confirmation' => 'required_with:new_password',
            'permission' => 'array',
            'permission.*' => 'exists:permissions,name',
        ], [
            'name.required' => 'Nama wajib diisi!',
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Email harus berformat email!',
            'email.unique' => 'Email sudah terdaftar, silahkan gunakan email lain!',
            'new_password.required_with' => 'Password harus diisi!',
            'new_password.same' => 'Password harus sama dengan Konfirmasi Password!',
            'new_password_confirmation.required_with' => 'Konfirmasi Password harus diisi!',
            'permission.*.exists' => 'Permission tidak dikenal!',
        ]);

        $email_verified = $user->email_verified_at ? $user->email_verified_at : Carbon::now();

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'email_verified_at' => $email_verified,
            'password' => $request->new_password ? Hash::make($request->new_password) : $user->password,
        ];

        $user->update($data);

        // Hanya admin yang boleh mengubah permission, dan admin tidak boleh mengubah permission dirinya sendiri (anti self-lockout).
        if ($request->user()->can('admin-user') && $request->user()->id !== $user->id) {
            $user->syncPermissions($request->permission ?? []);
            $this->audit('user-permission-diubah', [
                'target_id' => $user->id,
                'permission' => $request->permission ?? [],
            ]);
        }
        sweetalert()->success('Data User berhasil diupdate!');

        return redirect('/user');
    }

    // Menampilkan konfirmasi hapus user
    public function delete($id)
    {
        $data = User::findOrFail($id);
        Gate::authorize('delete', $data);

        return view('users.delete', ['data' => $data]);
    }

    // Menghapus user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        Gate::authorize('delete', $user);
        $user->delete();
        $this->audit('user-dihapus', ['target_id' => $user->id, 'target_email' => $user->email]);
        sweetalert()->success('Data User berhasil dihapus!');

        return redirect('/user');
    }

    // Memblokir/unblok user
    public function toggleBlock($id)
    {
        $user = User::findOrFail($id);
        Gate::authorize('delete', $user);

        if ($user->blocked_at == null) {
            $data = [
                'blocked_at' => now(),
            ];

            $message = 'User '.$user->name.' telah di-blokir!';
        } else {
            $data = [
                'blocked_at' => null,
            ];

            $message = 'User '.$user->name.' telah di-unblok!';
        }

        $user->update($data);
        $this->audit($user->blocked_at ? 'user-diblokir' : 'user-diunblokir', [
            'target_id' => $user->id,
            'target_email' => $user->email,
        ]);
        sweetalert()->success($message);

        return redirect()->back();
    }
}
