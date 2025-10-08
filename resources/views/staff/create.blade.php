@extends("template.layout")
@section("title", "Staff Create")
@section("description", "Staff Create")    
@section("content")

<!-- Content -->

<div class="container-xxl flex-grow-1 container-p-y">
 <!-- Basic Layout -->
    <div class="row">
    <div class="col-12 col-lg-6 mx-auto">
        <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Staff </h5>
            <!-- <small class="text-muted float-end">Default label</small> -->
        </div>
        <div class="card-body">
            <form id="staffForm">
            <div class="mb-3">
                <label class="form-label" for="name"> Name</label>
                <input type="text" class="form-control" id="name" placeholder="John Doe">
            </div>
            <div class="mb-3">
                <label class="form-label" for="email"> Email</label>
                <input type="email" class="form-control" id="email" placeholder="johndoe@example.com">
            </div>
            <div class="mb-3 form-password-toggle">
                  <div class="d-flex justify-content-between">
                    <label class="form-label" for="password">Password</label>
                    <!-- <a href="auth-forgot-password-basic.html">
                      <small>Forgot Password?</small>
                    </a> -->
                  </div>
                  <div class="input-group input-group-merge">
                    <input
                      type="password"
                      id="password"
                      class="form-control"
                      name="password"
                      placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                      aria-describedby="password"
                    />
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                  </div>
                </div>
           
            <button type="submit" class="btn btn-primary">Create</button>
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
        $(document).ready(function() {
           $("#staffForm").submit(function(e) {
            e.preventDefault();
            var name = $("#name").val();
            var email = $("#email").val();
            var password = $("#password").val();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{route('api-staff-create')}}",
                type: "POST",
                data: {
                    name: name,
                    email: email,
                    password: password,
                },
                success: function(response) {
                    toastr.success(response.message);
                    window.location.href = "{{route('staff')}}";
                },
                error: function(response) {
                    toastr.error(response.responseJSON.message);
                }
            });
           })
        });
    </script>
@endsection