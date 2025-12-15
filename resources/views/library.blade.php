@extends('layout')

@section('content')
    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="color: #00588a; margin-bottom: 5px;">Video Library UNSIA</h2>
        <p style="color: #666;">Kumpulan video pembelajaran dari berbagai sumber.</p>

        <form method="GET" style="margin-top: 15px;">
            <select name="tahun" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">-- Semua Tahun --</option>
                <option value="2024/2025">2024/2025</option>
                <option value="2023/2024">2023/2024</option>
            </select>
            <button
                style="padding: 8px 15px; background: #00588a; color: white; border: none; border-radius: 4px; cursor: pointer;">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
        </form>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
        @forelse($videos as $vid)
            <div
                style="border: 1px solid #ddd; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">

                @php
                    $url = $vid->link_video;
                    $isYoutube = false;
                    $embedUrl = '';

                    if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) {
                        $isYoutube = true;
                        if (str_contains($url, 'v=')) {
                            parse_str(parse_url($url, PHP_URL_QUERY), $params);
                            $videoId = $params['v'] ?? '';
                            $embedUrl = "https://www.youtube.com/embed/" . $videoId;
                        } elseif (str_contains($url, 'youtu.be/')) {
                            $embedUrl = "https://www.youtube.com/embed/" . basename(parse_url($url, PHP_URL_PATH));
                        }
                    }
                @endphp

                <div
                    style="width: 100%; height: 180px; background: #eee; border-bottom: 1px solid #ddd; display: flex; align-items: center; justify-content: center;">
                    @if($isYoutube && $embedUrl)
                        <iframe width="100%" height="100%" src="{{ $embedUrl }}" frameborder="0" allowfullscreen></iframe>
                    @else
                        <div style="text-align: center; color: #00588a;">
                            <i class="fa-solid fa-play-circle" style="font-size: 4rem;"></i>
                            <p style="margin: 5px 0 0 0; font-size: 0.8rem; font-weight: bold; color: #666;">Video Eksternal</p>
                        </div>
                    @endif
                </div>

                <!-- INFO VIDEO -->
                <div style="padding: 20px;">
                    <h3 style="margin: 0 0 5px 0; font-size: 1.1rem; color: #00588a;">
                        {{ $vid->judul_video ?? $vid->mata_kuliah }}
                    </h3>

                    <p style="margin: 0 0 15px 0; font-size: 0.9rem; color: #555;">
                        <i class="fa-solid fa-chalkboard-user"></i> {{ $vid->user->name }}
                    </p>

                    <div
                        style="display: flex; justify-content: space-between; font-size: 0.8rem; color: #888; margin-bottom: 15px;">
                        <span><i class="fa-solid fa-calendar"></i> {{ $vid->tahun_akademik }}</span>
                        <span><i class="fa-solid fa-eye"></i> {{ $vid->views }} Views</span>
                    </div>

                    <a href="{{ $vid->link_video }}" target="_blank"
                        style="display: block; width: 100%; padding: 10px; background: #00588a; color: white; text-align: center; text-decoration: none; border-radius: 5px; font-weight: bold;">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        {{ $isYoutube ? 'Tonton di YouTube' : 'Buka Link Video' }}
                    </a>
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 50px; color: #999;">
                <i class="fa-solid fa-folder-open" style="font-size: 3rem; margin-bottom: 10px;"></i>
                <p>Belum ada video yang dipublikasikan.</p>
            </div>
        @endforelse
    </div>
@endsection