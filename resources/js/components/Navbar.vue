<template>
<nav class="navbar navbar-expand-lg custom-nav">
  <div class="container">
    <a class="navbar-brand" href="/">E-Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="/">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/products">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/contacts">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/about">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" title="Login require" aria-disabled="true" href="#">Cart</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn search" type="submit">Search</button>
      </form>
      <ul class="navbar-nav ms-3 mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="#">Login</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
</template>

<style>
.custom-nav {
  background: #252326;
  color: white;
}

.navbar-brand {
  color: #f36476;
  font-weight: bold;
}

.nav-link {
  color: white;
}

.nav-link:hover {
  color: #f36476;
}

.nav-link:focus {
  color: #f36476;
}

.search {
  color: #ffffff;
  border: 1px solid #ffffff;
}

.search:hover {
  color: #f36476;
  border: 1px solid #f36476;
}
</style>
