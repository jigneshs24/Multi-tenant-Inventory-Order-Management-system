<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="{{ route('dashboard')}}" class="app-brand-link">

      <span class="app-brand-text demo menu-text fw-bolder ms-2 text-capitalize">{{config("app.name")}}</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item {{Route::is('dashboard') ? 'active' : ''}}">
      <a href="{{ route('dashboard')}}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div data-i18n="Analytics">Dashboard</div>
      </a>
    </li>

    <li class="menu-item {{Route::is('shop') ? 'active' : ''}}">
      <a href="{{ route('shop')}}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div data-i18n="Analytics">Shop</div>
      </a>
    </li>

    <li class="menu-item {{Route::is('shopping') ? 'active' : ''}}">
      <a href="{{ route('shopping')}}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div data-i18n="Analytics">Shopping</div>
      </a>
    </li>

    <li class="menu-item {{Route::is('product') ? 'active open' : ''}}">
      <a href="javascript:void(0);" class="menu-link menu-toggle {{Route::is('product') ? 'active' : ''}}">
        <i class="menu-icon tf-icons bx bx-layout"></i>
        <div data-i18n="Layouts">Products</div>
      </a>

      <ul class="menu-sub">
        <li class="menu-item {{Route::is('product') ? 'active' : ''}}">
          <a href="{{ route('product')}}" class="menu-link">
            <div data-i18n="Without menu">View</div>
          </a>
        </li>
      </ul>
    </li>

    <!-- Layouts -->
    <li class="menu-item {{Route::is('staff') ? 'active open' : ''}}">
      <a href="javascript:void(0);" class="menu-link menu-toggle {{Route::is('staff') ? 'active' : ''}}">
        <i class="menu-icon tf-icons bx bx-layout"></i>
        <div data-i18n="Layouts">Staff</div>
      </a>

      <ul class="menu-sub">
        <li class="menu-item {{Route::is('staff') ? 'active' : ''}}">
          <a href="{{ route('staff')}}" class="menu-link">
            <div data-i18n="Without menu">View</div>
          </a>
        </li>
      </ul>
    </li>
  </ul>
</aside>