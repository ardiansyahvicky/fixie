<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile — FIXIE</title>
  <link rel="stylesheet" href="{{ asset('css/dasboar.css') }}">
</head>
<body>
  <header class="app-header">Profile</header>
  <main class="container">
    <p class="muted">Sign in to manage your orders, addresses and account settings.</p>
  </main>
  <nav class="bottom-nav" role="navigation" aria-label="Main navigation">
    <a class="{{ Request::is('dasboar') ? 'nav-item active' : 'nav-item' }}" href="{{ url('/dasboar') }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3 12h18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
      <span>Home</span>
    </a>
    <a class="{{ Request::is('shop') ? 'nav-item active' : 'nav-item' }}" href="{{ url('/shop') }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M3 6h18v13H3z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
      <span>Shop</span>
    </a>
    <a class="{{ Request::is('bag') ? 'nav-item active' : 'nav-item' }}" href="{{ url('/bag') }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M6 7l1 11h10l1-11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
      <span>Bag</span>
    </a>
    <a class="{{ Request::is('favorites') ? 'nav-item active' : 'nav-item' }}" href="{{ url('/favorites') }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-4.35-9-7.5C1 10 4 6 8 6c2.18 0 3.5 1.5 4 2.5.5-1 1.82-2.5 4-2.5 4 0 7 4 5 7.5-2 3.15-9 7.5-9 7.5z" stroke="currentColor" stroke-width="1"/></svg>
      <span>Fav</span>
    </a>
    <a class="{{ Request::is('profile') ? 'nav-item active' : 'nav-item' }}" href="{{ url('/profile') }}">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 20a8 8 0 0 1 16 0" stroke="currentColor" stroke-width="1.2"/></svg>
      <span>Profile</span>
    </a>
  </nav>
</body>
</html>
