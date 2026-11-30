<?php
namespace App\Http\Controllers;
use App\Order;
use App\Customer;
use App\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['invoice_number'=>'nullable|string|max:255','customer_number'=>'nullable|string|max:255','date'=>'nullable|date_format:Y-m-d','status'=>'nullable|in:Ordered,In Process,In Route,Delivered']);
        $q = Order::with('customer');
        if ($request->filled('invoice_number')) $q->where('invoice_number',$request->invoice_number);
        if ($request->filled('customer_number')) $q->whereHas('customer',function($q) use ($request){ $q->where('customer_number',$request->customer_number); });
        if ($request->filled('date')) $q->whereDate('created_at',$request->date);
        if ($request->filled('status')) $q->where('status',$request->status);
        return view('orders.index',['orders'=>$q->latest()->paginate(15)->appends($request->query())]);
    }
    private function form(Order $order)
    {
        return view('orders.form',['order'=>$order,'customers'=>Customer::orderBy('name')->get(),'products'=>Product::orderBy('name')->get()]);
    }
    public function create(){ return $this->form(new Order); }
    private function saveDetails(Request $request, Order $order)
    {
        $data=$request->validate([
            'customer_id'=>'nullable|exists:customers,id', 'name'=>'required_without:customer_id|nullable|string|max:255',
            'customer_number'=>'required_without:customer_id|nullable|string|max:255|unique:customers,customer_number',
            'email'=>'nullable|email|max:255','phone'=>'nullable|string|max:30',
            'tax_id'=>'required|string|max:13','fiscal_name'=>'required|string|max:255','fiscal_address'=>'required|string',
            'fiscal_regime'=>'required|string|max:255','fiscal_zip_code'=>'required|digits:5',
            'delivery_address'=>'required|string','notes'=>'nullable|string',
            'product_id'=>'nullable|exists:products,id','quantity'=>'required_with:product_id|nullable|integer|min:1'
        ]);
        $fiscal=collect($data)->only(['tax_id','fiscal_name','fiscal_address','fiscal_regime','fiscal_zip_code'])->all();
        if (!empty($data['customer_id'])) {
            $customer=Customer::findOrFail($data['customer_id']);
            $customer->update($fiscal);
        } else {
            $customer=Customer::create($fiscal+collect($data)->only(['name','customer_number','email','phone'])->all());
        }
        $order->customer_id=$customer->id;
        $order->delivery_address=$data['delivery_address'];
        $order->notes=$data['notes'] ?? null;
        $order->save();
        if (!empty($data['product_id'])) {
            $p=Product::findOrFail($data['product_id']);
            $order->details()->updateOrCreate(['product_id'=>$p->id],['quantity'=>$data['quantity'],'unit_price'=>$p->price]);
        }
    }
    public function store(Request $request)
    {
        abort_if($request->hasFile('photo'),403);
        DB::transaction(function() use ($request){
            // Serialize invoice allocation using the single sequence row.
            $sequence=DB::table('invoice_sequences')->where('id',1)->lockForUpdate()->first();
            $number=$sequence->next_number;
            do { $invoice='INV-'.str_pad($number++,6,'0',STR_PAD_LEFT); } while(Order::withTrashed()->where('invoice_number',$invoice)->exists());
            DB::table('invoice_sequences')->where('id',1)->update(['next_number'=>$number]);
            $order=new Order(['invoice_number'=>$invoice,'created_by'=>auth()->id(),'status'=>'Ordered','process_name'=>'Ordered','process_date'=>now()]);
            $this->saveDetails($request,$order);
        });
        return redirect()->route('orders.index')->with('success','Order created.');
    }
    public function show(Order $order){ $order->load('customer','creator','details.product','photoEvidences'); return view('orders.show',compact('order')); }
    public function edit(Order $order){ abort_unless(Gate::allows('edit-orders') || (Gate::allows('workflow') && (auth()->user()->role->name==='Warehouse' ? in_array($order->status,['Ordered','In Process']) : in_array($order->status,['In Route','Delivered']))),403); return $this->form($order); }
    public function update(Request $request, Order $order)
    {
        abort_unless(Gate::allows('edit-orders') || Gate::allows('workflow'),403);
        abort_if($request->hasFile('photo') && Gate::denies('upload-evidence'),403);
        DB::transaction(function() use ($request,$order){
            $order=Order::lockForUpdate()->findOrFail($order->id);
            if (Gate::allows('edit-orders')) { $this->saveDetails($request,$order); return; }
            $role=auth()->user()->role->name;
            $data=$request->validate(['status'=>'required|in:Ordered,In Process,In Route,Delivered','photo'=>'nullable|image|mimes:jpeg,jpg,png|max:5120']);
            $target=$data['status'];
            if ($role==='Warehouse') abort_unless(in_array($order->status,['Ordered','In Process']),403);
            $allowed=$role==='Warehouse' ? ['Ordered'=>'In Process','In Process'=>'In Route'] : ['In Route'=>'Delivered'];
            abort_unless($target===$order->status || ($allowed[$order->status] ?? null)===$target,403);
            if ($role==='Route') {
                abort_unless(in_array($order->status,['In Route','Delivered']),403);
                if ($target==='Delivered' && $order->status==='In Route') {
                    if (!$order->photoEvidences()->where('status','In Route')->exists()) throw ValidationException::withMessages(['photo'=>'Upload the loaded vehicle photo before delivery.']);
                    if (!$request->hasFile('photo')) throw ValidationException::withMessages(['photo'=>'A delivery photo is required.']);
                }
                if ($request->hasFile('photo')) {
                    $path=$request->file('photo')->store('evidence','public');
                    $order->photoEvidences()->create(['user_id'=>auth()->id(),'status'=>$target,'path'=>$path]);
                }
            }
            if ($target!==$order->status) $order->update(['status'=>$target,'process_name'=>$target,'process_date'=>now()]);
        });
        return redirect()->route('orders.show',$order)->with('success','Order updated.');
    }
    public function destroy(Order $order){ $order->delete(); return redirect()->route('orders.index')->with('success','Order archived.'); }
    public function archived(){ return view('orders.archived',['orders'=>Order::onlyTrashed()->with('customer')->latest('deleted_at')->get()]); }
    public function editArchived($id){ $this->authorize('edit-orders'); return $this->form(Order::onlyTrashed()->findOrFail($id)); }
    public function updateArchived(Request $request,$id){ $this->authorize('edit-orders'); abort_if($request->hasFile('photo'),403); DB::transaction(function() use ($request,$id){ $this->saveDetails($request,Order::onlyTrashed()->lockForUpdate()->findOrFail($id)); }); return redirect()->route('orders.archived')->with('success','Archived order updated.'); }
    public function restore($id){ $this->authorize('edit-orders'); Order::onlyTrashed()->findOrFail($id)->restore(); return redirect()->route('orders.archived')->with('success','Order restored.'); }
}
