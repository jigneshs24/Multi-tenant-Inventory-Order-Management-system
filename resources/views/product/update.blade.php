@extends("template.layout")
@section("title", "Product Update")
@section("description", "Product Update")
@section("content")

    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Basic Layout -->
        <div class="row">
            <div class="col-12 col-lg-6 mx-auto">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Update Product</h5>
                    </div>
                    <div class="card-body">
                        <form id="productForm">
                            <input type="hidden" id="product_id" value="{{ $product->id }}">
                            <div class="mb-3">
                                <label class="form-label" for="name">Name</label>
                                <input type="text" class="form-control" id="name" value="{{ $product->name }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="sku">SKU</label>
                                <input type="text" class="form-control" id="sku" value="{{ $product->sku }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="price">Price</label>
                                <input type="number" step="0.01" class="form-control" id="price"
                                    value="{{ $product->price }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="stock">Stock</label>
                                <input type="number" class="form-control" id="stock" value="{{ $product->stock }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="status">Status</label>
                                <select class="form-select" id="status">
                                    <option value="1" {{ $product->status == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="2" {{ $product->status == 2 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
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

                var id = $("#product_id").val();
                var name = $("#name").val();
                var sku = $("#sku").val();
                var price = $("#price").val();
                var stock = $("#stock").val();
                var status = $("#status").val();

                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });

                $.ajax({
                    url: "{{ route('api-product-update') }}",
                    type: "POST",
                    data: {
                        id: id,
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