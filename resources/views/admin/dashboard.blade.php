<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffe4e1; 
        }
        .card {
            background-color: #ffb6c1; 
            border-color: #ff69b4;
        }
        .table-header {
            background-color: #ff69b4; 
            color: white;
        }
    </style>
</head>
<body class="font-sans">
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold text-center text-pink-800 mb-6">Dashboard Admin</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="card shadow-md rounded-md p-4">
                <h2 class="text-lg font-semibold text-pink-900">Jumlah Hewan</h2>
                <p class="text-3xl text-pink-700">{{ $jumlahHewan }}</p>
            </div>

            <div class="card shadow-md rounded-md p-4">
                <h2 class="text-lg font-semibold text-pink-900">Jumlah Transaksi</h2>
                <p class="text-3xl text-pink-700">{{ $jumlahTransaksi }}</p>
            </div>

            <div class="card shadow-md rounded-md p-4">
                <h2 class="text-lg font-semibold text-pink-900">Jumlah Pelanggan</h2>
                <p class="text-3xl text-pink-700">{{ $jumlahPelanggan }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4">
           
            <div class="bg-white shadow-md rounded-md overflow-hidden">
                <table class="min-w-full">
                    <thead class="table-header">
                        <tr>
                            <th class="py-2 px-4 text-left">Nama</th>
                            <th class="py-2 px-4 text-left">Spesies</th>
                            <th class="py-2 px-4 text-left">Jenis</th>
                            <th class="py-2 px-4 text-left">Tanggal Lahir</th>
                            <th class="py-2 px-4 text-left">Jenis Kelamin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hewanTerbaru as $hewan)
                        <tr>
                            <td class="py-2 px-4">{{ $hewan->nama }}</td>
                            <td class="py-2 px-4">{{ $hewan->spesies }}</td>
                            <td class="py-2 px-4">{{ $hewan->jenis }}</td>
                            <td class="py-2 px-4">{{ $hewan->tanggal_lahir }}</td>
                            <td class="py-2 px-4">{{ $hewan->jenis_kelamin }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white shadow-md rounded-md overflow-hidden">
                <table class="min-w-full">
                    <thead class="table-header">
                        <tr>
                            <th class="py-2 px-4 text-left">ID Pelanggan</th>
                            <th class="py-2 px-4 text-left">Tanggal Transaksi</th>
                            <th class="py-2 px-4 text-left">Jumlah Total</th>
                            <th class="py-2 px-4 text-left">Metode Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksiTerbaru as $transaksi)
                        <tr>
                            <td class="py-2 px-4">{{ $transaksi->pelanggan_id }}</td>
                            <td class="py-2 px-4">{{ $transaksi->tanggal_transaksi }}</td>
                            <td class="py-2 px-4">Rp {{ number_format($transaksi->jumlah_total, 2, ',', '.') }}</td>
                            <td class="py-2 px-4">{{ $transaksi->metode_pembayaran }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white shadow-md rounded-md overflow-hidden">
                <table class="min-w-full">
                    <thead class="table-header">
                        <tr>
                            <th class="py-2 px-4 text-left">Nama</th>
                            <th class="py-2 px-4 text-left">Email</th>
                            <th class="py-2 px-4 text-left">Nomor Telepon</th>
                            <th class="py-2 px-4 text-left">Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pelangganTerbaru as $pelanggan)
                        <tr>
                            <td class="py-2 px-4">{{ $pelanggan->nama }}</td>
                            <td class="py-2 px-4">{{ $pelanggan->email }}</td>
                            <td class="py-2 px-4">{{ $pelanggan->nomor_telepon }}</td>
                            <td class="py-2 px-4">{{ $pelanggan->alamat }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>