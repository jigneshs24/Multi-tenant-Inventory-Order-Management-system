@extends("template.layout")
@section("title", "Shop")
@section("description", "Shop")
@section("content")

    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Basic Layout -->
        <div class="row">
            <div class="col-12 col-lg-6 mx-auto">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Shop </h5>
                        <!-- <small class="text-muted float-end">Default label</small> -->
                    </div>
                    <div class="card-body">
                        <form id="shopForm">
                            <div class="mb-3">
                                <label class="form-label" for="name"> Name</label>
                                <input type="text" class="form-control" id="name" placeholder="John Doe">
                            </div>
                            <div class="form-check form-switch mb-2">
                                <label class="form-check-label" for="status"> Status</label>
                                <input class="form-check-input" type="checkbox" id="status" checked="">
                            </div>
                            @if(!$user->shop)
                                <button type="submit" class="btn btn-primary">Create</button>
                            @else
                                <button type="submit" class="btn btn-primary">Update</button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content-backdrop fade"></div>
    </div>
@endsection

@section("ajax-script")
    <script>
        $(document).ready(function () {
            $("#shopForm").submit(function (e) {
                e.preventDefault();
                var name = $("#name").val();
                var status = $("#status").is(":checked") ? 1 : 0;
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $.ajax({
                    url: "{{route('api-shop-create-or-update')}}",
                    type: "POST",
                    data: {
                        name: name,
                        status: status,
                    },
                    success: function (response) {
                        toastr.success(response.message);
                        // window.location.href = "{{route('shop')}}";
                    },
                    error: function (response) {
                        toastr.error(response.responseJSON.message);
                    }
                });
            })
        });
    </script>
@endsection