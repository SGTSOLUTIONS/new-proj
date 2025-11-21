<header class="header-center-home header-default header-sticky">
  <nav class="nav navbar navbar-expand-xl navbar-light iq-navbar py-xl-0">
    <div class="container-fluid navbar-inner">
      <div class="d-flex align-items-center justify-content-between w-100 landing-header">
        
        <!-- Logo -->
        <div class="d-flex align-items-center gap-2">
          <div class="logo-default">
            <a class="navbar-brand me-0" href="./index.html">
              <img class="img-fluid logo" src="images/logo.png" loading="lazy" alt="streamit">
            </a>
          </div>
        </div>

        <!-- Main Menu -->
        <nav id="navbar_main" class="offcanvas mobile-offcanvas nav navbar navbar-expand-xl horizontal-nav py-xl-0 w-100">
          <div class="container-fluid p-lg-0">
            <ul class="navbar-nav iq-nav-menu list-unstyled" id="header-menu">
              <li class="nav-item"><a class="nav-link" href="./index.html">Home</a></li>
              <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
              <li class="nav-item"><a class="nav-link" href="./pages.html">Pages</a></li>
              <li class="nav-item"><a class="nav-link" href="./blog.html">Blog</a></li>
              <li class="nav-item"><a class="nav-link" href="./shop.html">Shop</a></li>
            </ul>
          </div>
        </nav>

        <!-- Right Side -->
        <div class="d-flex align-items-center gap-2">

          <!-- Search -->
          <div class="search-box">
            <a href="#" class="nav-link p-0" id="search-drop" data-bs-toggle="dropdown">
              <i class="ph ph-magnifying-glass"></i>
            </a>
            <ul class="dropdown-menu p-0 dropdown-search" style="width: 20rem;">
              <li>
                <div class="form-group input-group mb-0">
                  <input type="text" class="form-control border-0" placeholder="Search...">
                  <button type="submit" class="search-submit">
                    <i class="ph ph-magnifying-glass"></i>
                  </button>
                </div>
              </li>
            </ul>
          </div>

          <!-- Shopping Cart -->
          <!-- <a class="nav-link shoping-cart-button" href="#" data-bs-toggle="offcanvas" data-bs-target="#shoping-cart-toggle">
            <i class="ph ph-bag"></i>
            <span class="bg-primary text-white shopping-badge">1</span>
          </a> -->

          <!-- User Avatar -->
          <!-- <div class="nav-item dropdown">
            <a class="nav-link d-flex align-items-center p-0" href="#" data-bs-toggle="dropdown">
              <img src="images/user6.jpg" alt="user" class="img-fluid rounded-circle" width="35">
            </a>
            <div class="dropdown-menu dropdown-menu-end rounded-3">
              <ul class="list-unstyled m-0 p-3">
                <li><a href="./profile.html" class="d-flex align-items-center gap-2"><i class="ph ph-user"></i> Profile</a></li>
                <li><a href="./watchlist.html" class="d-flex align-items-center gap-2"><i class="ph ph-plus"></i> Watch List</a></li>
                <li><a href="./playlist.html" class="d-flex align-items-center gap-2"><i class="ph ph-playlist"></i> Playlist</a></li>
                <li><a href="./login.html" class="d-flex align-items-center gap-2"><i class="ph ph-sign-out"></i> Logout</a></li>
              </ul>
            </div>
          </div> -->

          <!-- Mobile Toggle -->
          <!-- <button class="navbar-toggler d-block d-xl-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbar_main">
            <i class="ph ph-list"></i>
          </button> -->

        </div>

      </div>
    </div>
  </nav>
</header>

<!-- Shopping Cart -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="shoping-cart-toggle">
  <div class="offcanvas-header">
    <h5>Shopping cart (<span class="streamit-cart-count">1</span>)</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="list-unstyled mb-0">
      <li class="d-flex align-items-start gap-3 mb-3">
        <img src="images/01.webp" class="img-fluid" width="60" alt="Product">
        <div class="flex-grow-1">
          <div class="d-flex justify-content-between">
            <h6>Bag Pack</h6>
            <a href="#"><i class="ph ph-trash text-primary"></i></a>
          </div>
          <span>₹11.05</span>
        </div>
      </li>
    </ul>
    <div class="mt-3 d-flex justify-content-between">
      <strong>Subtotal:</strong>
      <span>₹11.05</span>
    </div>
    <div class="mt-3">
      <a href="./shop/checkout.html" class="btn btn-primary w-100 mb-2">Checkout</a>
      <a href="./shop/cart.html" class="btn btn-secondary w-100">View Cart</a>
    </div>
  </div>
</div>
