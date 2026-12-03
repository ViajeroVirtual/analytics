<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Apex Cutlery: cuchillos tácticos, navajas EDC y machetes de supervivencia con garantía de por vida.">
    <title>@hasSection('title')@yield('title') | @endif APEX CUTLERY · Cuchillos y Supervivencia</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@500&family=Montserrat:wght@600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body class="bg-texture font-sans antialiased overflow-x-hidden flex flex-col min-h-screen">

    @include('partials.navbar')

    @include('partials.flash')

    <main class="flex-grow pt-20 content-layer">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
