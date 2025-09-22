<!--begin::Header-->
<nav class="app-header navbar navbar-expand bg-body">
  <!--begin::Container-->
  <div class="container-fluid">
    <!--begin::Start Navbar Links-->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
          <i class="bi bi-list"></i>
        </a>
      </li>
      <li class="nav-item d-none d-md-block"><a href="{{route('home')}}" class="nav-link">Home</a></li>
    </ul>
    <!--end::Start Navbar Links-->
    <!--begin::End Navbar Links-->
    <ul class="navbar-nav ms-auto">
      <li>
        <?php if(!session('role')){?>
        <a class="btn btn-primary" href="{{route('dashboard')}}">login</a>
        <?php } ?>
        <?php if(session('role')){?>
          <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="btn btn-outline-primary">
                {{ __('Log Out') }}
            </button>
        </form>
          <?php } ?>
      </li>
    </ul>
    <!--end::End Navbar Links-->
  </div>
  <!--end::Container-->
</nav>