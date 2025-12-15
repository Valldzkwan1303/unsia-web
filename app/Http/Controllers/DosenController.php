<?php

namespace App\Http\Controllers;

use App\Models\TapingRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DosenController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $requests = TapingRequest::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total' => $requests->where('status', 'Published')->count(),
            'pending' => $requests->where('status', 'Pending')->count(),
            'approved' => $requests->whereIn('status', ['Approved', 'Published'])->count(),
        ];

        return view('dosen.dashboard', compact('requests', 'stats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mata_kuliah' => 'required',
            'link_video' => 'required|url',
            'tanggal' => 'required|date',
            'sesi' => 'required',
        ]);

        TapingRequest::create([
            'user_id' => Auth::id(),
            'mata_kuliah' => $request->mata_kuliah,
            'link_video' => $request->link_video, 
            'tanggal' => $request->tanggal,
            'sesi' => $request->sesi,
            'keterangan' => $request->keterangan,
            'status' => 'Pending' 
        ]);

        return back()->with('success', 'Video berhasil diajukan. Menunggu persetujuan Admin.');
    }

    public function destroy($id)
    {
        $item = TapingRequest::where('user_id', Auth::id())->where('id', $id)->firstOrFail();

        if ($item->status == 'Pending') {
            $item->delete();
            return back()->with('success', 'Pengajuan dibatalkan.');
        }

        return back()->with('error', 'Tidak bisa membatalkan yang sudah diproses.');
    }
}