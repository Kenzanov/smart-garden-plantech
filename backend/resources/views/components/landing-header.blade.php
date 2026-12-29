<!-- header -->
<header>
  <div class="wrap head-in">
    <a class="brand" href="{{ route('home') }}" aria-label="Plantech — kembali ke atas">
      <span class="logo-tile">P</span>
      <span><b>plantech</b><small>SMART GARDEN</small></span>
    </a>
    <nav class="main" aria-label="Navigasi utama">
      <a href="{{ route('home') }}#game">Game</a>
      <a href="{{ route('home') }}#fitur">Fitur</a>
      <a href="{{ route('home') }}#cara-kerja">Cara Kerja</a>
      <a href="{{ route('home') }}#tentang">Tentang</a>
    </nav>
    <div class="head-actions">
      @auth
        <span class="user-chip"><i></i>{{ Auth::user()->nama }}</span>
        <a class="btn primary small" href="{{ Auth::user()->isAdmin() ? route('admin.kelola') : route('dashboard') }}">Ke Dashboard</a>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button class="btn ghost small" type="submit" id="logoutBtn">Keluar</button>
        </form>
      @endauth
      @guest
        <a class="btn ghost small" href="{{ route('login') }}">Masuk</a>
        <a class="btn primary small" href="{{ route('register') }}">Daftar</a>
      @endguest
    </div>
  </div>
</header>
