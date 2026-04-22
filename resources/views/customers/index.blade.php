@extends('layouts.app')

@section('content')
    <div class="hero">
        <h1>Customers</h1>
        <div class="actions">
            <a class="btn" href="{{ route('customers.create') }}">Add Customer</a>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Credit Limit</th>
                <th>Opening Balance</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($customers as $customer)
                <tr>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->phone ?? '-' }}</td>
                    <td>KES {{ number_format($customer->credit_limit, 2) }}</td>
                    <td>KES {{ number_format($customer->opening_balance, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No customers yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
