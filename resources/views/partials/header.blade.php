@php
    $navActive = $navActive ?? '';
    $isActive = fn ($key) => $navActive === $key ? 'active' : '';
@endphp
<header class="sticky">
  <nav class="navbar navbar-expand-lg bg-white ">
    <div class="container"> <a class="navbar-brand" href="{{ route('website.home') }}"><img src="{{ asset('images/logo.png') }}" alt="" class="img-fluid"></a>

      <!-- Mobile Button -->
      <button class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileMenu"> <span class="navbar-toggler-icon"></span> </button>

      <!-- Desktop Menu -->
      <div class="collapse navbar-collapse d-none d-lg-flex">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"> <a class="nav-link {{ $isActive('home') }}" href="{{ route('website.home') }}">Home</a> </li>
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle {{ $isActive('about') }}"
                       href="#"
                       data-bs-toggle="dropdown"> About Us <i class="bi bi-chevron-right menu-arrow"></i> </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('website.about') }}">Overview</a></li>
              <li><a class="dropdown-item" href="{{ route('website.members') }}">Executive Board Members</a></li>
              <li><a class="dropdown-item" href="{{ route('website.founder') }}">Founder Message</a></li>
              <li><a class="dropdown-item" href="{{ route('website.testimonials') }}">Testimonials</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle {{ $isActive('project') }}"
                       href="#"
                       data-bs-toggle="dropdown"> Projects <i class="bi bi-chevron-right menu-arrow"></i> </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('website.current-projects') }}">Current Projects</a></li>
              <li><a class="dropdown-item" href="{{ route('website.past-projects') }}">Past Projects</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle {{ $isActive('initiatives') }}"
                       href="#"
                       data-bs-toggle="dropdown"> Initiatives <i class="bi bi-chevron-right menu-arrow"></i> </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('website.current-initiatives') }}">Current Initiatives</a></li>
              <li><a class="dropdown-item" href="{{ route('website.past-initiatives') }}">Past Initiatives</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle {{ $isActive('resources') }}"
                       href="#"
                       data-bs-toggle="dropdown"> Resources <i class="bi bi-chevron-right menu-arrow"></i> </a>
            @include('partials.nav-resources')
          </li>
          <li class="nav-item"> <a class="nav-link {{ $isActive('events') }}" href="{{ route('website.events') }}">Events</a> </li>
          <li class="nav-item"> <a class="nav-link {{ $isActive('partner') }}" href="{{ route('website.partners') }}">Partner</a> </li>
          <li class="nav-item"> <a class="nav-link {{ $isActive('gallery') }}" href="{{ route('website.gallery') }}">Gallery</a> </li>
          <li class="nav-item"> <a class="nav-link {{ $isActive('contact') }}" href="{{ route('website.contact') }}">Contact Us</a> </li>
        </ul>
        <div class="d-flex" role="search"> <a class="donation_btn " href="{{ route('website.donation') }}">Donation </a> </div>
      </div>
    </div>
  </nav>

  <!-- Mobile Offcanvas -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
      <h5>Menu</h5>
      <button class="btn-close"
                data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
     <ul class="navbar-nav">
          <li class="nav-item"> <a class="nav-link {{ $isActive('home') }}" href="{{ route('website.home') }}">Home</a> </li>
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle {{ $isActive('about') }}"
                       href="#"
                       data-bs-toggle="dropdown"> About Us <i class="bi bi-chevron-right menu-arrow"></i> </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('website.about') }}">Overview</a></li>
              <li><a class="dropdown-item" href="{{ route('website.members') }}">Executive Board Members</a></li>
              <li><a class="dropdown-item" href="{{ route('website.founder') }}">Founder Message</a></li>
              <li><a class="dropdown-item" href="{{ route('website.testimonials') }}">Testimonials</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle {{ $isActive('project') }}"
                       href="#"
                       data-bs-toggle="dropdown"> Projects <i class="bi bi-chevron-right menu-arrow"></i> </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('website.current-projects') }}">Current Projects</a></li>
              <li><a class="dropdown-item" href="{{ route('website.past-projects') }}">Past Projects</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle {{ $isActive('initiatives') }}"
                       href="#"
                       data-bs-toggle="dropdown"> Initiatives <i class="bi bi-chevron-right menu-arrow"></i> </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('website.current-initiatives') }}">Current Initiatives</a></li>
              <li><a class="dropdown-item" href="{{ route('website.past-initiatives') }}">Past Initiatives</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle {{ $isActive('resources') }}"
                       href="#"
                       data-bs-toggle="dropdown"> Resources <i class="bi bi-chevron-right menu-arrow"></i> </a>
            @include('partials.nav-resources')
          </li>
          <li class="nav-item"> <a class="nav-link {{ $isActive('events') }}" href="{{ route('website.events') }}">Events</a> </li>
          <li class="nav-item"> <a class="nav-link {{ $isActive('partner') }}" href="{{ route('website.partners') }}">Partner</a> </li>
          <li class="nav-item"> <a class="nav-link {{ $isActive('gallery') }}" href="{{ route('website.gallery') }}">Gallery</a> </li>
          <li class="nav-item"> <a class="nav-link {{ $isActive('contact') }}" href="{{ route('website.contact') }}">Contact Us</a> </li>
        </ul>
      <div class="d-flex" role="search"> <a class="donation_btn " href="{{ route('website.donation') }}">Donation</a> </div>
    </div>
  </div>
</header>
