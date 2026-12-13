<?php
namespace App\Http\Controllers\Api\Admin;

use App\Models\SalesModel;
use App\Models\Customers;
use App\Models\Item;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    private function validation(Request $request)
    {
        return $request->validate([
            'invoice_no' => 'nullable|string|max:50',
            'series_type' => 'required|string|max:100',
            'customer_name' => 'nullable|string|max:100',
            'customer_id' => 'required|exists:customers,customer_id',
            'item_name' => 'nullable|string|max:50',
            'item_id' => 'nullable|exists:items,item_id',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,item_id',
            'items.*.hsn_sac' => 'nullable|string',
            'country' => 'nullable|string|min:2',
            'city' => 'nullable|string|min:2',
            'state' => 'nullable|string|min:2',
            'mobile' => 'nullable|digits_between:10,15',    
            'email' => 'nullable|email|max:100',     
            'gst_uin_no' => 'nullable|alphanumeric|min:2',
            'new_mrp' => 'nullable|numeric|min:1',
            'old_mrp' => 'nullable|numeric|min:1',
            'qty' => 'nullable|numeric ?? null',
            'rate' => 'nullable|numeric',
            'gst_rate' => 'nullable|numeric',
            'amount' => 'nullable|numeric',
            'invoice_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'place_of_supply' => 'nullable|string|max:100',
            'supply_type' => 'nullable|string|max:100',
            'payment_mode' => 'nullable|string|max:50',
            'payment_status' => 'nullable|string|max:50',
            'subtotal' => 'nullable|numeric',
            'discount_amount' => 'nullable|numeric',
            'taxable_amount' => 'nullable|numeric',
            'cgst_amount' => 'nullable|numeric',
            'sgst_amount' => 'nullable|numeric',
            'igst_amount' => 'nullable|numeric',
            'cess_amount' => 'nullable|numeric',          
            'round_off' => 'nullable|numeric',
            'grand_total' => 'nullable|numeric',
            'remarks' => 'nullable|string|max:500',
            'status' => 'nullable|boolean'
        ]);
    }


   public function index()
    {
        $salesdata = SalesModel::with('customer')
                // ->latest() to get the latest data
                ->orderBy('sale_id', 'asc')  // to get the data by asc order
                // ->get();
                ->paginate(10); 
        return view('admin.sales.index', compact('salesdata'));
    }
     public function create()  
        {
            $customers = Customers::orderBy('name', 'asc')->get();
            $getItem = Item::orderBy('item_name','asc')->get();
            return view('admin.sales.create', compact('customers', 'getItem'));
        }

     public function store(Request $request)
    {
        try {
            $salesData = $this->validation($request);
            $sales = SalesModel::create($salesData);
            $salesData['subtotal'] = $request->subtotal;
            $salesData['taxable_amount'] = $request->taxable_amount;
            foreach($request->items as $row){
                $item = Item::findOrFail($row['item_id']);
                SaleItem::create([
                    'sale_id'   => $sales->sale_id,
                    'item_id'   => $item->item_id,
                    'item_name' => $item->item_name,
                    'hsn_code'  => $row['hsn_code'] ?? null,
                    'qty' => $row['qty'],
                    'new_mrp' => $row['new_mrp'] ?? null,
                    'old_mrp' => $row['old_mrp'] ?? null,
                    'rate' => $row['rate'] ?? null,
                    'gst_percent' => $row['gst_percent'] ?? null,
                ]);
            }
            return redirect()->route('sales.index')->with('Success', 'Sales Create Successfully');
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create sales',
                'error' => $e->getMessage()
            ], 500);
        }        
   } 
   
}

?> 