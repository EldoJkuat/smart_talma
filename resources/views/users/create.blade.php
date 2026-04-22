@extends('layouts.app')

@section('content')
    <div class="hero">
        <h1>Create User</h1>
        <p class="muted">Admins can create cashiers, managers, and other admins.</p>
    </div>

    <form class="card" method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="form-grid">
            <label>
                Full Name
                <input type="text" name="name" value="{{ old('name') }}" required>
            </label>
            <label>
                Email
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
            <label>
                Role
                <select name="role" required>
                    <option value="cashier" @selected(old('role') === 'cashier')>Cashier</option>
                    <option value="manager" @selected(old('role') === 'manager')>Manager</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
            </label>
            <label>
                Password
                <input type="password" name="password" required>
            </label>
            <label>
                Confirm Password
                <input type="password" name="password_confirmation" required>
            </label>
            <label style="display: flex; gap: 10px; align-items: center; font-weight: 400;">
                <input type="checkbox" name="is_active" value="1" checked style="width: auto; margin: 0;">
                Active account
            </label>
        </div>
        <button type="submit">Save User</button>
    </form>
@endsection
