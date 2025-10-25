<?php

namespace App\Http\Controllers;

use App\Models\Rt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        $listuser = User::select(['id', 'name',  'email', 'role'])->get();
        return response()->json($listuser);
    }
    public function edit($id)
    {
        $data = User::find($id);
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|string|email|unique:users',
            'role' => 'required',
            'password' =>  'required|min:6|string|same:confirmed_password'
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()->all()]);
        }
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        if ($user->role === 'rt') {
            $rt = Rt::create([
                'nama_rt' => $user->name
            ]);
            $user->rt_id = $rt->id;
            $user->save();
        }

        return response()->json([
            'data' => $user,
            'message' => 'Data Berhasil disimpan'
        ]);
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|string|email',
            'role' => 'required',
            'password' => 'nullable|min:6|string|same:confirmed_password'
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()->all()]);
        }

        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'errors' => 'User tidak ditemukan',
            ], 404);
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $rt = Rt::find($user->rt_id);

        if ($user->role == 'rt') {
            // Pastikan RT ada atau buat baru
            $rt = Rt::updateOrCreate(
                ['id' => $user->rt_id],
                ['nama_rt' => $user->name]
            );

            $user->rt_id = $rt->id;
            $user->save();
        } elseif ($user->role == 'warga') {
            // Hapus RT jika sebelumnya dia adalah RT
            if ($user->rt_id) {
                Rt::where('id', $user->rt_id)->delete();
                $user->rt_id = null;
                $user->save();
            } else {
                $user->rt_id = null;
                $user->save();
            }
        }

        return response()->json([

            'data' => $user,
            'message' => 'Data berhasil diubah !'
        ]);
    }

    public function delete($id)
    {
        $user = User::find($id);
        if ($user->role == 'rt') {
            Rt::where('id', $user->rt_id)->delete();
            $user->delete();
        } else {
            $user->delete();
        }
        return response()->json(['message' => 'Akun User Berhasil di delete']);
    }
}
