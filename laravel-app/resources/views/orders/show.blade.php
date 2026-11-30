@extends('layouts.main')
@section('content')
    <h1>Order {{ $order->invoice_number }}</h1>
    <p>Customer: {{ $order->customer->name }}</p>
    <p>Customer number: {{ $order->customer->customer_number }}</p>
<p>Order date: {{ $order->created_at }}</p>
<p>Delivery address: {{ $order->delivery_address ?: 'Not recorded' }}</p>
<h2>Fiscal information</h2>
@foreach(['tax_id'=>'RFC','fiscal_name'=>'Fiscal name','fiscal_address'=>'Fiscal address','fiscal_regime'=>'Fiscal regime','fiscal_zip_code'=>'Postal code'] as $field=>$label)
<p>{{ $label }}: {{ $order->customer->$field ?: 'Not recorded' }}</p>
@endforeach
<p>Status: {{ $order->status }}</p>
    <p>Process: {{ $order->process_name }}</p>
    <p>Process date: {{ $order->process_date }}</p>
    <p>Notes: {{ $order->notes }}</p>
    <h2>Products</h2>
    <ul>
        @forelse($order->details as $detail)
        <li>{{ $detail->product->name }} — {{ $detail->quantity }} × {{ $detail->unit_price }}</li>
        @empty<li>No products</li>
        @endforelse
    </ul>
    <h2>Evidence</h2>
    @forelse($order->photoEvidences as $photo)
    <p>{{ $photo->status }} — {{ $photo->created_at }}</p>
    <img src="{{ asset('storage/'.$photo->path) }}" alt="Evidence" style="max-width:350px">
    @empty<p>No photos</p>
    @endforelse
    <p>
    @if(Gate::allows('edit-orders') || (Gate::allows('workflow') && (auth()->user()->role->name==='Warehouse' ? in_array($order->status,['Ordered','In Process']) : in_array($order->status,['In Route','Delivered']))))<a href="{{ route('orders.edit',$order) }}">Edit</a>@endif
</p>
@endsection
