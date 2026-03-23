<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sepatu</title>
       <style>
        body { font-family: Arial; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { 
            width: 100%; 
            padding: 8px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
        }
        button { 
            background: #4CAF50; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
        }
        button:hover { background: #45a049; }
    </style>
</head>
<body>
        <h1>✏️ Edit Sepatu</h1>

        <a href="{{ route('shoes.index') }}">← Kembali ke Daftar</a>
        <!-- TAMPILKAN VALIDASI ERROR -->
         @if($errors->any())
           <div style="color: red; margin: 10px 0;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
         @endif

         <!-- FORM EDIT -->
          <form action="{{ route('shoes.update', $shoe->id) }}" method="POST">
            @csrf
            @method('PUT')   

            <div class="form-group">
                <label for="">Nama Sepatu:</label>
                <input type="text" name="nama_sepatu" value="{{ old('nama_sepatu', $shoe->nama_sepatu) }}" required>
            </div>

            <div class="form-group">
                <label for="">Nama Brand:</label>
                <input type="text" name="nama_brand" value="{{ old('nama_brand', $shoe->nama_brand) }}" required>
            </div>

            <div class="form-group">
                <label for="">Warna:</label>
                <input type="text" name="warna" value="{{ old('warna', $shoe->warna) }}" required>
            </div>

            <div class="form-group">
                <label for="">Harga:</label>
                <input type="number" name="harga" value="{{ old('harga', $shoe->harga) }}" required>
            </div>
                            
        <div class="form-group">
            <label>Stok:</label>
            <input type="number" name="stok" value="{{ old('stok', $shoe->stok) }}" required>
        </div>

            <div class="form-group">
                <label for="">Nama Pembeli:</label>
                <input type="text" name="nama_pembeli" value="{{ old('nama_pembeli', $shoe->nama_pembeli) }}" required>
            </div>

            <div class="form-group">
                <label for="">Pesan Pembeli:</label>
                <textarea name="pesan_pembeli" rows="3" id="" value="{{ old('pesan_pembeli', $shoe->pesan_pembeli) }}"></textarea>
            </div>

            <button type="submit">Update Sepatu</button>
          </form>
</body>
</html>