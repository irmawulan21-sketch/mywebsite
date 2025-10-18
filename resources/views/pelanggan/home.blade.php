@extends('layout.app')

@section('content')
<!-- Slider -->
<div class="hero-slider">
    <div id="slider">
        <img src="{{ asset('image/slide1.jpg') }}" alt="">
        <img src="{{ asset('image/slide2.jpg') }}" alt="">
    </div>

    <div class="hero-text">
        <h1>UD. YADNYA SESA UPKARA</h1>
        <p>Menyediakan Banten dan Sarana Upakara Berkualitas</p>
        <a href="/produk">Lihat Produk</a>
    </div>
</div>

<script>
    let currentIndex = 0;
    const slides = document.querySelectorAll('#slider img');
    const totalSlides = slides.length;

    setInterval(() => {
        currentIndex = (currentIndex + 1) % totalSlides;
        document.getElementById('slider').style.transform = `translateY(-${currentIndex * 100}vh)`;
    }, 4000);
</script>

<style>
    /* Hilangkan margin dan padding bawaan */
    body, html {
        margin: 0;
        padding: 0;
        width: 100%;
        height: 100%;
    }

    /* Pastikan slider menempel penuh di atas */
    .hero-slider {
        position: relative;
        width: 100vw; /* full width viewport */
        height: 100vh; /* full height viewport */
        overflow: hidden;
        margin: 0;
        padding: 0;
    }

    .hero-slider #slider {
        display: flex;
        flex-direction: column; /* vertical */
        transition: transform 1s ease;
    }

    .hero-slider img {
        width: 100vw;
        height: 100vh;
        object-fit: cover;
        display: block;
    }

    .hero-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: white;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    }

    .hero-text h1 {
        font-size: 3rem;
        font-weight: bold;
        margin: 0;
    }

    .hero-text p {
        font-size: 1.3rem;
        margin: 10px 0 20px;
    }

    .hero-text a {
        background: #ffcc00;
        color: black;
        padding: 12px 28px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s;
    }

    .hero-text a:hover {
        background: #e6b800;
    }
</style>

<h2 style="text-align:center; margin-top: 40px;">Produk Unggulan</h2>
<div style="display:flex; justify-content:center; gap:20px; flex-wrap:wrap; margin-top:20px;">
    <div style="border:1px solid #ccc; border-radius:10px; width:250px; text-align:center; padding:15px;">
        <img src="{{ asset('image/banten1.jpg') }}" width="200">
        <h3>Banten Mekalan - kalan </h3>
        <p>Rp 10.000</p>
        <a href="/produk/1"><button>Pesan</button></a>
    </div>
    <div style="border:1px solid #ccc; border-radius:10px; width:250px; text-align:center; padding:15px;">
        <img src="{{ asset('image/banten2.jpg') }}" width="200">
        <h3>Banten Pejati</h3>
        <p>Rp 75.000</p>
        <a href="/produk/2"><button>Pesan</button></a>
    </div>
    <div style="border:1px solid #ccc; border-radius:10px; width:250px; text-align:center; padding:15px;">
        <img src="{{ asset('image/banten3.jpg') }}" width="200">
        <h3>Banten Daksina</h3>
        <p>Rp 50.000</p>
        <a href="/produk/3"><button>Pesan</button></a>
    </div>
</div>
@endsection
