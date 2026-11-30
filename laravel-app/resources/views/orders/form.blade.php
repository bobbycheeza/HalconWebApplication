@extends('layouts.main')
@section('content')
<h1>{{ $order->exists ? 'Edit order '.$order->invoice_number : 'Create order' }}</h1>
<form method="POST" enctype="multipart/form-data" action="{{ $order->trashed() ? route('orders.archived.update',$order->id) : ($order->exists ? route('orders.update',$order) : route('orders.store')) }}">
@csrf
@if($order->exists) @method('PUT') @endif
@can('edit-orders')
<p>Invoice number: {{ $order->invoice_number ?: 'Assigned automatically' }} | Status: {{ $order->status ?: 'Ordered' }}</p>
<label>Customer<select name="customer_id" id="customer"><option value="">New customer</option>
@foreach($customers as $customer)
<option value="{{ $customer->id }}" {{ old('customer_id',$order->customer_id)==$customer->id?'selected':'' }}>{{ $customer->name }} ({{ $customer->customer_number }})</option>
@endforeach
</select></label>
<div id="new-customer">
@foreach(['name'=>'Name / company','customer_number'=>'Unique customer number','email'=>'Email','phone'=>'Phone'] as $field=>$label)
<label>{{ $label }}<input name="{{ $field }}" value="{{ old($field) }}"></label>
@endforeach
</div>
<h2>Fiscal information</h2>
@foreach(['tax_id'=>'RFC','fiscal_name'=>'Fiscal name','fiscal_address'=>'Fiscal address','fiscal_regime'=>'Fiscal regime','fiscal_zip_code'=>'Fiscal postal code'] as $field=>$label)
<label>{{ $label }}<input required name="{{ $field }}" id="{{ $field }}" value="{{ old($field,optional($order->customer)->$field) }}"></label>
@endforeach
<label>Delivery address<textarea required name="delivery_address">{{ old('delivery_address',$order->delivery_address) }}</textarea></label>
<label>Notes<textarea name="notes">{{ old('notes',$order->notes) }}</textarea></label>
<h2>Add or update product (optional)</h2>
<label>Product<select name="product_id"><option value="">None</option>@foreach($products as $product)<option value="{{ $product->id }}" {{ old('product_id')==$product->id?'selected':'' }}>{{ $product->name }}</option>@endforeach</select></label>
<label>Quantity<input type="number" name="quantity" min="1" value="{{ old('quantity',1) }}"></label>
<script>
const customers = @json($customers->keyBy('id'));
const select = document.getElementById('customer');
function syncCustomer(fill) {
 const existing = !!select.value;
 document.getElementById('new-customer').hidden = existing;
 document.querySelectorAll('#new-customer input').forEach(el => el.disabled = existing);
 if(fill) ['tax_id','fiscal_name','fiscal_address','fiscal_regime','fiscal_zip_code'].forEach(key => document.getElementById(key).value = existing ? (customers[select.value][key] || '') : '');
}
select.addEventListener('change',()=>syncCustomer(true)); syncCustomer(false);
</script>
@else
<p>Current status: {{ $order->status }}</p>
@php
$role=auth()->user()->role->name;
$next=$role==='Warehouse' ? ['Ordered'=>'In Process','In Process'=>'In Route'] : ['In Route'=>'Delivered'];
@endphp
<label>Status<select name="status"><option>{{ $order->status }}</option>@if(isset($next[$order->status]))<option>{{ $next[$order->status] }}</option>@endif</select></label>
@can('upload-evidence')
<p>Keep In Route selected to upload the loaded vehicle photo. Select Delivered and attach the delivery photo to finish.</p>
<label>Photo evidence<input type="file" name="photo" accept="image/jpeg,image/png" capture="environment"></label>
@endcan
@endcan
<button>Save</button> <a href="{{ $order->trashed()?route('orders.archived'):route('orders.index') }}">Cancel</a>
</form>
@endsection
