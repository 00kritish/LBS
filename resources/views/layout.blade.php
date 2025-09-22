<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="author" content="templatemo">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">

    <title>Book-Nest</title>
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


    <!-- Bootstrap core CSS -->
    <link href="{{asset('frontendasset/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{asset('frontendasset/css/fontawesome.css')}}">
    <link rel="stylesheet" href="{{asset('frontendasset/css/templatemo-liberty-market.css')}}">
    <link rel="stylesheet" href="{{asset('frontendasset/css/owl.css')}}">
    <link rel="stylesheet" href="{{asset('frontendasset/css/animate.css')}}">
    <link rel="stylesheet"href="https://unpkg.com/swiper@7/swiper-bundle.min.css')}}"/>
<!--
-->
<style>
  html, body {
    height: 100%;
    margin: 0;
}

body {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

main {
    flex: 1;
}

    /*  Enhance hover effect */
    .dropdown-menu a.dropdown-item {
        transition: background-color 0.2s, color 0.2s;
        padding: 10px 20px;
         border-radius: 12px; 
        margin-bottom: 5px;
    }

    .dropdown-menu a.dropdown-item:hover {
        color: #0d6efd;
     /* background-color: #e0d4ff; Light purple on hover */
    color: #4a00e0; 
    font-weight: 500;
    transform: translateX(3px); 
    }

    .dropdown-menu a.active {
      background-color: #ffd8b0;
        color: #0d6efd;
        font-weight: 500;
    }
    .dropdown-menu a.dropdown-item:hover i {
    color: #4a00e0;
}

</style>
  </head>

<body>

  <!-- ***** Preloader Start ***** -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>
  <!-- ***** Preloader End ***** -->

  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">
                    <!-- ***** Logo Start ***** -->
                    <a href="{{url('/')}}" class="logo">
                        <img src="{{asset('frontendasset/images/logo.png')}}" alt="">
                    </a>
                    <!-- ***** Logo End ***** -->
                    <!-- ***** Menu Start ***** -->
                    <ul class="nav">
    <li><a href="{{url('/')}}" @if (request()->is('/')) class="active" @endif>Home</a></li>
    <li><a href="{{url('explore')}}" @if (request()->is('explore')) class="active" @endif>Explore</a></li>
    <li><a href="{{url('request')}}" @if (request()->is('request')) class="active" @endif>Requests</a></li>
    @if(Session::get('name'))
        <li><a href="">Welcome, {{Session::get('name')}}</a></li>
        <li><a href="{{url('logout')}}"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    @else

 <li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle d-flex align-items-center gap-1 @if (request()->is('login') || request()->is('admin/login')) active @endif"
     href="#" id="loginDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
      <i class="bi bi-box-arrow-in-right"></i>
      Login
  </a> 

  <ul class="dropdown-menu shadow rounded-3 border-0 mt-2" aria-labelledby="loginDropdown">
    <li>
      <a class="dropdown-item d-flex align-items-center gap-2 @if (request()->is('login')) active @endif"
         href="{{ url('login') }}">
          <i class="bi bi-person-fill"></i> User Login
      </a>
    </li>
    <li>
      <a class="dropdown-item d-flex align-items-center gap-2 @if (request()->is('admin/login')) active @endif"
         href="{{ url('admin/login') }}">
          <i class="bi bi-person-gear"></i> Admin Login
      </a>
    </li>
  </ul>
</li> 


        <li><a href="{{url('signup')}}" @if (request()->is('signup')) class="active" @endif>
            <i class="bi bi-person-plus"></i> Signup
        </a></li>
    @endif
</ul>
                    <a class='menu-trigger'>
                        <span>Menu</span>
                    </a>
                    <!-- ***** Menu End ***** -->
                </nav>
            </div>
        </div>
    </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <!-- ***** Main Banner Area Start ***** -->

  <!-- ***** Main Banner Area End ***** -->
  

 <main>
    @yield('index')
    @yield('explore')
    @yield('categories')
    @yield('search')
    @yield('book')
    @yield('login')
    @yield('signup')
    @yield('request')
</main>

  <footer>
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <p>Copyright © 2024 Book-Nest <span>Designed By Kritish Maharjan</span>
          &nbsp;&nbsp;
        </div>
      </div>
    </div>
  </footer>


  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
  <script src="{{asset('frontendasset/vendor/jquery/jquery.min.js')}}"></script>
  <script src="{{asset('frontendasset/vendor/bootstrap/js/bootstrap.min.js')}}"></script>

  <script src="{{asset('frontendasset/js/isotope.min.js')}}"></script>
  <script src="{{asset('frontendasset/js/owl-carousel.js')}}"></script>

  <script src="{{asset('frontendasset/js/tabs.js')}}"></script>
  <script src="{{asset('frontendasset/js/popup.js')}}"></script>
  <script src="{{asset('frontendasset/js/custom.js')}}"></script>

  </body>
</html>