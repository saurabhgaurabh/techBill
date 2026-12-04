{{-- @extends('admin.layouts.app')
@section('title','Create Vendor')
@section('content')

<div class="page-body">
    <div class="container-xl">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <a href="{{ route('venders.index') }}"
                class="btn btn-icon btn-ghost-secondary me-2"
                aria-label="Back to Vendors"
                title="Back to Vendors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-chevron-left">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M15 6l-6 6l6 6" />
                    </svg>
                </a>
                <h3 class="card-title mb-0">
                    Create Vender
                </h3>
                <div class="ms-auto">
                    <label class="form-check form-switch">
                        <input class="form-check-input"                      
                        <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#without-gst-modal-report">
                        </a>
                        <span class="form-check-label"> Without GSTIN </span>
                    </label>
                </div>
            </div>

            <form action="{{ route('venders.store') }}" method="POST">
                @csrf
                <div class="card-body" style="background : var(--cardbg)">
                    <div class="row">   
                        <h2 class="card-title">Basic Information</h2>
                        <div class="row">        
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label">Name*</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" name="name" placeholder="Your Name">
                                    @error('name') <span class="text-danger"> {{ $message }} </span>  @enderror
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label">Company Name*</label>
                                <input type="text" class="form-control @error('company_name') is-invalid @enderror" value="{{old('company_name')}}" name="company_name" placeholder="Your Company Name">
                                @error('company_name') <span class="text-danger">{{$message}}</span>@enderror
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label">Mobile*</label>    
                                <input type="number" class="form-control @error('mobile') is-invalid @enderror" value="{{old('mobile')}}" maxlength="10" name="mobile" placeholder="Your Mobile">
                                @error('mobile') <span class="text-danger">{{$message}}</span> @enderror
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label">E-Mail</label>    
                                <input type="email" class="form-control @error('email') is-invalid @enderror" value="{{old('email')}}" name="email" placeholder="Your Customer E-Mail">
                                @error('email') <span class="text-danger">{{$message}}</span> @enderror
                            </div>
                        </div>
                    </div></br>
                    <div class="row">
                        <h2 class="card-title">GST/Tax/Identity</h2>
                        <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                            <label class="form-label">GSTIN*</label>    
                            <input type="text" class="form-control @error('gstin') is-invalid @enderror" value="{{old('gstin')}}" name="gstin" placeholder="Your Customer GSTIN Number">
                           @error('gstin') <span class="text-danger">{{$message}}</span> @enderror
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                            <label class="form-label">Pan*</label>    
                            <input type="text" class="form-control @error('pan') is-invalid @enderror" value="{{old('pan')}}" name="pan" placeholder="Your Permanent Account Number">
                             @error('pan') <span class="text-danger">{{$message}}</span> @enderror
                        </div>
                    </div></br>
                 
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-orange ms-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                            Save
                        </button>
                    </div>
            </form>     
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="without-gst-modal-report" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('withoutgst.store') }}" method="POST">
            @csrf
            <div class="modal-header">
            <h5 class="modal-title">Create Unregister Vender </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">        
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Name*</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" name="name" placeholder="Your Name">
                            @error('name') <span class="text-danger"> {{ $message }} </span>  @enderror
                    </div>                           
                    <div class="col-lg-6 mb-2">
                        <label class="form-label">Mobile*</label>    
                        <input type="number" class="form-control @error('mobile')vis-invalid @enderror" maxlength="10" name="mobile" placeholder="Your Mobile">
                        @error('mobile') <span class="text-danger">{{$message}}</span> @enderror
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button type="submit" class="btn btn-orange ms-auto">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    Create Vender
                </button>
            </div>
            </form>
        </div>
    </div>
</div>

@endsection



 --}}


 @extends('admin.layouts.app')
@section('title','Create Vendors')
@section('content')
<div class="page-body">    
    <div class="container-xl bg-white p-2 ">
        <div class="invoice-wrapper rounded-3 p-2">        
           <form action="{{ route('venders.store') }}" method="POST">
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
                                Create New Vendor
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
                                <label class="form-label">Name*</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" name="name" placeholder="Your Name">
                                    @error('name') <span class="text-danger"> {{ $message }} </span>  @enderror
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label">Company Name*</label>
                                <input type="text" class="form-control @error('company_name') is-invalid @enderror" value="{{old('company_name')}}" name="company_name" placeholder="Your Company Name">
                                @error('company_name') <span class="text-danger">{{$message}}</span>@enderror
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label">Mobile*</label>    
                                <input type="number" class="form-control @error('mobile') is-invalid @enderror" value="{{old('mobile')}}" maxlength="10" name="mobile" placeholder="Your Mobile">
                                @error('mobile') <span class="text-danger">{{$message}}</span> @enderror
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label">E-Mail</label>    
                                <input type="email" class="form-control @error('email') is-invalid @enderror" value="{{old('email')}}" name="email" placeholder="Your Customer E-Mail">
                                @error('email') <span class="text-danger">{{$message}}</span> @enderror
                            </div>
                        </div>
                    </div>                    
                </div>

                <div class="card shadow-sm border-0 rounded-4 mb-4" style="background: var(--cardbg)">
                    <div class="card-header border-0 py-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-person-vcard fs-3 text-warning me-2"></i>
                            <div>
                                <h4 class="mb-0 fw-bold">GST Information</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-5">   
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label">GSTIN*</label>    
                                <input type="text" class="form-control @error('gstin') is-invalid @enderror" value="{{old('gstin')}}" name="gstin" placeholder="Your Customer GSTIN Number">
                                  @error('gstin') <span class="text-danger">{{$message}}</span> @enderror
                            </div>
                            <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                                <label class="form-label">Pan*</label>    
                                <input type="text" class="form-control @error('pan') is-invalid @enderror" value="{{old('pan')}}" name="pan" placeholder="Your Permanent Account Number">
                                @error('pan') <span class="text-danger">{{$message}}</span> @enderror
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
                            <label class="form-label">Address Line1*</label>    
                            <input type="longtext" class="form-control @error('address_line1') is-invalid @enderror" value="{{old('address_line1')}}" name="address_line1" placeholder="Your AddressLine1">
                             @error('address_line1') <span class="text-danger">{{$message}}</span> @enderror
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                            <label class="form-label">Address Line2</label>    
                            <input type="longtext" class="form-control" name="address_line2" placeholder="Your AddressLine2">
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                            <label class="form-label">City</label>    
                            <input type="text" class="form-control" name="city" placeholder="Your City">
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                            <label class="form-label">State</label>    
                            <input type="text" class="form-control" name="state" placeholder="Your State">
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                            <label class="form-label">Pin Code</label>    
                            <input type="number" class="form-control @error('pincode') is-invalid @enderror" value="{{old('pincode')}}" name="pincode" placeholder="Your Pin Code">
                               @error('pincode') <span class="text-danger">{{$message}}</span> @enderror
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-3 col-xl-3">
                            <label class="form-label">Notes</label>    
                            <input type="longtext" class="form-control" name="notes" placeholder="Your Notes ">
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
