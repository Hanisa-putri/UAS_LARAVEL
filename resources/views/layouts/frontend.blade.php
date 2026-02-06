<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $seo->meta_title ?? 'Kuliner Karo' }}</title>
    <meta name="description" content="{{ $seo->meta_description ?? '' }}">
    <meta name="keywords" content="{{ $seo->meta_keywords ?? '' }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5efe6;
            color: #3b2f2f;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #7b2c2c, #b23a3a);
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
        }

        .nav-link {
            color: #fff !important;
            margin-left: 18px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #ffe600 !important;
            transform: translateY(-2px);
        }

        /* Hero */
        .hero {
            background:
                linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
                url('https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=1600&q=80')
                center/cover no-repeat;
            color: #fff;
            padding: 140px 0 160px;
            text-align: center;
        }

        .hero h1 {
            font-size: 3.2rem;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 2px 4px 15px rgba(0,0,0,0.6);
        }

        .hero p {
            font-size: 1.25rem;
            max-width: 700px;
            margin: auto;
            text-shadow: 1px 3px 10px rgba(0,0,0,0.6);
        }

        /* Content Wrapper */
        .content-wrapper {
            margin-top: -90px;
            background: #fffaf5;
            border-radius: 28px;
            padding: 70px;
            box-shadow: 0 20px 50px rgba(123, 44, 44, 0.25);
        }

        /* Article Card */
        .card-article {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card-article:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 35px rgba(0,0,0,0.25);
        }

        /* Footer */
        footer {
            background: linear-gradient(90deg, #7b2c2c, #b23a3a);
            color: #fff;
            padding: 50px 0;
            margin-top: 100px;
        }

        footer a {
            color: #ffecec;
            text-decoration: none;
            transition: 0.3s;
        }

        footer a:hover {
            color: #ffe600;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">🍽️ Pesona Kuliner Karo</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('articles.index') }}">Articles</a></li>
                <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('contact') }}">Contact</a></li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-warning rounded-pill px-4 fw-semibold" href="/admin">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <h1>Pesona Kuliner Karo</h1>
        <p>
            Jelajahi kekayaan cita rasa tradisional Karo — autentik, bersejarah, dan penuh makna budaya
        </p>
    </div>
</section>

<!-- Content -->
<div class="container">
    <div class="content-wrapper">
        @yield('content')
    </div>
</div>

<!-- Footer -->
<footer class="text-center">
    <div class="container">
        <p>📧 Email: <a href="mailto:kulinerkaro@gmail.com">kulinerkaro@gmail.com</a></p>
        <p>📞 WhatsApp: <a href="https://wa.me/6282115505103" target="_blank">0821-1550-5103</a></p>
        <p class="mb-0">© {{ date('Y') }} <strong>Kuliner Khas Karo</strong> • Cita Rasa Nusantara</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
