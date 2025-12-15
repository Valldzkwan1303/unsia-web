<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>SIM-Taping UNSIA</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 0;
            background: #f4f4f4;
        }

        .navbar {
            background: #00588a;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-right: 15px;
            font-weight: bold;
        }

        .btn-logout {
            background: #d9534f;
            color: white;
            border: none;
            padding: 8px 15px;
            cursor: pointer;
            font-weight: bold;
            border-radius: 4px;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #eee;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div style="font-size: 1.2rem;">SIM-TAPING</div>

        <div style="display: flex; align-items: center;">
            <a href="{{ url('/') }}">Library Video</a>

            @auth
                @if(Auth::user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                @else
                    <a href="{{ route('dosen.dashboard') }}">Dashboard Dosen</a>
                @endif

                <form action="{{ route('logout') }}" method="POST" style="margin-left: 10px;">
                    @csrf
                    <button type="submit" class="btn-logout">LOGOUT</button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    style="background: white; color: #00588a; padding: 5px 10px; border-radius: 4px;">Login</a>
            @endauth
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div
                style="background: #dff0d8; color: #3c763d; padding: 10px; margin-bottom: 20px; border: 1px solid #d6e9c6;">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

</body>

</html>