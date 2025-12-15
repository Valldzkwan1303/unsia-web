@extends('layout')

@section('content')
    <h2>Dashboard Dosen: {{ Auth::user()->name }}</h2>

    <div class="stats-box">
        <div class="stat-item">
            <h3>{{ $stats['pending'] }}</h3> <small>Menunggu Acc</small>
        </div>
        <div class="stat-item">
            <h3>{{ $stats['approved'] }}</h3> <small>Disetujui Admin</small>
        </div>
        <div class="stat-item">
            <h3>{{ $stats['total'] }}</h3> <small>Tayang di Library</small>
        </div>
    </div>

    <hr>

    <h3>Ajukan Video Baru</h3>
    <div style="background: #f9f9f9; padding: 15px; border: 1px solid #ddd;">
        <form action="{{ route('dosen.store') }}" method="POST">
            @csrf
            
            <label>Mata Kuliah:</label>
            <input type="text" name="mata_kuliah" required placeholder="Contoh: Algoritma Pemrograman">

            <label>Link Video (YouTube / GDrive / Zoom):</label>
            <input type="text" name="link_video" required placeholder="https://..." style="border: 2px solid #00588a; background: #eef9ff;">
            
            <div style="display: flex; gap: 10px;">
                <div style="flex: 1;">
                    <label>Tanggal Rilis / Rekaman:</label>
                    <input type="date" name="tanggal" required>
                </div>
                <div style="flex: 1;">
                    <label>Sesi / Semester:</label>
                    <select name="sesi">
                        <option>Sesi 1 (Pagi)</option>
                        <option>Sesi 2 (Siang)</option>
                        <option>Semester Ganjil</option>
                        <option>Semester Genap</option>
                    </select>
                </div>
            </div>
            
            <label>Keterangan Tambahan:</label>
            <textarea name="keterangan" placeholder="Deskripsi singkat video..."></textarea>
            
            <button type="submit" class="btn btn-primary">Kirim Video untuk Di-Review</button>
        </form>
    </div>

    <br><hr>

    <h3>Riwayat & Status Video</h3>
    <table border="1">
        <thead>
            <tr>
                <th width="15%">Tanggal</th>
                <th width="30%">Mata Kuliah</th>
                <th width="35%">Link & Status Library</th>
                <th width="20%">Status Pengajuan</th>
                <th width="10%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $req)
            <tr>
                <td>{{ $req->tanggal }}<br><small>{{ $req->sesi }}</small></td>
                <td>
                    <b>{{ $req->mata_kuliah }}</b>
                    <br><small style="color:#666;">{{ $req->keterangan }}</small>
                </td>
                <td>
                    <a href="{{ $req->link_video }}" target="_blank" style="color: #00588a; text-decoration: underline;">
                        {{ \Illuminate\Support\Str::limit($req->link_video, 40) }}
                    </a>
                    
                    <div style="margin-top: 5px;">
                        @if($req->status == 'Published')
                            <span style="color: green; font-weight: bold; font-size: 0.8rem;">
                                ✔ Tayang di Library
                            </span>
                        @else
                            <span style="color: #999; font-size: 0.8rem;">
                                ⏳ Belum Tayang
                            </span>
                        @endif
                    </div>
                </td>
                <td style="text-align: center;">
                    @php
                        $badgeColor = match($req->status) {
                            'Pending' => 'orange',
                            'Approved' => 'blue',
                            'Published' => 'green',
                            'Rejected' => 'red',
                            default => 'grey'
                        };
                    @endphp
                    <span style="background: {{ $badgeColor }}; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem;">
                        {{ $req->status }}
                    </span>
                </td>
                <td style="text-align: center;">
                    @if($req->status == 'Pending')
                        <form action="{{ route('dosen.cancel', $req->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger">Batal</button>
                        </form>
                    @else
                        -
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection