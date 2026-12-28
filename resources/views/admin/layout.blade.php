
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TanzaniaStay Admin</title>

    <!-- Dashboard CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin/layout.css') }}">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>
<div class="main">

<div class="column1">
<aside>
    <div class="brand">
        <img src="" >
        <h2>TanzaniaStay</h2>
    </div>

    <div class="menu-heading">
    <h4>MAIN MENU</h4>
    <button type="button" id="toggleSidebar"><i class="fa-solid fa-chevron-left"></i></button>
</div>

    <nav>
        <a href="{{route('admin.dashboard')}}" class="active">   <i class="fa-solid fa-border-all"></i> <span>Dashboard</span></a> 
        <a href="#"><i class="fa-solid fa-house"></i> <span>Manage Welcome Page</span></a>
        <a href="#"> <i class="fa-solid fa-hotel"></i> <span>Manage Hotel</span></a>
        <a href="#"> <i class="fa-solid fa-bed"></i> <span>Manage GuestHouses</span></a>
        <a href="{{route('lodge')}}" class="active"> <i class="fa-solid fa-couch"></i> <span>Manage Lodges</span></a>
        <a href="#"> <i class="fa-solid fa-utensils"></i> <span>Manage FoodPoint</span></a>
        <a href="#"> <i class="fa-solid fa-users"></i> <span>Manage Users</span></a>
        <a href="#"> <i class="fa-solid fa-gear"></i> <span>Setting</span></a>
        <form action="{{ route('logout') }}" method="POST">
    @csrf

    <button type="submit" class="logout-btn">
        <i class="fa-solid fa-sign-out-alt"></i>
        <span>Logout</span>
    </button>
</form>
    </nav> 
</aside>  
</div>

<main class="column2">
    <header class="page-header">

    <!-- Page Title -->
    <h1>@yield('page-title', 'Dashboard')</h1>

    <!-- Header Actions -->
    <div class="header-actions">

        <!-- Search -->
        <button type="button" aria-label="Search">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>

        <!-- Language -->
<div class="language">
    <button type="button" id="languageToggle">
        <i class="fa-solid fa-globe"></i>
        <span>EN</span>
        <i class="fa-solid fa-chevron-down"></i>
    </button>

    <!-- Language Menu -->
    <div class="language-menu" id="languageMenu">
        <button type="button" data-lang="en">English</button>
        <button type="button" data-lang="sw">Kiswahili</button>
    </div>
</div>

        <!-- Notifications -->
        <button type="button" class="notification-btn" aria-label="Notifications">
            <i class="fa-solid fa-bell"></i><span class="notification-badge">3</span>
        </button>

        <!-- Theme -->
        <button type="button" id="themeToggle"
                aria-label="Change theme">
            <i class="fa-solid fa-moon"></i>
        </button>

        <!-- Admin Profile -->
        <div class="admin-profile">

            <img src="#" alt="Admin">

            <div class="admin-info">
                <h4>Admin</h4>
                <span>Administrator</span>
            </div>

            <button type="button" aria-label="Profile menu">
                <i class="fa-solid fa-chevron-down"></i>
            </button>

        </div>

    </div>

</header>


        @yield('content')
</main>


</div>



<!-- GENERAL FOOTER -->
   <footer class="admin-footer">
    <p>
        &copy; {{ date('Y') }} TanzaniaStay. All Rights Reserved.
        <span class="developed-by">
            Developed by TanzaniaStay Team.
        </span>
    </p>
</footer>

<script src="{{ asset('js/admin/layout.js') }}"></script>

</body>
</html>
