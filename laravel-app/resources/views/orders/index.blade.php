@extends('layouts.main')
@section('content')
    <h1>Orders</h1>
    @can('create-orders')
<p>
    <a href="{{ route('orders.create') }}">Create order</a>
</p>
@endcan
<form method="GET" action="{{ route('orders.index') }}" class="filters">
@foreach(['invoice_number'=>'Invoice number','customer_number'=>'Customer number','date'=>'Order date'] as $field=>$label)
<label>{{ $label }}<input type="{{ $field==='date'?'date':'text' }}" name="{{ $field }}" value="{{ request($field) }}"></label>
@endforeach
<label>Status<select name="status"><option value="">All</option>@foreach(['Ordered','In Process','In Route','Delivered'] as $status)<option {{ request('status')===$status?'selected':'' }}>{{ $status }}</option>@endforeach</select></label>
<button>Filter</button> <a href="{{ route('orders.index') }}">Clear</a></form>
<table>
    <tr>
        <th>Invoice</th>
        <th>Customer</th>
        <th>Status</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>
    @forelse($orders as $order)
        <tr>
            <td>{{ $order->invoice_number }}</td>
            <td>{{ $order->customer->name }} ({{ $order->customer->customer_number }})</td>
            <td>{{ $order->status }}</td>
            <td>{{ $order->created_at }}</td>
            <td>
            <a href="{{ route('orders.show',$order) }}">View</a> @if(Gate::allows('edit-orders') || (Gate::allows('workflow') && (auth()->user()->role->name==='Warehouse' ? in_array($order->status,['Ordered','In Process']) : in_array($order->status,['In Route','Delivered'])))) | <a href="{{ route('orders.edit',$order) }}">Edit</a> @endif @can('edit-orders') <form method="POST" action="{{ route('orders.destroy',$order) }}" style="display:inline" onsubmit="return confirm('Archive this order?')">
            @csrf
            @method('DELETE')
            <button>Archive</button>
        </form> @endcan
    </td>
</tr>
@empty<tr><td colspan="5">No matching orders.</td></tr>
@endforelse
</table>
{{ $orders->links() }}
@endsection
