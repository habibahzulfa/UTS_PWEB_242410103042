<style>
  .custom-navbar {
    background-color: #ffffff !important;
    position: sticky;
    top: 0;
    z-index: 1020;
  }

  .custom-navbar .navbar-brand {
    color: #da68a7 !important;
  }

  .custom-navbar .nav-link {
    color: #232323 !important;
    font-weight: 500;
    transition: color 0.3s ease;
  }

  .custom-navbar .nav-link:hover {
    color: #da68a7 !important;
  }

  .custom-navbar .nav-link.active {
    color: #da68a7 !important;
    font-weight: 600;
  }

  .custom-navbar .btn-light {
    background-color: #da68a7 !important;
    border: none !important;
    color: #fff !important;
    transition: all 0.3s ease;
  }

  .custom-navbar .btn-light:hover {
    background-color: #bf9ffa !important;
    color: #fff !important;
  }
</style>

<nav class="navbar navbar-expand-lg custom-navbar shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('dashboard', ['username' => request('username')]) }}">Klootz</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav me-3">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
             href="{{ route('dashboard', ['username' => request('username')]) }}">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('pengelolaan') ? 'active' : '' }}"
             href="{{ route('pengelolaan', ['username' => request('username')]) }}">Catalogue</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('howtoorder') ? 'active' : '' }}"
             href="{{ route('howtoorder', ['username' => request('username')]) }}">How to Order</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}"
             href="{{ route('profile', ['username' => request('username')]) }}">Profile</a>
        </li>
      </ul>

      <a href="{{ route('logout') }}" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>
