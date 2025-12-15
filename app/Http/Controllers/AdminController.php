<?php

namespace App\Http\Controllers;

use App\Models\TapingRequest;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $requests = TapingRequest::with('user')->orderBy('created_at', 'asc')->get();
        return view('admin.dashboard', compact('requests'));
    }

    public function updateStatus(Request $request, $id)
    {
        $item = TapingRequest::findOrFail($id);
        
        if($request->has('status')) {
            $item->status = $request->status;
        }

        if($request->has('editor')) $item->editor = $request->editor;
        if($request->has('progress')) $item->progress = $request->progress;

        if($request->has('semester')) $item->semester = $request->semester;
        if($request->has('tahun_akademik')) $item->tahun_akademik = $request->tahun_akademik;

        if($request->filled('link_video')) {
            $item->link_video = $request->link_video;
        }
        
        if($item->status == 'Published' && empty($item->judul_video)) {
            $item->judul_video = $request->judul_video ?? $item->mata_kuliah;
        }

        if($item->status == 'Published' && $item->views == 0) {
            $item->views = 0; 
        }

        $item->save();
        return back()->with('success', 'Status berhasil diperbarui!');
    }
}