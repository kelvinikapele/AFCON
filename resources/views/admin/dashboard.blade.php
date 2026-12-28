
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TanzaniaStay Admin</title>

    <!-- Dashboard CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

@extends('admin.layout')

@section('page-title', 'Dashboard')
@section('content')

    <!-- DASHBOARD CONTENT -->
    <section class="dashboard-content">

        <h2>Overview</h2>

        <!-- STATISTICS -->
        <div class="stats-container">

            <div class="stat-card">
                <p>Total Hotels</p>
                <h1>25</h1>
            </div>

            <div class="stat-card">
                <p>Total Lodges</p>
                <h1>18</h1>
            </div>

            <div class="stat-card">
                <p>Guesthouses</p>
                <h1>32</h1>
            </div>

            <div class="stat-card">
                <p>Total Users</p>
                <h1>158</h1>
            </div>

        </div>

        <!-- WELCOME CARD -->
        <div class="welcome-card">

            <h2>Welcome to TanzaniaStay!</h2>

            <p>
                Manage your hotels, lodges, guesthouses,
                homepage slides and users from one place.
            </p>

        </div>

    </section>

@endsection



<!-- Dashboard JavaScript -->
<script src="{{ asset('js/admin/dashboard.js') }}"></script>

</body>
</html>
