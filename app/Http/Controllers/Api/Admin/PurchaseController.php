<?php 

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PurchaseModel;
use App\Models\VendersModal;
use App\Models\Item;

class PurchaseController extends Controller
{
    private function validation(Request $request)
    {
        return $request->validate([
            'vendor_id' => 'required|numeric',
            'bill_no' => 'nullable|string|max:50',
            'purchase_date' => 'required|date',
            'subtotal' => 'nullable|numeric',
            'grand_total' => 'nullable|numeric',
            'payment_status' => 'required|string|max:50'
        ]);
    }

    public function index()
    { 
        $getpurchases = PurchaseModel::orderby('purchase_id', 'asc')->get();
        return view('admin.purchase.index', compact('getpurchases'));
        // return view('admin.purchase.index');
    }
    public function create()
    {
        $getVendors = vendersModal::orderby('name', 'asc')->get();
        $getItem = Item::orderBy('item_name','asc')->get();
        return view('admin.purchase.create', compact('getVendors', 'getItem'));
    }
    public function store(Request $request)
    {
        //  dd($request->all());
        try{
            $purchasedata = $this->validation($request);
            $purchase = PurchaseModel::create($purchasedata);
            return redirect()->route('purchase.index')->with('success',' Purchase Success.');
        }catch(\Exception $e){
           return response()->json([
                'success' => false,
                'message' => 'Failed to Create Purchase',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}