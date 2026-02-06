<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f5efe6;
            font-family: 'Poppins', sans-serif;
            color: #3b2f2f;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #7b2c2c, #b23a3a);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 1px;
        }

        .navbar .nav-link {
            color: #fff !important;
            margin-left: 15px;
            transition: 0.3s;
        }

        .navbar .nav-link:hover {
            color: #ffe600 !important;
        }

        /* Article Layout */
        .article-detail {
            margin: 80px auto;
            max-width: 900px;
        }

        .article-content {
            background: #fffaf5;
            padding: 70px;
            border-radius: 28px;
            box-shadow: 0 20px 55px rgba(123, 44, 44, 0.25);
        }

        /* Judul Artikel */
        .article-content h1,
        .article-content h2 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            margin-bottom: 25px;
        }

        /* Paragraf Artikel */
        .article-content p {
            font-size: 1.05rem;
            line-height: 1.9;
            margin-bottom: 22px;
        }

        /* Gambar Artikel */
        .article-content img {
            width: 100%;
            aspect-ratio: 16 / 9;
            object-fit: cover;
            border-radius: 20px;
            margin: 35px 0;
            box-shadow: 0 14px 35px rgba(123, 44, 44, 0.3);
        }

        /* Button */
        .btn-back {
            background: linear-gradient(90deg, #7b2c2c, #b23a3a);
            border: none;
            color: #fff;
            padding: 12px 30px;
            border-radius: 50px;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: linear-gradient(90deg, #5a1f1f, #912d2d);
            transform: translateY(-2px);
        }

        /* Footer */
        footer {
            background: linear-gradient(90deg, #7b2c2c, #b23a3a);
            color: #fff;
            padding: 45px 0;
            text-align: center;
            margin-top: 100px;
        }

        footer a {
            color: #ffe600;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .article-content {
                padding: 40px 30px;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">🍽️ Pesona Kuliner Karo</a>
    </div>
</nav>

<!-- Content -->
<div class="article-detail">
    <div class="article-content">
        @yield('content')
        
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <p>📧 Email: <a href="mailto:kulinerkaro@gmail.com">kulinerkaro@gmail.com</a></p>
        <p>📞 WhatsApp: <a href="https://wa.me/6282115505103" target="_blank">0821-1550-5103</a></p>
        <p class="mb-0">© {{ date('Y') }} Kuliner Khas Karo • Pesona Rasa Nusantara</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
