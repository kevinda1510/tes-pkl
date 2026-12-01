<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f7f7f7; color: #222; }
        .wrap { max-width: 800px; margin: 0 auto; padding: 24px; }
        .card { background: white; border-radius: 12px; padding: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .btn { border: none; padding: 10px 14px; border-radius: 8px; cursor: pointer; background: #1f6feb; color: white; }
        .muted { color: #6b7280; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="card">
        <h1>Checkout Selesai</h1>
        <p class="muted">Pembelian berhasil diproses. Stok barang sudah dikurangi otomatis.</p>
        <ul> 
            @foreach ($cart as $entry)
                <li>{{ $entry['name'] }} x {{ $entry['quantity'] }}</li>
            @endforeach
        </ul>
        <p><strong>Total: Rp {{ number_format($total, 0, ',', '.') }}</strong></p>
        <a class="btn" href="{{ route('store') }}">Kembali ke toko</a>
    </div>
</div>
</body>
</html>
