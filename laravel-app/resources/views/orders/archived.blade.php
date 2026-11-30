@extends('layouts.main')
@section('content')
    <h1>Archived orders</h1>
    <table>
        <tr>
            <th>Invoice</th>
            <th>Customer</th>
            <th>Archived on</th>
            <th>Action</th>
        </tr>
        @foreach($orders as $order)
            <tr>
                <td>{{ $order->invoice_number }}</td>
                <td>{{ $order->customer->name }}</td>
                <td>{{ $order->deleted_at }}</td>
                <td>
                @can('edit-orders')
<a href="{{ route('orders.archived.edit',$order->id) }}">Edit</a>
<form method="POST" action="{{ route('orders.restore',$order->id) }}">
                    @csrf
                    <button>Restore</button>
                </form>
@else View only @endcan
            </td>
        </tr>
    @endforeach
</table>
@endsection
