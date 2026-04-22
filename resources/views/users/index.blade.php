@extends('layouts.app')

@section('content')
    <div class="hero">
        <h1>Users & Roles</h1>
        <div class="actions">
            <a class="btn" href="{{ route('users.create') }}">Add User</a>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ ucfirst($user->role) }}</td>
                    <td>{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No users found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
