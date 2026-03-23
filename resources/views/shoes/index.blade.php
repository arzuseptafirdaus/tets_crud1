<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Sepatu</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>👟 Daftar Sepatu</h1>
    
    <a href="{{ route('shoes.create') }}">[+] Tambah Sepatu</a>
    
    @if(session('success'))
        <div style="color: green; margin: 10px 0;">{{ session('success') }}</div>
    @endif

    {{-- FORM SEARCH & FILTER --}}
<div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
    <form action="{{ route('shoes.index') }}" method="GET">
        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end;">
            
            {{-- 1. SEARCH INPUT --}}
            <div style="flex: 2;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">🔍 Cari:</label>
                <input type="text" 
                       name="search" 
                       placeholder="Cari nama/brand/warna/Pembeli" 
                       value="{{ request('search') }}"
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            {{-- 2. FILTER BRAND --}}
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">🏷️ Brand:</label>
                <select name="brand" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                    <option value="">Semua Brand</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>
                            {{ $brand }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            {{-- 3. FILTER HARGA MIN --}}
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">💰 Harga Min:</label>
                <input type="number" 
                       name="harga_min" 
                       placeholder="Min" 
                       value="{{ request('harga_min') }}"
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            {{-- 4. FILTER HARGA MAX --}}
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">💰 Harga Max:</label>
                <input type="number" 
                       name="harga_max" 
                       placeholder="Max" 
                       value="{{ request('harga_max') }}"
                       style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            
            {{-- 5. TOMBOL ACTION --}}
            <div style="display: flex; gap: 5px;">
                <button type="submit" 
                        style="background: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">
                    🔍 Cari
                </button>
                <a href="{{ route('shoes.index') }}" 
                   style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">
                    ↻ Reset
                </a>
            </div>
        </div>
    </form>
</div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama Sepatu</th>
                <th>Brand</th>
                <th>Warna</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Pembeli</th>
                <th>Selengkapnya</th>
            </tr>
        </thead>
        <tbody>
            @forelse($shoes as $shoe)
            <tr>
                <td>{{ $shoe->id }}</td>
                <td>@if($shoe->gambar)
                    <img src="{{ asset('storage/' . $shoe->gambar) }}" 
                    alt="{{ $shoe->nama_sepatu }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4x;">
                    @else
                    <span style="color: gray;">📷 No image</span>
                    @endif
                </td>
                <td>{{ $shoe->nama_sepatu }}</td>
                <td>{{ $shoe->nama_brand }}</td>
                <td>{{ $shoe->warna }}</td>
                <td>{{ $shoe->harga }}</td>
                <td>{{ $shoe->stok }}</td>
                <td>{{ $shoe->nama_pembeli }}</td>
                <td><a href="{{ route('shoes.show', $shoe->id) }}">🔍 Detail</a> <br>
                <a href="{{ route('shoes.edit', $shoe->id) }}">✏️ Edit</a> <br>
                <form action="{{ route('shoes.destroy', $shoe->id) }}" method="POST" style="display : inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin mau hapus data ini ?')" style="background: none; border: none; color: red; cursor: pointer; text-decoration: underline">
                            🗑️ Hapus
                    </button>
                </form>
            </td>
            </tr>
            @empty
            <tr>
                <td colspan="9">Belum ada data sepatu</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <p>Total: {{ $shoes->count() }} sepatu</p>
</body>
</html>