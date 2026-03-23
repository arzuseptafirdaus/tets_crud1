<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Sepatu Baru</title>
    <style>

    </style>
</head>
<body>
    <h1>Tambah Sepatu Baru</h1>

    <a href="{{ route('shoes.index') }}">← Kembali ke Daftar</a>

    <form action="{{ route('shoes.store') }}" method="POST" enctype="multipart/form-data">
        <!-- CSRF WAJIB UNTUK KEAMANAN INPUT -->
         @csrf
         <div class="form-group">
            <label for="">Nama Sepatu:</label>
            <input type="text" name="nama_sepatu" required>
         </div>

         <div class="form-group">
            <label for="">Nama Brand:</label>
            <input type="text" name="nama_brand" required>
         </div>

         <div class="form-group">
            <label for="">Warna:</label>
            <input type="text" name="warna" required>
         </div>

         <div class="form-group">
            <label for="">Harga:</label>
            <input type="number" name="harga" required>
         </div>

         <div class="form-group">
            <label for="">Stok:</label>
            <input type="number" name="stok" required>
         </div>

         <div class="form-group">
            <label for="">Nama Pembeli:</label>
            <input type="text" name="nama_pembeli" required>
         </div>

         <div class="form-group">
            <label for="">Pesan Pembeli:</label>
            <textarea name="pesan_pembeli" id="" rows="3"></textarea>
         </div>

         <div class="form-group">
            <label for="">Gambar Sepatu:</label>
            <input type="file" name="gambar" accept="image/*">
             <small style="color: gray;">Format: JPG, PNG, JPEG. Maks 2MB</small>
         </div>

        <button type="submit">Simpan Sepatu</button>
    </form>
</body>
</html>