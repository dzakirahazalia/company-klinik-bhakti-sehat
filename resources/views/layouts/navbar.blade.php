<style>
    .site-navbar {
        background: #ffffff;
        padding: 16px 5%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 3px 15px rgba(0,0,0,0.06);
    }

    .site-brand {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .site-logo {
        width: 60px;
        height: 60px;
        object-fit: contain;
    }

    .site-brand h2 {
        color: #146c43;
        font-size: 21px;
    }

    .site-brand p {
        color: #718078;
        font-size: 13px;
    }

    .site-menu {
        display: flex;
        align-items: center;
        gap: 25px;
        flex-wrap: wrap;
    }

    .site-menu a {
        color: #34443a;
        text-decoration: none;
        font-weight: bold;
        font-size: 14px;
        transition: 0.3s;
    }

    .site-menu a:hover,
    .site-menu a.active {
        color: #198754;
    }

    @media (max-width: 700px) {
        .site-navbar {
            flex-direction: column;
            align-items: flex-start;
        }

        .site-menu {
            gap: 18px;
        }
    }
</style>

<header class="site-navbar">

    <div class="site-brand">
        <img src="{{ asset('images/logo.jpg') }}"
             alt="Logo Klinik"
             class="site-logo">

        <div>
            <h2>Klinik Bhakti Sehat Persada</h2>
            <p>Pelayanan Kesehatan Terpercaya</p>
        </div>
    </div>

    <nav class="site-menu">

        <a href="{{ url('/') }}"
           class="{{ request()->is('/') ? 'active' : '' }}">
            Home
        </a>

        <a href="{{ url('/profile') }}"
           class="{{ request()->is('profile') ? 'active' : '' }}">
            Profile
        </a>

        <a href="{{ url('/pelayanan') }}"
           class="{{ request()->is('pelayanan*') ? 'active' : '' }}">
            Pelayanan
        </a>

        <a href="{{ url('/about') }}"
           class="{{ request()->is('about') ? 'active' : '' }}">
            About
        </a>

<a href="{{ url('/artikel') }}"
   class="{{ request()->is('artikel*') ? 'active' : '' }}">
    Artikel
</a>

        <a href="{{ url('/login') }}">
            Admin
        </a>

    </nav>

</header>
