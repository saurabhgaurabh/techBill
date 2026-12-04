@extends('admin.layouts.app')
@section('title','Create Customers')
@section('content')
<div class="page-body">    
    <div class="container-xl bg-white p-2 ">
        <div class="invoice-wrapper rounded-3 p-2">        
           <form action="{{ route('customers.store') }}" method="POST">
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
                                Create New Customer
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
                            <i class="bi bi-person-vcard fs-3 text-warning me-2"></i>
                            <div>
                                <h4 class="mb-0 fw-bold">Basic Information</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-5">
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Customer Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control rounded-3 @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter customer name" required>
                                @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Company Name</label>
                                <input type="text" name="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name') }}" placeholder="Enter company name" required>
                                @error('company_name')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Mobile Number</label>
                                <input type="number" name="mobile" class="form-control rounded-3" maxlength="10" placeholder="9876543210">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="text" name="email" class="form-control rounded-3" placeholder="customer@email.com">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold"> GSTIN</label>
                               <input type="text" name="gstin" class="form-control rounded-3 text-uppercase" placeholder="22AAAAA0000A1Z5">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">PAN Number</label>
                                <input type="text" name="pan" class="form-control text-uppercase" placeholder="ABCDE1234F">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">TAN Number</label>
                                <input type="text" name="tan" class="form-control text-uppercase" placeholder="ABCD12345E">
                            </div>
                        </div>
                    </div>
                    
                </div>
                <div class="card shadow-sm border-0 rounded-4 mb-4" style="background: var(--cardbg)">
                    <div class="card-header border-0 py-3">
                        <div class="d-flex align-items-center">
                           <i class="bi bi-geo-alt fs-3 text-warning me-2"></i>
                            <div>
                                <h4 class="mb-0 fw-bold">Address Information</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-5">
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold"> Address Line 1 <span class="text-danger">*</span></label>
                                <input type="longtext" name="address_line1" class="form-control rounded-3 @error('address_line1') is-invalid @enderror" value="{{ old('address_line1') }}" placeholder="House No., Building, Street">
                                @error('address_line1')<span class="text-danger">{{ $message }}</span>@enderror
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold"> Address Line 2 <span class="text-danger">*</span></label>
                                <input type="longtext" name="address_line2" class="form-control rounded-3" placeholder="Area, Landmark">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold"> Country</label>
                                <select name="country" class="form-select">
                                    <option value="India">India</option>
                                </select>
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">State</label>
                                <input type="text" name="state" class="form-control rounded-3"  placeholder="State">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">City</label>
                                <input type="text" name="city" class="form-control rounded-3"  placeholder="City">
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label fw-semibold">Pincode</label>
                                <input type="text" name="pincode" class="form-control rounded-3 maxlength="6" placeholder="244001">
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