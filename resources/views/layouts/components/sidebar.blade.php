<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="{{ route('dashboard') }}" class="app-brand-link">
      <span class="app-brand-logo demo">
        <svg width="25" viewBox="0 0 25 42" version="1.1" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <path d="M13.7918663,0.358365126 L3.39788168,7.44174259 C0.566865006,9.69408886 -0.379795268,12.4788597 0.557900856,15.7960551 C0.68998853,16.2305145 1.09562888,17.7872135 3.12357076,19.2293357 C3.8146334,19.7207684 5.32369333,20.3834223 7.65075054,21.2172976 L7.59773219,21.2525164 L2.63468769,24.5493413 C0.445452254,26.3002124 0.0884951797,28.5083815 1.56381646,31.1738486 C2.83770406,32.8170431 5.20850219,33.2640127 7.09180128,32.5391577 C8.347334,32.0559211 11.4559176,30.0011079 16.4175519,26.3747182 C18.0338572,24.4997857 18.6973423,22.4544883 18.4080071,20.2388261 C17.963753,17.5346866 16.1776345,15.5799961 13.04965₁₆₄₇₅₄₆ L₁₀₉₁₉₄₉₃₆₁₃₄₇₁₅₈₁₉ L₁₈₆₁₉₂₀₅₄₀₂₀₂₂₂₂₂₂₂₂₂₂₂₂₂₂₂₂₂₂₂₂₂₂₂₂₂²²²²²²²²²²²²²²²²²²²²²²²²²²²
          <g id="g-app-brand" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
            <g id="Brand-Logo" transform="translate(-27.000000, -15.000000)">
              <g id="Icon" transform="translate(27.000000, 15.000000)">
                <g id="Mask" transform="translate(0.000000, 8.000000)">
                  <mask id="mask-2" fill="white"><use xlink:href="#path-1"></use></mask>
                  <use fill="#696cff" xlink:href="#path-1"></use>
                </g>
              </g>
            </g>
          </g>
        </svg>
      </span>
      <span class="app-brand-text demo menu-text fw-bolder ms-2 text-uppercase">Sneat</span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <li class="menu-item {{ Request::is('dashboard') ? 'active' : '' }}">
      <a href="{{ route('dashboard') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div>Dashboard</div>
      </a>
    </li>

    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Master Data</span>
    </li>
    
    <li class="menu-item {{ Request::is('barang') || Request::is('barang/*') ? 'active' : '' }}">
      <a href="{{ route('barang.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-box"></i>
        <div>Data Barang</div>
      </a>
    </li>

    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Transaksi Barang</span>
    </li>

    <li class="menu-item {{ Request::is('barangmasuk') || Request::is('barangmasuk/*') ? 'active' : '' }}">
      <a href="{{ route('barangmasuk.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-log-in-circle"></i>
        <div>Barang Masuk</div>
      </a>
    </li>

    <li class="menu-item {{ Request::is('barangkeluar') || Request::is('barangkeluar/*') ? 'active' : '' }}">
      <a href="{{ route('barangkeluar.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-log-out-circle"></i>
        <div>Barang Keluar</div>
      </a>
    </li>

    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Peminjaman</span>
    </li>

    <li class="menu-item {{ Request::is('peminjaman*') ? 'active' : '' }}">
      <a href="{{ route('peminjaman.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-transfer"></i>
        <div>Peminjaman</div>
      </a>
    </li>

    <li class="menu-item {{ Request::is('pengembalian*') ? 'active' : '' }}">
      <a href="{{ url('/pengembalian') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-undo"></i>
        <div>Pengembalian</div>
      </a>
    </li>
  </ul>
</aside>w