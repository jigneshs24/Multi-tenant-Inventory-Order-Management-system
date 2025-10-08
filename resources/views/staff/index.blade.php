@extends('template.layout')
@section('title', 'Staff')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between align-items-center my-3">
            <h4 class="fw-bold py-3 mb-0"><span class="text-muted fw-light">Tables /</span> Staff</h4>
            <a href="{{ route('staff-create') }}" class="btn btn-primary btn-sm">
                <i class="bx bx-plus me-1"></i> Create
            </a>
        </div>

        <!-- Staff Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Staff List</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="staffTable">
                        <tr>
                            <td colspan="3" class="text-center text-muted">Loading data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('ajax-script')
    <script>
        $(document).ready(function () {
            $.ajax({
                url: "{{ route('api-staff-index') }}",
                type: "GET",
                success: function (response) {
                    let html = '';
                    if (response.data && response.data.length) {
                        response.data.forEach(element => {
                            html += `
                           <tr>
                               <td class="fw-semibold">${element.name}</td>
                               <td>${element.email}</td>
                               <td class="text-center">
                                   <div class="dropdown">
                                       <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                           Actions
                                       </button>
                                       <ul class="dropdown-menu dropdown-menu-end">
                                           <li>
                                               <a class="dropdown-item" href="/staff-edit/${element.id}">
                                                   <i class="bx bx-edit-alt me-1"></i> Edit
                                               </a>
                                           </li>
                                           <li>
                                               <a class="dropdown-item text-danger" href="/api/staff/delete/${element.id}">
                                                   <i class="bx bx-trash me-1"></i> Delete
                                               </a>
                                           </li>
                                       </ul>
                                   </div>
                               </td>
                           </tr>`;
                        });
                    } else {
                        html = `<tr>
                                   <td colspan="3" class="text-center text-muted">No data found</td>
                               </tr>`;
                    }
                    $('#staffTable').html(html);
                },
                error: function () {
                    $('#staffTable').html(`<tr><td colspan="3" class="text-center text-danger">Failed to load data</td></tr>`);
                }
            });
        });
    </script>
@endsection