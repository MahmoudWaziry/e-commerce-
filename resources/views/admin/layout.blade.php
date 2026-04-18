@include('admin.layout.head')

    <div class="container-scroller">
@include('admin.layout.banner')
      <!-- partial:partials/_sidebar.html -->
     @include('admin.layout.sideBar')
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_navbar.html -->
       @include('admin.layout.nav')
        <!-- partial -->
      @yield('content')
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
 
    @include('admin.layout.footer')