@extends("template.layout")
@section("title", "Product Create")
@section("description", "Product Create")
@section("content")

    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Basic Layout -->
        <div class="row">
            <div class="col-12 col-lg-6 mx-auto">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Create Product</h5>
                    </div>
                    <div class="card-body">
                        <form id="productForm">
                            <div class="mb-3">
                                <label class="form-label" for="name">Name</label>
                                <input type="text" class="form-control" id="name" placeholder="Product Name">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="sku">SKU</label>
                                <input type="text" class="form-control" id="sku" placeholder="SKU Code">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="price">Price</label>
                                <input type="number" step="0.01" class="form-control" id="price" placeholder="100.00">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="stock">Stock</label>
                                <input type="number" class="form-control" id="stock" placeholder="0">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="status">Status</label>
                                <select class="form-select" id="status">
                                    <option value="1" selected>Active</option>
                                    <option value="2">Inactive</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Create</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content-backdrop fade"></div>

@endsection

@section("ajax-script")
    <script>
        $(document).ready(function () {
            $("#productForm").submit(function (e) {
                e.preventDefault();
                var name = $("#name").val();
                var sku = $("#sku").val();
                var price = $("#price").val();
                var stock = $("#stock").val();
                var status = $("#status").val();

                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });

                $.ajax({
                    url: "{{ route('api-product-create') }}",
                    type: "POST",
                    data: {
                        name: name,
                        sku: sku,
                        price: price,
                        stock: stock,
                        status: status
                    },
                    success: function (response) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('product') }}";
                    },
                    error: function (response) {
                        if (response.responseJSON && response.responseJSON.message) {
                            toastr.error(response.responseJSON.message);
                        } else {
                            toastr.error("Something went wrong!");
                        }
                    }
                });
            });
        });
    </script>
@endsection