@extends('layout')

@section('content')
    <h2>Admin Panel - Manajemen Video</h2>
    
    <table border="1">
        <thead>
            <tr>
                <th width="25%">Info Video (Dari Dosen)</th>
                <th width="15%">Status Saat Ini</th>
                <th width="25%">Editor & Progress</th>
                <th width="35%">Aksi Admin</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $req)
            <tr>
                <td>
                    <b>{{ $req->mata_kuliah }}</b><br>
                    <small>Oleh: {{ $req->user->name }}</small><br>
                    
                    @if($req->link_video)
                        <a href="{{ $req->link_video }}" target="_blank" style="font-size:0.8rem; color:blue;">Link Video Ada ✔</a>
                    @else
                        <span style="color:red; font-size:0.8rem;">Link Kosong!</span>
                    @endif
                </td>

                <td style="text-align:center;">
                    <span class="status-badge status-{{ strtolower($req->status) }}">{{ $req->status }}</span>
                </td>

                <td>
                    <form action="{{ route('admin.update', $req->id) }}" method="POST">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="Editing">
                        
                        <div style="display:flex; gap:5px; margin-bottom:5px;">
                            <input type="text" name="editor" value="{{ $req->editor }}" placeholder="Nama Editor" style="font-size:0.8rem;">
                            <input type="number" name="progress" value="{{ $req->progress }}" placeholder="%" style="width:50px; font-size:0.8rem;">
                        </div>
                        <button class="btn btn-primary" style="font-size:0.7rem; width:100%;">Update Progress</button>
                    </form>
                </td>

                <td style="text-align:right;">
                    <form action="{{ route('admin.update', $req->id) }}" method="POST">
                        @csrf @method('PUT')
                        
                        @if($req->status == 'Pending')
                            <button name="status" value="Approved" class="btn btn-success">Setujui</button>
                            <button name="status" value="Rejected" class="btn btn-danger">Tolak</button>
                        
                        @elseif($req->status == 'Approved')
                            <button name="status" value="Editing" class="btn btn-primary">Mulai Proses Editing</button>
                        
                        @elseif($req->status == 'Editing')
                            <button name="status" value="Published" class="btn btn-success" style="font-weight:bold;">
                                LANGSUNG PUBLISH
                            </button>
                        
                        @elseif($req->status == 'Published')
                            <button name="status" value="Editing" class="btn btn-danger" style="font-size:0.7rem;">
                                Tarik Kembali (Unpublish)
                            </button>
                        @endif
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection