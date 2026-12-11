
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Panel') | Softmech Solutions</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('admin/css/dashboard.css') }}">

    @stack('styles')
</head>

<body>

    @include('admin.partials.sidebar')

    <main class="main">

        @include('admin.partials.header')

        <section class="content">
            @yield('content')
        </section>

        @include('admin.partials.footer')

    </main>

   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('admin/js/dashboard.js') }}"></script>

    @stack('scripts')

</body>
</html>
