<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Plantae</title>

    <link href="{{ asset('css/styledashboard.css') }}" rel="stylesheet">
</head>

<body>

<div class="dashboard-layout">

    @include('dashboard.sidebar')

    <main class="main-content">
        @yield('content')
    </main>

</div>
<script>
document.getElementById("btnLogout").addEventListener("click", function (e) {
    e.preventDefault(); // evita que vaya a otra página de inmediato

    // Borrar datos almacenados
    localStorage.removeItem("user");

    // Redirigir a la página de inicio (ruta Laravel)
    window.location.href = "{{ route('index') }}";
});
</script>

</body>

</html>
