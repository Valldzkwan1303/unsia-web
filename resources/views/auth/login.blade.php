@extends('layout')
@section('content')
<div style="max-width: 400px; margin: 50px auto; border:1px solid #ddd; padding:20px; border-radius:8px;">
    <h2 style="text-align:center; color: var(--primary);">Login SIM-Taping</h2><br>
    <form action="{{ url('/login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Email</label> <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password</label> <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn-primary" style="width:100%">Masuk</button>
    </form>
</div>
@endsection