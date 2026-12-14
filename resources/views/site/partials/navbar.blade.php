<header class="">
  <nav class="navbar navbar-expand-lg fixed-top" style="background-color: white;">
    <div class="container">

      <a class="navbar-brand" href="{{ route('home') }}">
        <h2>Sixteen <em>Clothing</em></h2>
      </a>

      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarResponsive">

        <ul class="navbar-nav ml-auto">
          <x-nav-link route="home" lable="Home" />
          <x-nav-link route="products" lable=" Products" />
          <x-nav-link route="about" lable="About" />
          <x-nav-link route="contact" lable="Contact" />
          <x-nav-link route="cart.index" lable="Cart" />
          @guest
          <x-nav-link route="register.show" lable="Register" />
          <x-nav-link route="login.show" lable="Login" />
          @endguest
          @auth
          <x-nav-link route="logout" lable="Logut" method="post" />
          @endauth
        </ul>

        <form class="form-inline my-2 my-lg-0 mx-lg-3" role="search" method="get" action="{{ route('products') }}">
          <div class="input-group">
            <input class="form-control" name="Search" type="search" placeholder="Search"
              aria-label="Search" value="{{ Request()->Search }}" onchange="this.form.submit">
          </div>
      </div>
      </form>
    </div>
    </div>
  </nav>
</header>