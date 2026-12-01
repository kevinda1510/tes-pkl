<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Owner</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f7f7f7; color: #222; }
        .wrap { max-width: 1000px; margin: 0 auto; padding: 24px; }
        .card { background: white; border-radius: 12px; padding: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 14px; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 999px; font-size: 12px; font-weight: bold; }
        .badge-ok { background: #e8f8ee; color: #117a3d; }
        .badge-no { background: #fdeceb; color: #b42318; }
        .muted { color: #6b7280; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Panel Owner</h1>
    <p class="muted">Lihat daftar barang, stok, dan status ketersediaan langsung dari sini.</p>

    @foreach ($items as $item)
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                <strong>{{ $item->name }}</strong>
                <span class="badge {{ $item->available ? 'badge-ok' : 'badge-no' }}">
                    {{ $item->available ? 'Tersedia' : 'Tidak Tersedia' }}
                </span>
            </div>
            <p class="muted">{{ $item->description }}</p>
            <p>Harga: Rp {{ number_format($item->price, 0, ',', '.') }}</p>
            <p>Stok saat ini: {{ $item->stock }}</p>
        </div>
    @endforeach

    <p><a href="{{ route('store') }}">Kembali ke toko</a></p>
</div>
</body>
</html>
