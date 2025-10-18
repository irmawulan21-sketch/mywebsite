<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UD. Yadnya Sesa Upkara</title>
    <link rel="icon" href="{{ asset('image/Logo.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Font Awesome --}}
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />

    <style>
        /* === RESET & GLOBAL === */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fffaf2;
            color: #3b2f26;
            line-height: 1.7;
            padding-top: 90px;
        }

        a {
            text-decoration: none;
            transition: 0.3s;
        }

        /* === NAVBAR === */
        header.navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: #1b1b1b;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 80px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            z-index: 1000;
            transition: top 0.4s ease;
        }

        .navbar img {
            height: 55px;
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav li {
            margin-left: 35px;
        }

        nav a {
            color: #f1e3b2;
            font-weight: 600;
            font-size: 16px;
        }

        nav a:hover {
            color: #25D366;
        }

        /* === TENTANG KAMI === */
        .tentang {
            background-color: #fff;
            padding: 100px 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 60px;
        }

        .tentang img {
            width: 45%;
            border-radius: 16px;
            box-shadow: 0 6px 25px rgba(0,0,0,0.15);
        }

        .tentang-text {
            width: 50%;
        }

        .tentang-text h2 {
            color: #1b1b1b;
            font-size: 36px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .tentang-text p {
            color: #4b3b2f;
            margin-bottom: 20px;
            font-size: 16px;
        }

        .tentang-text .highlight {
            color: #d6b464;
            font-weight: 600;
        }

        /* === FOOTER === */
        footer {
            background-color: #2b1f15;
            color: #fff;
            padding: 70px 80px 30px;
            margin-top: 80px;
        }

        .footer-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 50px;
        }

        .footer-left img {
            height: 70px;
            margin-bottom: 15px;
        }

        .footer-left p {
            font-size: 14px;
            color: #ddd;
            line-height: 1.8;
        }

        .footer-contact h3,
        .footer-map h3 {
            color: #d6b464;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .footer-contact p {
            font-size: 14px;
            color: #ddd;
            margin-bottom: 8px;
        }

        .footer-contact i {
            color: #d6b464;
            margin-right: 8px;
        }

        .footer-map iframe {
            width: 100%;
            height: 180px;
            border: none;
            border-radius: 8px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 25px;
            border-top: 1px solid rgba(255,255,255,0.2);
            font-size: 13px;
            color: #ccc;
        }

        /* === FLOATING WHATSAPP === */
        .floating-btn {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background-color: #d6b464;
            color: #fff;
            font-size: 26px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
            z-index: 9999;
            transition: all 0.3s ease;
            animation: pulse 2.5s infinite;
        }

        .floating-btn:hover {
            background-color: #25D366;
            transform: scale(1.1);
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(214,180,100, 0.5); }
            50% { box-shadow: 0 0 0 15px rgba(214,180,100, 0); }
        }

        /* === RESPONSIVE === */
        @media (max-width: 900px) {
            header.navbar {
                flex-direction: column;
                padding: 15px 30px;
            }

            nav ul {
                flex-direction: column;
                align-items: center;
                margin-top: 10px;
                gap: 10px;
            }

            .tentang {
                flex-direction: column;
                text-align: center;
            }

            .tentang img, .tentang-text {
                width: 100%;
            }

            .footer-container {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    {{-- === NAVBAR === --}}
    <header class="navbar" id="navbar">
        <a href="{{ url('/') }}">
            <img src="{{ asset('image/Logo.png') }}" alt="Logo Yadnya Sesa Upkara">
        </a>
        <nav>
            <ul>
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/tentang') }}">Tentang</a></li>
                <li><a href="{{ url('/produk') }}">Produk</a></li>
                <li><a href="{{ url('/login') }}">Login</a></li>
            </ul>
        </nav>
    </header>

   
    {{-- === ISI KONTEN (produk dll) === --}}
    <main>
        @yield('content')
    </main>

    {{-- === FLOATING BUTTON WHATSAPP === --}}
    <a href="https://wa.me/6289614069030" class="floating-btn" target="_blank" title="Hubungi via WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    {{-- === FOOTER === --}}
    <footer>
        <div class="footer-container">
            <div class="footer-left">
                <img src="{{ asset('image/Logo.png') }}" alt="Logo Footer">
                <p>UD. Yadnya Sesa Upkara menyediakan banten dan sarana upakara berkualitas
                dengan dedikasi terhadap kelestarian budaya dan keindahan tradisi Bali.</p>
            </div>

            <div class="footer-contact">
                <h3>Hubungi Kami</h3>
                <p><i class="fas fa-map-marker-alt"></i>Jl. Drupadi Gang Dewi Uma, Denpasar, Bali</p>
                <p><i class="fas fa-phone"></i>+62 896-1406-9030</p>
                <p><i class="fas fa-envelope"></i>yadnyasesaupkarainfo@gmail.com</p>
            </div>

            <div class="footer-map">
                <h3>Lokasi</h3>
                <iframe src="https://www.google.com/maps?q=Denpasar%20Bali&output=embed"></iframe>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2024 - 2025 UD. Yadnya Sesa Upkara | All Rights Reserved.</p>
        </div>
    </footer>

    {{-- === SCRIPT NAVBAR SCROLL === --}}
    <script>
        let prevScroll = window.pageYOffset;
        const navbar = document.getElementById("navbar");

        window.onscroll = function() {
            let currentScroll = window.pageYOffset;
            if (prevScroll > currentScroll) {
                navbar.style.top = "0";
            } else {
                navbar.style.top = "-90px";
            }
            prevScroll = currentScroll;
        };
    </script>
</body>
</html>
