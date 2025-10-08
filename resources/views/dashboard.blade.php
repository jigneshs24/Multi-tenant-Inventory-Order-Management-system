@extends("template.layout")
@section("title", "Dashboard")
@section("description", "Dashboard")
@section("content")
  <div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
      <div class="col-lg-12 col-md-12 order-1">
        <div class="row">

          <div class="col-lg-4 col-md-6 col-6 mb-4">
            <a href="{{ route('staff') }}" class="text-decoration-none">
              <x-card icon="bx bx-user" title="Users" :count="$data['userCount']" color="primary" />
            </a>
          </div>

          <div class="col-lg-4 col-md-6 col-6 mb-4">
            <x-card icon="bx bx-cart" title="Orders" :count="$data['orderCount']" color="success" />
          </div>

          <div class="col-lg-4 col-md-6 col-6 mb-4">
            <a href="{{ route('product') }}" class="text-decoration-none">
              <x-card icon="bx bx-box" title="Products" :count="$data['productCount']" color="warning" />
            </a>
          </div>

        </div>
      </div>

    </div>
    <!-- / Content -->
    <div class="content-backdrop fade"></div>
  </div>
@endsection