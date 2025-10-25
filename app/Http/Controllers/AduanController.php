<?php

namespace App\Http\Controllers;

use App\Models\Aduan;
use App\Events\AduanCreated;
use App\Models\Rt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AduanController extends Controller
{
    public function index()
    {
        $aduans = Aduan::with(['user', 'rt'])
            ->orderByRaw('COALESCE(updated_at, created_at) DESC')
            ->get();

        return response()->json($aduans);
    }

    public function getRTs()
    {
        return response()->json(Rt::all());
    }

    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'pesan' => 'required|string',
            'rt_id' => 'required|exists:rts,id',
        ]);
        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()->all()]);
        }

        $aduan = Aduan::create([
            'user_id' => Auth::user()->id,
            'rt_id' => $request->rt_id,
            'judul' => $request->judul,
            'pesan' => $request->pesan,
            'status' => 'baru',
        ]);

        // Broadcast event realtime
        // broadcast(new AduanCreated($aduan))->toOthers();
        event(new AduanCreated($aduan));

        return response()->json(['message' => 'Aduan berhasil dikirim', 'data' => $aduan]);
    }
}
