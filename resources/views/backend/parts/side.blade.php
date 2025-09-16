<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

  <!-- Sidebar - Brand -->
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
    <div class="sidebar-brand-icon rotate-n-15">
      <i class="fas fa-laugh-wink"></i>
    </div>
    <div class="sidebar-brand-text mx-3">EAS</div>
  </a>

  <!-- Divider -->
  <hr class="sidebar-divider my-0">

  <!-- Nav Item - Dashboard -->
  <li class="nav-item">
    <a class="nav-link" href="index.html">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Dashboard</span></a>
  </li>
  <li class="nav-item active">
    <a class="nav-link" href="">
      <i class="fas fa-fw fa-table"></i>
      <span>Order list</span></a>
  </li>
  <li class="nav-item active">
    <a class="nav-link" href="{{ route('categories.index') }}">
      <i class="fas fa-fw fa-table"></i>
      <span>Category list</span></a>
  </li>
  <li class="nav-item active">
    <a class="nav-link" href="{{ route('brands.index') }}">
      <i class="fas fa-fw fa-table"></i>
      <span>Brand list</span></a>
  </li>
  <li class="nav-item active">
    <a class="nav-link" href="{{ route('products.index') }}">
      <i class="fas fa-fw fa-table"></i>
      <span>Product list</span></a>
  </li>
   <li class="nav-item active">
    <a class="nav-link" href="/stock/low">
      <i class="fas fa-fw fa-table"></i>
      <span>Lowerstock list</span></a>
  </li>
  <li class="nav-item active">
    <a class="nav-link" href="{{ route('discount_codes.index') }}">
      <i class="fas fa-fw fa-table"></i>
      <span>Discount code list</span></a>
  </li>
  <li class="nav-item active">
    <a class="nav-link" href="{{ route('admin.index') }}">
      <i class="fas fa-fw fa-table"></i>
      <span>Admin list</span></a>
  </li>
  <li class="nav-item active">
    <a class="nav-link" href="{{ route('user.index') }}">
      <i class="fas fa-fw fa-table"></i>
      <span>User list</span></a>
  </li>

  <!-- Divider -->
  

</ul>