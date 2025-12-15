<?php

namespace App\Http\Controllers;

use App\Models\TapingRequest;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $query = TapingRequest::with('user')->where('status', 'Published');

        if ($request->filled('tahun')) {
            $query->where('tahun_akademik', $request->tahun);
        }

        $videos = $query->orderBy('created_at', 'desc')->get();
        
        return view('library', compact('videos'));
    }
}