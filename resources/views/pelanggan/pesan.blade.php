<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Pemesanan</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #faf9f7;
      margin: 0;
      padding: 40px;
    }

    .container {
      background: white;
      width: 400px;
      margin: auto;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    h2 {
      color: #C19A6B;
      text-align: center;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-top: 5px;
    }

    button {
      background-color: #BFD8B8;
      color: #333;
      border: none;
      padding: 10px 20px;
      border-radius: 20px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 20px;
      width: 100%;
    }

    button:hover {
      background-color: #A2C79F;
    }

    .back {
      text-align: center;
      margin-top: 15px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Pemesanan {{ $product['nama'] }}</h2>
    <p><strong>Harga:</strong> {{ $product['harga'] }}</p>

    <form>
      <label>Nama Pemesan:</label>
      <input type="text" placeholder="Masukkan nama Anda" required>

      <label>Alamat:</label>
      <textarea placeholder="Masukkan alamat lengkap"></textarea>

      <label>Nomor Telepon:</label>
      <input type="text" placeholder="Masukkan nomor aktif" required>

      <button type="submit">Kirim Pesanan</button>
    </form>

    <div class="back">
      <a href="/">⬅️ Kembali ke Daftar Produk</a>
    </div>
  </div>
</body>
</html>
