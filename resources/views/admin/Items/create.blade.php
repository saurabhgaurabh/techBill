@extends('admin.layouts.app')
@section('title','Create Items')
@section('content')
<div class="page-body">    
    <div class="container-xl bg-white p-2 ">
        <div class="invoice-wrapper rounded-3 p-2">        
           <form action="{{ route('items.store') }}" method="POST">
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
                                Create New Item
                            </h2>
                        </div>
                        <div>
                            <button class="btn text-white rounded-3" style="background:#eb5a25;" type="submit">Save</button>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm border-0 rounded-4 mb-4" style="background: var(--cardbg)">
                    <div class="card-header border-0 py-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-box-seam fs-3 text-warning me-2"></i>
                            <h4 class="mb-0 fw-bold">Basic Item Information</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-5">
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Item Name <span class="text-danger">*</span></label>
                                <input type="text" name="item_name" class="form-control rounded-3 @error('item_name') is-invalid @enderror" placeholder="Enter item name">
                                {{-- @error('item_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror --}}
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Item Type</label>
                                <input type="text" name="item_type" class="form-control rounded-3" placeholder="Product / Service">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Category</label>
                                <input type="text" name="category" class="form-control rounded-3" placeholder="Enter category">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Unit</label>
                                <input type="text" name="unit" class="form-control rounded-3" placeholder="PCS / KG / BOX">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Description</label>
                                <textarea name="description" class="form-control rounded-3" rows="1" placeholder="Enter item description"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm border-0 rounded-4 mb-4" style="background: var(--cardbg)">
                    <div class="card-header border-0 py-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-percent fs-3 text-warning me-2"></i>
                            <h4 class="mb-0 fw-bold">Tax Information</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-5">
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">HSN / SAC Code</label>
                                <input type="text" name="hsn_code" class="form-control rounded-3" placeholder="Enter HSN Code">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">GST Percentage</label>
                                <div class="input-group">
                                    <input type="number" name="gst_percent" class="form-control rounded-start-3" placeholder="18">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">CESS Percentage</label>
                                <div class="input-group">
                                    <input type="number" name="cess_percent" class="form-control rounded-start-3" placeholder="0">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Tax Type</label>
                                <select name="tax_type" class="form-select rounded-3">
                                    <option value="exclusive">
                                        GST Exclusive
                                    </option>
                                    <option value="inclusive">
                                        GST Inclusive
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm border-0 rounded-4 mb-4" style="background: var(--cardbg)">
                    <div class="card-header border-0 py-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-currency-rupee fs-3 text-warning me-2"></i>
                            <h4 class="mb-0 fw-bold">Pricing Information</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-5">
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold"> New MRP</label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="new_mrp" class="form-control" placeholder="0">
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Old MRP</label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="old_mrp" class="form-control" placeholder="0">
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Purchase Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="purchase_price" class="form-control" placeholder="0">
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold"> Sale Price</label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="sale_price" class="form-control" placeholder="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm border-0 rounded-4 mb-4" style="background: var(--cardbg)">
                    <div class="card-header border-0 py-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-boxes fs-3 text-warning me-2"></i>
                            <h4 class="mb-0 fw-bold">Stock Management</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-5">
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Maximum Stock</label>
                                <input type="number" name="max_stock" class="form-control rounded-3" placeholder="0">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Minimum Stock</label>
                                <input type="number" name="min_stock" class="form-control rounded-3" placeholder="0">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Opening Stock Qty</label>
                                <input type="number" name="opening_stock_qty" class="form-control rounded-3" placeholder="0">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Opening Stock Rate</label>
                                <input type="number" name="opening_stock_rate" class="form-control rounded-3" placeholder="0">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Opening Stock Value</label>
                                <input type="number" name="opening_stock_value" class="form-control rounded-3" placeholder="0">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm border-0 rounded-4 mb-4" style="background: var(--cardbg)">
                    <div class="card-header border-0 py-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-calculator fs-3 text-warning me-2"></i>
                            <h4 class="mb-0 fw-bold">Accounting Information</h4>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-5">
                             <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Opening Balance</label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="opening_balance" class="form-control" placeholder="0">
                                </div>
                            </div>
                              <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Closing Balance</label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" name="closing_balance" class="form-control" placeholder="0">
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
@endsection