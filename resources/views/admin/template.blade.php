0<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Admin Klinik</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6f7;
            color: #333;
        }

        /* SIDEBAR */

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #176b45;
            position: fixed;
            left: 0;
            top: 0;
            color: white;
            display: flex;
            flex-direction: column;
        }

        .sidebar h2 {
            text-align: center;
            padding: 25px 10px;
            border-bottom: 1px solid rgba(255,255,255,0.3);
            font-size: 21px;
        }

        .sidebar nav {
            padding: 15px;
        }

        .sidebar nav a {
            display: block;
            padding: 13px 15px;
            color: white;
            text-decoration: none;
            margin-bottom: 5px;
            border-radius: 4px;
            transition: 0.2s;
        }

        .sidebar nav a:hover,
        .sidebar nav a.active {
            background: #21865b;
        }

        /* LOGOUT */

        .logout {
            position: static;
            width: 100%;
            padding: 18px;
            border-top: 1px solid rgba(255,255,255,0.3);
        }

        .logout button {
            width: 100%;
            padding: 12px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s;
        }

        .logout button:hover {
            background: #bb2d3b;
        }

        /* BAGIAN UTAMA */

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .header {
            background: white;
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.08);
        }

        .header h3 {
            color: #176b45;
        }

        .content {
            padding: 30px;
        }

        .content h2 {
            margin-bottom: 12px;
        }

        /* DASHBOARD */

        .cards {
            display: flex;
            gap: 20px;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 22px;
            flex: 1;
            border-radius: 5px;
            border: 1px solid #e5e5e5;
        }

        .card p {
            color: #777;
            margin-bottom: 12px;
        }

        .card h3 {
            color: #176b45;
            font-size: 28px;
        }

        /* RESPONSIVE */

        @media(max-width: 700px) {

            .sidebar {
                width: 180px;
            }

            .main {
                margin-left: 180px;
            }

            .cards {
                flex-direction: column;
            }

            .content {
                padding: 18px;
            }
        }

    </style>
</head>

<body>

    {{-- SIDEBAR ADMIN --}}

    <div class="sidebar">

        <h2>Admin Panel</h2>

        <nav>

            {{-- DASHBOARD --}}
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            {{-- DATA PELAYANAN --}}
            <a href="{{ url('/admin/pelayanan') }}"
               class="{{ request()->is('admin/pelayanan*') ? 'active' : '' }}">
                Data Pelayanan
            </a>

            {{-- PROFIL KLINIK --}}
            <a href="{{ url('/admin/profil') }}"
               class="{{ request()->is('admin/profil*') ? 'active' : '' }}">
                Profil Klinik
            </a>

            {{-- ARTIKEL / BERITA --}}
            <a href="{{ route('admin.artikels.index') }}"
               class="{{ request()->routeIs('admin.artikels.*') ? 'active' : '' }}">
                Kelola Artikel / Berita
            </a>

        </nav>

        {{-- LOGOUT ADMIN --}}

        <div class="logout">

            <form action="{{ route('admin.logout') }}" method="POST">

                @csrf

                <button type="submit">
                    Logout
                </button>

            </form>

        </div>

    </div>

    {{-- BAGIAN UTAMA --}}

    <div class="main">

        {{-- HEADER --}}

        <div class="header">

            <h3>@yield('title')</h3>

            <span>Halo, Admin!</span>

        </div>

        {{-- CONTENT --}}

        <div class="content">

            @yield('content')

        </div>

    </div>

</body>
</html>
