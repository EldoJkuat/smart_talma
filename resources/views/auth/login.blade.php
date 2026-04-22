@extends('layouts.app')

@section('content')
    <div class="hero">
        <p class="muted">Talma Switch Traders</p>
        <h1>Sign in</h1>
        <p class="muted">Access sales, stock, customer balances, and branch operations.</p>
    </div>

    <form class="card" method="POST" action="{{ route('login.store') }}" style="max-width: 520px; margin: 0 auto;">
        @csrf
        <label>
            Email
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </label>
        <label>
            Password
            <input type="password" name="password" required>
        </label>
        <label style="display: flex; gap: 10px; align-items: center; font-weight: 400;">
            <input type="checkbox" name="remember" value="1" style="width: auto; margin: 0;">
            Remember me
        </label>
        <button type="submit">Login</button>
        <p class="muted" style="margin-top: 16px;">Default admin: <strong>admin@talma.test</strong> / <strong>password123</strong></p>
    </form>
@endsection
