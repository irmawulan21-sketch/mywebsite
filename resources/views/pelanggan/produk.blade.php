@extends('layout.app')

@section('content')
<h2 style="text-align:center;">Daftar Produk</h2>
<div style="display:flex; justify-content:center; flex-wrap:wrap; gap:20px; margin-top:20px;">
    @for ($i = 1; $i <= 6; $i++)
        <div style="border:1px solid #ccc; border-radius:10px; width:250px; text-align:center; padding:15px;">
            <img src="{{ asset('image/banten' . $i . '.jpg') }}" width="200">
            <h3>Banten {{ $i }}</h3>
            <p>Rp {{ $i * 10000 }}</p>
            <a href="#"><button>Pesan</button></a>
        </div>
    @endfor
</div>
@endsection
