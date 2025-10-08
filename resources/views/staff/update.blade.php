@extends("template.layout")
@section("title", "Staff Update")
@section("description", "Staff Update")
@section("content")

    <div class="container-xxl flex-grow-1 container-p-y">
        <!-- Basic Layout -->
        <div class="row">
            <div class="col-12 col-lg-6 mx-auto">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Update Staff</h5>
                    </div>
                    <div class="card-body">
                        <form id="staffForm">
                            <input type="hidden" id="user_id" value="{{ $user->id }}">
                            <div class="mb-3">
                                <label class="form-label" for="name">Name</label>
                                <input type="text" class="form-control" id="name" value="{{ $user->name }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input type="text" class="form-control" id="email" value="{{ $user->email }}">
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
            $("#staffForm").submit(function (e) {
                e.preventDefault();

                var id = $("#user_id").val();
                var name = $("#name").val();
                var email = $("#email").val();

                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                });

                $.ajax({
                    url: "{{ route('api-staff-update') }}",
                    type: "POST",
                    data: {
                        id: id,
                        name: name,
                        email: email,
                    },
                    success: function (response) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('staff') }}";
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