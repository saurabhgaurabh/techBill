@extends('admin.layouts.app')
@section('title','Create Vendor')
@section('content')
<div class="page-body" x-data="salesForm()">    
    <div class="container-xl bg-white p-2 ">
        <div class="invoice-wrapper rounded-3 p-2">        
           <form action="{{ route('sales.store') }}" method="POST">
                @csrf
                <div class="card p-2 mb-2" style="background: var(--cardbg)">
                    <div class="d-flex justify-content-between align-items-center mt-2 pb-1">                
                        <div class="d-flex align-items-center">
                            <a href="{{ route('sales.index') }}"
                            class="btn btn-icon btn-ghost-secondary me-2"
                            aria-label="Back to Vendors"
                            title="Back to Vendors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-left">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M15 6l-6 6l6 6" />
                                </svg>
                            </a>                
                            <h2 class="fw-bold mb-1">
                                Create New Sales Invoice
                            </h2>
                        </div>
                        <div>
                            <button class="btn text-white rounded-3" style="background:#eb5a25;" type="submit">Save Invoice</button>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm border-0 rounded-5 mb-4" >
                    <div class="card-header border-0 py-3" style="background: var(--cardbg)">
                        <h4 class="mb-0 fw-bold text-dark">
                            <i class="bi bi-person-circle text-warning me-2"></i>
                            Customer Details
                        </h4>
                    </div>
                    <div class="card-body" style="background: var(--cardbg)">
                        <div class="row g-5">
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">
                                    Customer Name <span class="text-danger">*</span>
                                </label>
                                <select class="form-select rounded-3 @error('customer_id') is-invalid @enderror" name="customer_id" x-model="customerId" @change="loadCustomer()" required>
                                    <option value="">Select Customer</option>
                                    @foreach($customers ?? [] as $customer)
                                        <option value="{{ $customer->customer_id }}"
                                            {{old('customer_id') == $customer->customer_id ? 'selected' : ''}} >
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('customer_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="mt-4" x-show="customer" x-cloak>
                                <div class="row g-4">
                                    <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                        <small class="text-muted">Company Name</small>
                                        <h4 x-text="customer?.company_name"></h4>
                                        <input type="hidden" name="company_name" :value="customer?.company_name">
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                        <small class="text-muted">GSTIN</small>
                                        <h4 x-text="customer?.gstin"></h4>
                                        <input type="hidden" name="gst_uin_no" :value="customer?.gst_uin_no">
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                        <small class="text-muted">Address</small>
                                        <h4 x-text="customer?.address_line1"></h4>
                                        <input type="hidden" name="address_line1" :value="customer?.address_line1">
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                        <small class="text-muted">Email</small>
                                        <h4 x-text="customer?.email"></h4>
                                        <input type="hidden" name="email" :value="customer?.email">
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                        <small class="text-muted"> Mobile</small>
                                        <h4 x-text="customer?.mobile"></h4>
                                        <input type="hidden" name="mobile" :value="customer?.mobile">
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                        <small class="text-muted"> City</small>
                                        <h4 x-text="customer?.city"></h4>
                                        <input type="hidden" name="city" :value="customer?.city">
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                        <small class="text-muted">State</small>
                                        <h4 x-text="customer?.state"></h4>
                                        <input type="hidden" name="state" :value="customer?.state">
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                        <small class="text-muted">Country</small>
                                        <h4 x-text="customer?.country"></h4>
                                        <input type="hidden" name="country" :value="customer?.country">
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                        <small class="text-muted"> Opening Balance</small>
                                        <h4>₹ <span x-text="customer?.opening_balance ?? 0"></span></h4>
                                        <input type="hidden" name="opening_balance" :value="customer?.opening_balance ?? 0">
                                    </div>
                                    <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                        <small class="text-muted">Credit Limit</small>
                                        <h4>₹ <span x-text="customer?.credit_limit ?? 0"></span></h4>
                                        <input type="hidden" name="credit_limit" :value="customer?.credit_limit ?? 0">
                                    </div>
                                </div>
                            </div>
                          
                </div>
                <div class="card shadow-sm border-0 rounded-4 mb-4 mt-5" style="background: var(--cardbg)">
                    <div class="card-header border-0 py-3">
                        <h4 class="mb-0 fw-bold text-dark">
                            <i class="bi bi-receipt text-warning me-2"></i>
                            Invoice Details
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row g-5">
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">
                                    Series Name <span class="text-danger">*</span>
                                </label>
                                <select class="form-select rounded-3" name="series_type" >
                                    <option>Select Series</option>
                                    <option>Manufacturing</option>
                                    <option>GOODS</option>
                                    <option>SERVICES</option>
                                </select>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">
                                    Invoice No
                                </label>
                                <input type="text" name="invoice_no" class="form-control rounded-3" placeholder="INV-000001">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Invoice Date</label>
                                <input type="date" name="invoice_date" class="form-control rounded-3">
                            </div>
                            <div class="col-sm-3 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Due Date</label>
                                <input type="date" name="due_date" class="form-control rounded-3">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold"> Payment Status</label>
                                <select class="form-select rounded-3" name="payment_status">
                                    <option>Pending</option>
                                    <option>Paid</option>
                                    <option>Partial</option>
                                </select>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">
                                    Payment Mode
                                </label>
                                <select class="form-select rounded-3" name="payment_mode">
                                    <option>Cash</option>
                                    <option>UPI</option>
                                    <option>Card</option>
                                    <option>Bank</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm border-0 rounded-4 mb-4" style="background: var(--cardbg)">
                    <div class="card-header border-0 py-3 d-flex justify-content-between align-items-center" >
                        <h4 class="mb-0 fw-bold">
                            <i class="bi bi-box-seam text-warning me-2"></i>
                            Item Details
                        </h4>
                        <button 
                            @click="addRow()"
                            type="button"
                            class="btn btn-sm rounded-3 text-white"
                            style="background:#eb5a25;">
                            <i class="bi bi-plus-lg"></i>
                            Add Item
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead >
                                    <tr class="text-muted">
                                        <th width="18%">Item <span class="text-danger">*</span></th>
                                        <th>HSN/SAC</th>
                                        <th>Qty</th>
                                        <th>New MRP</th>
                                        <th>Old MRP</th>
                                        <th>Rate</th>
                                        <th>GST %</th>
                                        <th>Amount</th>
                                        <th>Remove</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(item,index) in items" :key="index">
                                        <tr>
                                            <td>
                                                <select class="form-select rounded-3 @error('item_id') is-invalid @enderror" 
                                                x-model="item.item_id"
                                                 :name="'items['+index+'][item_id]'"
                                                @change="getItemDetails($event, index)"
                                                >
                                                    <option value="">Select Item</option>
                                                    @foreach($getItem ?? [] as $product)
                                                    <option value="{{ $product->item_id }}"
                                                        data-hsn="{{$product->hsn_code}}"
                                                        data-mrp="{{$product->new_mrp}}"
                                                        data-old-mrp="{{$product->old_mrp}}" 
                                                        data-rate="{{$product->rate}}"
                                                         data-gst="{{$product->gst_percent}}">
                                                        {{ $product->item_name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                                @error('item_id')
                                                    <span class="text-danger small fw-semibold">
                                                        <i class="bi bi-exclamation-circle me-1"></i>
                                                        {{ $message }}
                                                    </span>
                                                @enderror
                                                </td>
                                                <td>
                                                    <input type="text" class="form-control rounded-3" placeholder="HSN" x-model="item.hsn_code" :name="'items['+index+'][hsn_code]'" readonly>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control rounded-3" x-model="item.qty" :name="'items['+index+'][qty]'" @input="calculateItem(item)" placeholder="Qty">
                                                </td>
                                                <td>
                                                <input type="number" class="form-control rounded-3" placeholder="MRP" x-model="item.new_mrp" :name="'items['+index+'][new_mrp]'" readonly>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control rounded-3 readonly" placeholder="Old MRP" x-model="item.old_mrp" :name="'items['+index+'][old_mrp]'">
                                                </td>
                                                <td>
                                                <input type="number" class="form-control rounded-3" placeholder="Rate" x-model="item.rate" :name="'items['+index+'][rate]'" @input="calculateItem(item)">
                                                </td>
                                                <td>
                                                <input type="number" class="form-control rounded-3" placeholder="%" x-model="item.gst_percent" :name="'items['+index+'][gst_percent]'" @input="calculateItem(item)">
                                                </td>
                                                <td>
                                                <input type="number" class="form-control rounded-3" x-model="item.amount" :name="'items['+index+'][amount]'" readonly placeholder="Amount">
                                                </td>
                                                <td>
                                                <button type="button" @click="removeRow(index)" class="btn btn-md btn-danger rounded-3"> <i class="bi bi-trash"></i></button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="row">   
                    <div class="col-lg-8">
                        <div class="card shadow-sm border-0 rounded-4 mb-4" style="background: var(--cardbg)">
                    <div class="card-header border-0 py-3 d-flex justify-content-between align-items-center" >
                        <h4 class="mb-0 fw-bold">
                             <i class="bi bi-receipt-cutoff text-warning me-2"></i>      
                           Tax Summary
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-center">
                                <thead >
                                    <tr class="text-muted">
                                        <th>CGST%</th>
                                        <th>SGST%</th>
                                        <th>IGST%</th>
                                        <th>CESS%</th>
                                        <th>Discount%</th>
                                    </tr>
                                </thead>
                                <tbody>
                                        <tr>
                                            <td>
                                                <input type="text" class="form-control rounded-3" placeholder="CGST">
                                            </td>                                              
                                            <td>
                                                <input type="text" class="form-control rounded-3" placeholder="SGST">
                                            </td>                                              
                                            <td>
                                                <input type="text" class="form-control rounded-3" placeholder="IGST">
                                            </td>                                              
                                            <td>
                                                <input type="text" class="form-control rounded-3" placeholder="CESS">
                                            </td>                                              
                                            <td>
                                                <input type="text" class="form-control rounded-3" placeholder="Discount">
                                            </td>                                              
                                        </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                        <div class="invoice-section">
                            <div class="section-title">
                                Remarks
                            </div>
                            <div class="col-md-6 mb-3">
                                <textarea class="form-control" name="remarks" rows="4" placeholder="Enter remarks or special notes"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4" >
                        <div class="card shadow-sm border-0 rounded-4 sticky-top" style="top:20px; background: var(--cardbg)">
                            <div class="card-header border-0 py-3" style="background: var(--border-darkblue)" >
                                <h4 class="mb-0 fw-bold text-dark" >
                                    <i class="bi bi-calculator text-warning me-2"></i>
                                    Invoice Summary
                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted">
                                        Sub Total
                                    </span>
                                    <strong>
                                         ₹ <span x-text="subTotal || '0.00'"></span>
                                         <input name="subtotal" type="hidden" x-bind:value="subTotal || '0.00'">
                                    </strong>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted">
                                        Discount
                                    </span>
                                    <strong>
                                        ₹ 0.00
                                    </strong>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted">
                                        Taxable Amount
                                    </span>
                                    <strong>
                                        ₹ <span x-text="taxAmount || '0.00'"></span>
                                        <input name="taxable_amount" type="hidden" x-bind:value="taxAmount || '0.00'">
                                    </strong>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>
                                        CGST
                                    </span>
                                    <span>
                                        ₹ 0.00
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>SGST</span>
                                    <span> ₹ 0.00</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>
                                        IGST
                                    </span>
                                    <span>
                                        ₹ 0.00
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>
                                        CESS
                                    </span>
                                    <span>
                                        ₹ 0.00
                                    </span>
                                </div>
                                <hr>
                                <div class="p-3 rounded-4" style=" background:#fff7ed; border:1px solid #fed7aa;    ">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0 fw-bold"> Grand Total </h5>
                                        <h3 class="mb-0 fw-bold"
                                            style="color:#eb5a25;">
                                            ₹ <span x-text="calculateTotalAmount || '0.00'"></span>
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" class="btn btn-outline-secondary rounded-3">Cancel</button>
                    <button type="submit" class="btn rounded-3 text-white px-4" style="background:#eb5a25;">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<style>

</style>
@endsection

<script>

function salesForm(){
    return {      
        getItemDetails(event,index){
            let selected = event.target.selectedOptions[0];
            let item = this.items[index];
            item.hsn_code = selected.dataset.hsn;
            item.new_mrp = selected.dataset.mrp;
            item.old_mrp = selected.dataset.oldMrp;
            item.rate = selected.dataset.rate || selected.dataset.mrp;
            item.gst_percent = selected.dataset.gst;           
            item.qty = 1; // default qty            
            this.calculateItem(item);// amount calculate
        },
          calculateItem(item)
            {
                let qty = parseFloat(item.qty) || 0;
                let rate = parseFloat(item.rate) || 0;
                let gstPercent = parseFloat(item.gst_percent) || 0;

                let taxableAmount  = qty * rate;
                let gstAmount = (taxableAmount * gstPercent) / 100;
                item.amount = (taxableAmount + gstAmount).toFixed(2);
            },
            calculateTotalAmount() {
                return this.items.reduce((total, item) => {
                    return total + (parseFloat(item.amount) || 0);
                }, 0).toFixed(2);
            },
        customerId:'',
        customer:null,
        async loadCustomer(){
            if(!this.customerId){
                this.customer = null;
                return;
            }
            let response = await fetch(
                `/customers/customer-details/${this.customerId}`
            );
            this.customer = await response.json();
            console.log(this.customer);
            // let data = await response.text();
                // console.log(data);
        },
        items:[
            {
                item_id:'',
                hsn_code:'',
                qty:1,
                new_mrp:0,
                old_mrp:0,
                rate:0,
                gst_percent:0,
                amount:0
            }
        ],
        addRow(){
            this.items.push({
                item_id:'',
                hsn_code:'',
                qty:1,
                new_mrp:'',
                old_mrp:'',
                rate:'',
                gst_percent:'',
                amount:''
            });
        },
        removeRow(index){
            if(this.items.length > 1){
                this.items.splice(index,1);
            }
        },
        get subTotal() {
            return this.items.reduce((total, item) => {
                return total + (parseFloat(item.amount) || 0);
            }, 0).toFixed(2);
        },
        get taxAmount() {
            return this.items.reduce((total, item) => {
                let qty = parseFloat(item.qty) || 0;
                let rate = parseFloat(item.rate) || 0;
                let gst = parseFloat(item.gst_percent) || 0;
                let basic = qty * rate;
                let gstAmount = (basic * gst) / 100;
                return total + gstAmount;
            }, 0).toFixed(2);
        },
    }
}

</script>