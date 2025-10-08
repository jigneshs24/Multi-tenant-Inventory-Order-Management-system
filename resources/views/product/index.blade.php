@extends('template.layout')
@section('title', 'Products')
@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="d-flex justify-content-between align-items-center my-3">
            <h4 class="fw-bold py-3 mb-0"><span class="text-muted fw-light">Tables /</span> Products</h4>
            <a href="{{ route('product-create') }}" class="btn btn-primary btn-sm">
                <i class="bx bx-plus me-1"></i> Create
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Product List</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>SKU</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="productTable">
                        <tr>
                            <td colspan="6" class="text-center text-muted">Loading data...</td>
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
            function loadProducts() {
                $.ajax({
                    url: "{{ route('api-product-index') }}",
                    type: "GET",
                    success: function (response) {
                        let html = '';
                        if (response.data && response.data.length) {
                            response.data.forEach(element => {
                                html += `
                            <tr>
                                <td class="fw-semibold">${element.name}</td>
                                <td>${element.sku}</td>
                                <td>${element.price}</td>
                                <td>${element.stock}</td>
                                <td>${element.status == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'}</td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="/product-edit/${element.id}">
                                                    <i class="bx bx-edit-alt me-1"></i> Edit
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteProduct(${element.id})">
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
                                   <td colspan="6" class="text-center text-muted">No data found</td>
                               </tr>`;
                        }
                        $('#productTable').html(html);
                    },
                    error: function () {
                        $('#productTable').html(`<tr><td colspan="6" class="text-center text-danger">Failed to load data</td></tr>`);
                    }
                });
            }

            loadProducts();

            window.deleteProduct = function (id) {
                if (!confirm('Are you sure you want to delete this product?')) return;

                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });

                $.ajax({
                    url: '/api/product/delete/' + id,
                    type: 'POST',
                    data: {
                        id: id
                    },
                    success: function (response) {
                        toastr.success(response.message);
                        loadProducts();
                    },
                    error: function (response) {
                        toastr.error(response.responseJSON.message || "Something went wrong!");
                    }
                });
            }
        });
    </script>
@endsection