<!DOCTYPE html>
<html>
<head>
    <title>Checkout Berhasil</title>
    <style>
        body {
            background: #fde7ef;
            font-family: Poppins;
        }

        .box {
            background: white;
            width: 60%;
            margin: 100px auto;
            padding: 40px;
            border-radius: 25px;
            text-align: center;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            background: #ff8fb1;
            padding: 10px 25px;
            border-radius: 20px;
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>✅ Checkout Berhasil</h2>
    <p>Terima kasih sudah berbelanja di PetShop 🐾</p>

    <a href="{{ route('store') }}">⬅ Kembali ke Toko</a>
</div>

</body>
</html>
