@extends('layouts.main')

@section('content')
    <h1>Dashboard</h1>

    <p>Welcome, {{ auth()->user()->name }}. Role: {{ auth()->user()->role->name }}.</p>

    <div class="filters">
        @can('manage-users')
            <section style="padding:20px;background:#eef3f7;border-radius:8px;flex:1">
                <a href="{{ route('users.index') }}">Manage users</a>
            </section>
        @endcan

        <section style="padding:20px;background:#eef3f7;border-radius:8px;flex:1">
            <a href="{{ route('orders.index') }}">Manage orders</a>
        </section>

        <section style="padding:20px;background:#eef3f7;border-radius:8px;flex:1">
            <a href="{{ route('orders.archived') }}">Archived orders</a>
        </section>
    </div>
@endsection
