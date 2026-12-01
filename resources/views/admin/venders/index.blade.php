@extends('admin.layouts.app')
@section('title','Vendor Invoices')
@section('content')

<div class="" style="background : var(--cardbg) min-height: 100vh; padding: 5px;">
    <div class="card">
        <div class="card-body rounded-3  box-shadow " style="background : var(--cardbg)">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title mb-0 text-secondary">Vendor Listing</h2>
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

                    <a href="{{ route('venders.create') }}" class="btn btn-orange rounded-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z"/>
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Create Vendor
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
                            <th>Id</th>
                            <th class="text-dark">Name</th>
                            <th class="text-dark">Company Name</th>
                            <th class="text-dark">Mobile</th>
                            <th class="text-dark">E-mail</th>
                            <th class="text-dark">Gst </th>
                            <th class="text-dark">Pan</th>
                            <th class="text-dark">Address One</th>
                            <th class="text-dark">Address Two</th>
                            <th class="text-dark">City</th>
                            <th class="text-dark">State</th>
                            <th class="text-dark">Pin Code</th>
                            <th class="text-dark">Notes</th>
                            <th class="text-dark">Status</th>
                            <th class="text-dark" >Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($venders->sortBy('vendors_id') as $item)  
                                <tr>
                                    <td class="text-secondary">{{ $item->vendor_id }}.</td>
                                        <td class="text-primary">{{ $item->name }}</td>
                                        <td class="text-secondary">{{ $item->company_name }}</td>
                                        <td class="text-secondary">{{ $item->mobile }}</td>
                                        <td class="text-secondary">{{ $item->email }}</td>
                                        <td class="text-secondary">{{ $item->gstin }}</td>
                                        <td class="text-secondary">{{ $item->pan }}</td>
                                        <td class="text-secondary">{{ $item->address_line1 }}</td>
                                        <td class="text-secondary">{{ $item->address_line2 }}</td>
                                        <td class="text-secondary">{{ $item->city }}</td>
                                        <td class="text-secondary">{{ $item->state }}</td>
                                        <td class="text-secondary">{{ $item->pincode }}</td>
                                        <td class="text-secondary">{{ $item->notes }}</td>
                                        <td>
                                            @if($item->status == 1)
                                            <span class="text-green">Active</span>
                                            @elseif($item->status == 0)
                                            <span class="text-red">Inactive</span>
                                            @elseif($item->status == 2)
                                            <span class=" text-yellow">Pending</span>
                                            @else
                                            <span class="text-secondary">Unknown</span>
                                            @endif
                                        </td>
                                        <td class="text-primary">Edit</td>
                                    </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center">
                                        No Data Found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-muted small">
                    {{ $venders->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
      
</div>



@endsection


</body>
</html>

<script>
$(document).on('click', '.deleteVendor', function () {

    let id = $(this).data('id');

    if (!confirm('Are you sure you want to delete this vendor?')) {
        return;
    }
    $.ajax({
        url: '/venders/' + id,
        type: 'DELETE',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            alert(response.message);
            location.reload();
        },
        error: function () {
            alert('Something went wrong.');
        }
    });

});

document.getElementById('searchVendor').addEventListener('keyup', function () {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll('#vendorTable tr');
    rows.forEach(function(row) {
        let text = row.innerText.toLowerCase();
        if(text.includes(value)) {
            row.style.display = "";
        } 
        else {
            row.style.display = "none";
        }
    });
});


</script>
