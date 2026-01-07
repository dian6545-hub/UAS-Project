<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>

    <style>
        body {
            background: #fde7ef;
            font-family: Poppins, sans-serif;
        }

        .box {
            background: white;
            width: 75%;
            margin: 50px auto;
            padding: 30px;
            border-radius: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th {
            background: #ffb6c1;
        }

        a, button {
            background: #ff8fb1;
            padding: 8px 16px;
            border-radius: 15px;
            color: white;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .total {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>🛒 Keranjang Belanja</h2>

    @if(count($cart) === 0)
        <p>Keranjang masih kosong 😿</p>
        <a href="{{ route('store') }}">⬅ Kembali Belanja</a>
    @else

    <table>
        <tr>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>

        @php $grandTotal = 0; @endphp

        @foreach($cart as $index => $item)
            @php
                $name  = $item['name'] ?? $item['nama'];
                $price = $item['price'] ?? $item['harga'];
                $qty   = $item['qty'] ?? 1;

                $subtotal = $price * $qty;
                $grandTotal += $subtotal;
            @endphp

            <tr>
                <td>{{ $name }}</td>
                <td>{{ $qty }}</td>
                <td>Rp {{ number_format($price) }}</td>
                <td>Rp {{ number_format($subtotal) }}</td>
                <td>
                    <a href="{{ route('cart.remove', $index) }}">Hapus</a>
                </td>
            </tr>
        @endforeach
    </table>

    <div class="total">
        Total: Rp {{ number_format($grandTotal) }}
    </div>

    <div class="actions">
        <a href="{{ route('store') }}">⬅ Kembali Belanja</a>

        <form action="{{ route('checkout') }}" method="POST">
            @csrf
            <button>Checkout ➜</button>
        </form>
    </div>

    @endif
</div>

</body>
</html>
