<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apa itu Laravel?</title>

    <link rel="stylesheet" href="{{ asset('css/laravel.css') }}">
</head>

<body>
    <header>
        <h1>Apa itu Laravel?</h1>
        <a href="{{ url('/home') }}" class="btn {{ Request::is('home') ? 'active' : '' }}">Home</a>
        <a href="{{ url('/laravel') }}" class="btn {{ Request::is('laravel') ? 'active' : '' }}">Laravel</a>
    </header>

    <div class="container">
        <div class="image-section">
            <img src="https://laravel.com/img/logomark.min.svg" alt="Laravel Logo">
        </div>

        <p>Laravel adalah <b>framework aplikasi web berbasis PHP</b> yang dirancang untuk mempermudah developer membangun aplikasi modern.</p>

        <h2>Fitur Utama Laravel</h2>
        <ul>
            <li><b>MVC (Model-View-Controller)</b> — membuat kode lebih rapi dan terstruktur</li>
            <li><b>Sintaks elegan & ekspresif</b> — mudah dibaca dan dipelihara</li>
            <li><b>Routing sederhana</b> — memetakan URL ke fungsi/aksi dengan mudah</li>
            <li><b>ORM Eloquent</b> — interaksi dengan database tanpa query SQL mentah</li>
            <li><b>Fitur bawaan lengkap</b> — autentikasi, session, middleware, Blade template, API, queue, dan testing</li>
            <li><b>Ekosistem luas</b> — banyak package tersedia untuk berbagai kebutuhan</li>
            <li><b>Komunitas besar</b> — dokumentasi dan dukungan komunitas melimpah</li>
        </ul>

        <p>Singkatnya, <span class="highlight">Laravel</span> adalah alat bantu yang mempercepat dan mempermudah pembuatan aplikasi web dengan PHP, sehingga hasilnya lebih rapi, aman, dan modern.</p>
    </div>

    <script src="{{ asset('js/laravel.js') }}"></script>

    <footer>
        &copy; 2025 Belajar Laravel | Shifa Fanisatuz Zahra
    </footer>
</body>

</html>