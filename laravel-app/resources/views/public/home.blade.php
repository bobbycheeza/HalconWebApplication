@extends('layouts.main')
@section('content')
    <h1>Halcon Order Tracking</h1>
    <form method="GET" action="{{ route('home') }}">
        <p>Enter both numbers from your invoice to check your delivery.</p>
        <label>Customer number <input name="customer_number" value="{{ request('customer_number') }}" required></label>
        <label>Invoice number <input name="invoice_number" value="{{ request('invoice_number') }}" required>
        </label>
        <button>Search</button>
    </form>
    @if(request()->filled('invoice_number'))
        @if($order)
            <h2>Invoice {{ $order->invoice_number }}</h2>
            <p>Status: {{ $order->status }}</p>
            @if($order->status==='Delivered')
                @php $photo=$order->photoEvidences->where('status','Delivered')->last();
                @endphp
                @if($photo)
                    <img src="{{ asset('storage/'.$photo->path) }}" alt="Delivery evidence" style="max-width:450px">
                @else<p>Delivery photograph not yet available.</p>
                @endif
            @else<p>Process: {{ $order->process_name ?: $order->status }}</p>
                <p>Date: {{ $order->process_date ? $order->process_date->format('Y-m-d H:i') : 'Not specified' }}</p>
            @endif
        @else<p>No order matches both numbers.</p>
        @endif
    @endif
@endsection
