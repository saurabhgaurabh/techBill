@extends('admin.layouts.app')
@section('title','Sales Invoices')
@section('content')
{{-- @push('styles')
<link href="{{asset('dist/css/vendors.css')}}" rel="stylesheet">
@endpush --}}


<div class="" style="background : var(--cardbg) min-height: 100vh; padding: 5px;">
    <div class="card">
        <div class="card-body rounded-3  box-shadow " style="background : var(--cardbg)">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title mb-0 text-secondary">Items Listing</h2>
                </div>
                <div class="col-auto ms-auto d-print-none d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-outline-secondary rounded-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-transfer-in">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M4 18v3h16v-14l-8 -4l-8 4v3" />
                        <path d="M4 14h9" />
                        <path d="M10 11l3 3l-3 3" />
                    </svg>
                    Import
                    </button>

                    <div class="dropdown">
                    <button class="btn btn-outline-secondary rounded-3 dropdown-toggle" data-bs-toggle="dropdown">
                        More Report
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="#">Items</a>
                        <a class="dropdown-item" href="#">Inactive Items</a>
                    </div>
                    </div>

                    <a href="{{ route('items.create') }}" class="btn btn-orange rounded-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z"/>
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Create Item
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body" style="background : var(--cardbg)">
            <div class="row mt-0 align-items-center">
                <div class="col-md-3">
                    <div class="input-icon">
                    <span class="input-icon-addon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <circle cx="10" cy="10" r="7"/>
                        <line x1="21" y1="21" x2="15" y2="15"/>
                        </svg>
                    </span>
                    <input type="text" class="form-control" placeholder="Search item..." name="search" id="searchItem">
                    </div>
                </div>

                {{-- <div class="col-auto ms-auto d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary rounded-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                            <path stroke="none" d="M0 0h24v24H0z"/>
                            <path d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div> --}}
            </div>
        </div>
        <div class="container-xl mt-0">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-light">
                            <tr class="table-primary">
                                <th class="text-dark">ID</th>
                                <th class="text-dark">Name</th>
                                <th class="text-dark">Description</th>
                                <th class="text-dark">Unit</th>
                                <th class="text-dark">Item Type</th>
                                <th class="text-dark">Category</th>
                                <th class="text-dark">New MRP</th>
                                <th class="text-dark">Old MRP</th>
                                <th class="text-dark">Purchase Price</th>
                                <th class="text-dark">Sale Price</th>
                                <th class="text-dark">GST</th>
                                <th class="text-dark">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $item)
                            <tr>
                                <td class="text-secondary">{{$item->item_id}}.</td>
                                <td><a href="#" class="text-primary">{{$item->item_name}}</a></td>
                                <td class="text-secondary">{{$item->description}}</td>
                                <td class="text-secondary">{{$item->unit}}</td>
                                <td class="text-secondary">{{$item->item_type}}</td>
                                <td class="text-secondary">{{$item->category}}</td>
                                <td class="text-secondary">{{$item->new_mrp}}</td>
                                <td class="text-secondary">{{$item->old_mrp}}</td>
                                <td class="text-secondary">{{$item->purchase_price}}</td>
                                <td class="text-secondary">{{$item->sale_price}}</td>
                                <td class="text-secondary">{{$item->gst_percent}}</td>
                                <td><a href="#" class="text-primary">Edit</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-muted small">
                    {{ $items->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
      
</div>
@endsection
