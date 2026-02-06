<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Sign in - {{ config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Volt CSS -->
    <link type="text/css" href="{{ asset('back/css/volt.css') }}" rel="stylesheet">

    <!-- FontAwesome (if needed, usually managed via app.css/js but Volt might use it) -->
    <link type="text/css" href="{{ asset('back/vendor/@fortawesome/fontawesome-free/css/all.min.css') }}"
        rel="stylesheet">
</head>

<body>

    <main>
        <!-- Section -->
        <section class="vh-lg-100 mt-5 mt-lg-0 bg-soft d-flex align-items-center">
            <div class="container">
                {{ $slot }}
            </div>
        </section>
    </main>

    <!-- Core -->
    <script src="{{ asset('back/vendor/@popperjs/core/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('back/vendor/bootstrap/dist/js/bootstrap.min.js') }}"></script>

    <!-- Volt JS -->
    <script src="{{ asset('back/assets/js/volt.js') }}"></script>

</body>

</html>
