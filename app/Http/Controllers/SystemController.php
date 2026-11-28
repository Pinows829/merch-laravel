<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SystemController extends Controller
{
    // ----- colleges -----
    public function colleges()
    {
        $colleges = College::withCount([
            'products',
            'users as students_count' => fn ($q) => $q->where('role', 'student'),
        ])->orderBy('code')->get();

        return view('admin.colleges', compact('colleges'));
    }

    // one function for both "Save" (has an id) and "Add college" (no id)
    public function saveCollege(Request $request)
    {
        $data = $request->validate([
            'id'   => 'nullable|exists:colleges,id',
            'code' => 'required|string|max:10',
            'name' => 'required|string|max:100',
        ]);

        $values = ['code' => strtoupper(trim($data['code'])), 'name' => trim($data['name'])];

        if (!empty($data['id'])) {
            College::findOrFail($data['id'])->update($values);
        } else {
            College::create($values);
        }

        return redirect()->route('admin.colleges');
    }

    // ----- users -----
    public function users(Request $request)
    {
        $role = $request->query('role', '');

        $users = User::with('college')
            ->when($role !== '', fn ($q) => $q->where('role', $role))
            ->orderBy('role')
            ->orderBy('name')
            ->limit(200)
            ->get();

        return view('admin.users', [
            'users'    => $users,
            'role'     => $role,
            'colleges' => College::orderBy('code')->get(),
        ]);
    }

    // create a college admin account (Register only makes students)
    public function createAdmin(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|unique:users',
            'college_id' => 'required|exists:colleges,id',
            'password'   => 'required|min:8',
        ]);

        User::create([
            'name'       => $data['name'],
            'email'      => $data['email'],
            'college_id' => $data['college_id'],
            'password'   => Hash::make($data['password']),
            'role'       => 'college_admin',
        ]);

        return redirect()->route('admin.users')->with('ok', 'College admin created.');
    }

    // reset someone's password
    public function resetPassword(Request $request, User $user)
    {
        $data = $request->validate(['password' => 'required|min:8']);

        $user->update(['password' => Hash::make($data['password'])]);

        return redirect()->route('admin.users')->with('ok', 'Password updated for ' . $user->name . '.');
    }
}
