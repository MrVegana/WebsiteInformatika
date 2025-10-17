<!-- Place your navbar/header here --> <div id="header">
      <div id="logo">
        <div id="logo_text">
          <!-- class="logo_colour", allows you to change the colour of the text -->
          <h1><a href="index.html">black<span class="logo_colour">&amp;white</span></a></h1>
          <h2>Black &amp; White Website Template.</h2>
        </div>
      </div>
      <div id="menubar">
        <ul id="menu" class="nav">
  <li><a href="{{ route('beranda') }}"    class="{{ request()->routeIs('beranda') ? 'active' : '' }}">BERANDA</a></li>
  <li><a href="{{ route('profil') }}"     class="{{ request()->routeIs('profil') ? 'active' : '' }}">PROFIL</a></li>
  <li><a href="{{ route('mahasiswa') }}"  class="{{ request()->routeIs('mahasiswa') ? 'active' : '' }}">MAHASISWA</a></li>
  <li><a href="{{ route('pendidikan') }}" class="{{ request()->routeIs('pendidikan') ? 'active' : '' }}">PENDIDIKAN</a></li>
  <li><a href="{{ route('riset') }}"      class="{{ request()->routeIs('riset') ? 'active' : '' }}">RISET</a></li>
  <li><a href="{{ route('lainnya') }}"    class="{{ request()->routeIs('lainnya') ? 'active' : '' }}">LAINNYA</a></li>
</ul>

      </div>
    </div>