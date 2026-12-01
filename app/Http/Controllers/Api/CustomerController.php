<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customers;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customers::query();
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('mobile', 'like', '%' . $request->search . '%')
                ->orWhere('company_name', 'like', '%' . $request->search . '%');
        }
        $customers = $query->paginate(10);
        return view('admin.customers.index', compact('customers'));
    }

      public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string',
            'mobile' => 'nullable', 'digits:10',
            'company_name' => 'nullable',
            'email'=>'nullable|email|unique:vendors,email',
            'gstin' => 'nullable|string|digits:15',
            'pan' => 'nullable|string|digits:10',
            'address_line1' => 'required',
            'address_line2' => 'nullable',
            'city' => 'nullable',
            'state' => 'nullable',
            'pincode' => 'nullable',
            'notes' => 'nullable',
        ]);
        try {
            $customers = Customers::create($validated);
            return redirect()->route('customers.index')->with('success', 'Customers Created Successfully.');            
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    public function create(Request $request)
    {
        return view('admin.customers.create');
    }
    public function store2(Request $request)
    {
        $validated = $request->validate([
             'name'=>'required',
            'mobile'=>'required',
        ]);
        $non_register = Customers::create($validated);
        return redirect()->back()->with('success', 'Customer created successfully.');
    }
    public function customerDetails($id)
    {
        $customer = Customers::where('customer_id',$id)->first();
        return response()->json($customer);
    }
}

?>