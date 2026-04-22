@extends('layouts.app')

@section('content')
    <div class="hero">
        <h1>Add Customer</h1>
    </div>

    <form class="card" method="POST" action="{{ route('customers.store') }}">
        @csrf
        <div class="form-grid">
            <label>
                Name
                <input type="text" name="name" value="{{ old('name') }}" required>
            </label>
            <label>
                Phone
                <input type="text" name="phone" value="{{ old('phone') }}">
            </label>
            <label>
                Email
                <input type="email" name="email" value="{{ old('email') }}">
            </label>
            <label>
                Credit Limit
                <input type="number" step="0.01" name="credit_limit" value="{{ old('credit_limit', 0) }}" required>
            </label>
        </div>
        <label>
            Address
            <textarea name="address">{{ old('address') }}</textarea>
        </label>
        <label>
            Opening Balance
            <input type="number" step="0.01" name="opening_balance" value="{{ old('opening_balance', 0) }}">
        </label>
        <button type="submit">Save Customer</button>
    </form>
@endsection
