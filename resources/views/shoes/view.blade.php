<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Sepatu</title>
      <style>
        body { font-family: Arial; padding: 20px; }
        .card {
            max-width: 500px;
            margin: 20px auto;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .field {
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .label {
            font-weight: bold;
            color: #555;
            display: inline-block;
            width: 120px;
        }
        .value {
            color: #333;
        }
        .back-link {
            margin-top: 20px;
            text-align: center;
        }
        a {
            color: #4CAF50;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Detail Sepatu</h1>

    <div class="card">
    @if($shoe->gambar)
        <div style="text-align: center; margin-bottom: 20px;">
            <img src="{{ asset('storage/' . $shoe->gambar) }}" 
                 alt="{{ $shoe->nama_sepatu }}"
                 style="max-width: 300px; max-height: 300px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        </div>
    @else
        <div style="text-align: center; padding: 20px; background: #f5f5f5; border-radius: 8px; margin-bottom: 20px;">
            📷 Tidak ada gambar
        </div>
    @endif

    <div class="card">
        <div class="field">
            <span class="label">ID:</span>
            <span class="value">{{ $shoe->id }}</span>
        </div>

        <div class="field">
            <span class="label">Nama Sepatu:</span>
            <span class="value">{{ $shoe->nama_sepatu }}</span>
        </div>

        <div class="field">
            <span class="label">Nama Brand:</span>
            <span class="value">{{ $shoe->nama_brand }}</span>
        </div>

        <div class="field">
            <span class="label"> Warna:</span>
            <span class="value">{{ $shoe->warna }}</span>
        </div>

        <div class="field">
            <span class="label">Harga:</span>
            <span class="value">Rp {{ number_format($shoe->harga, 0, ',', '.') }}</span>
        </div>

        <div class="field">
            <span class="label">Stok:</span>
            <span class="value">{{ $shoe->stok }}</span>
        </div>

        <div class="field">
            <span class="label">Nama Pembeli:</span>
            <span class="value">{{ $shoe->nama_pembeli }}</span>
        </div>

        <div class="field">
            <span class="label">Pesan:</span>
            <span class="value">{{ $shoe->pesan_pembeli ?? '-' }}</span>
        </div>

        <div class="field">
            <span class="label">DiUpdate:</span>
            <span class="value">{{ $shoe->updated_at->format('d/m/Y H:i') }}</span>
        </div>

        <div class="back-link">
            <a href="{{ route('shoes.index') }}">← Kembali ke Daftar Sepatu</a>
        </div>
    </div>
</body>
</html>