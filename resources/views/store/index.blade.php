<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PetShop Store</title>

    <style>
        .form-beli {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 10px;
}

.qty-box {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    font-size: 14px;
}

.qty-box input {
    width: 60px;
    padding: 5px;
    text-align: center;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.harga {
    color: #ff6fa5;
    font-weight: bold;
}

        select, input[type=number] {
    width: 100%;
    padding: 8px;
    border-radius: 12px;
    border: 1px solid #ddd;
    margin-top: 8px;
}

.qty {
    width: 60px;
    text-align: center;
}

        body {
            background-color: #fde7ef;
            font-family: 'Poppins', sans-serif;
            margin: 0;
        }

        .hero {
            background-image: url('https://images.unsplash.com/photo-1601758123927-196bb45f6f2c');
            background-size: cover;
            background-position: center;
            height: 380px;
            border-radius: 0 0 40px 40px;
            position: relative;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(255, 192, 203, 0.55);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            padding: 80px;
            color: #7a1f4c;
        }

        .hero-content a {
            background: #ff8fb1;
            color: white;
            padding: 10px 25px;
            border-radius: 20px;
            text-decoration: none;
        }

        .products {
            width: 85%;
            margin: 60px auto;
        }

        .products h2 {
            color: #7a1f4c;
            text-align: center;
            margin-bottom: 30px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .product-card {
            background: white;
            border-radius: 25px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,.1);
        }

        .product-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 20px;
            margin-bottom: 10px;
        }

        .product-card span {
            color: #ff6fa5;
            font-weight: bold;
        }

        .btn-beli {
            margin-top: 10px;
            background: #ff8fb1;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            color: white;
            cursor: pointer;
        }

        .logo-petshop {
    position: fixed;
    top: 20px;
    right: 20px;

    width: 150px;     
    height: 150px;    

    background: #ff8fb1;
    border-radius: 50%;

    display: flex;
    align-items: center;
    justify-content: center;

    box-shadow: 0 6px 14px rgba(0,0,0,0.18);
    transition: transform 0.2s ease;
    z-index: 9999;
}

.logo-petshop img {
    width: 80px;   
    height: 80px;
}

.logo-petshop:hover {
    transform: scale(1.12);
}

    </style>
</head>

<body>

<a href="/" class="logo-petshop">
    <img src="https://cdn-icons-png.flaticon.com/512/1076/1076928.png">
</a>

<div class="hero">
    <div class="hero-content">
        <h1>PetShop Store</h1>
        <p>Belanja kebutuhan hewan kesayanganmu 🐾</p>
        <a href="/cart">Lihat Keranjang</a>
    </div>
</div>

<div class="products">
<h2>🍖 Makanan Hewan</h2>
<div class="product-grid">

<div class="product-card">
<img src="{{ asset('image/anjing.png') }}" alt="Anjing">
    <h4>Makanan Anjing</h4>

    <span id="harga-anjing">Rp 120.000</span>

    <form action="{{ route('cart.add') }}" method="POST">
        @csrf

        <select name="nama" id="makananAnjingSelect" onchange="updateMakananAnjing()">
            <option value="Dog Food Beef" data-harga="120000">
                Beef
            </option>
            <option value="Dog Food Chicken" data-harga="105000">
                Chicken
            </option>
            <option value="Dog Food Salmon" data-harga="130000">
                Salmon
            </option>
        </select>

        <input type="number"
               name="qty"
               id="qtyAnjing"
               value="1"
               min="1"
               class="qty"
               oninput="updateMakananAnjing()">

        <input type="hidden" name="harga" id="hargaAnjingInput" value="120000">

        <button class="btn-beli">Beli</button>
    </form>
</div>

<div class="product-card">
    <img src="/image/kucing.png" alt="Kucing">
    <h4>Makanan Kucing</h4>

    <span id="harga-kucing">Rp 60.000</span>

    <form action="{{ route('cart.add') }}" method="POST">
        @csrf

        <select name="nama" id="makananKucingSelect" onchange="updateMakananKucing()">
            <option value="Cat Food Salmon" data-harga="60000">
                Salmon
            </option>
            <option value="Cat Food Tuna" data-harga="65000">
                Tuna
            </option>
            <option value="Cat Food Chicken" data-harga="55000">
                Chicken
            </option>
        </select>

        <input type="number"
               name="qty"
               id="qtyKucing"
               value="1"
               min="1"
               class="qty"
               oninput="updateMakananKucing()">

        <input type="hidden" name="harga" id="hargaKucingInput" value="60000">

        <button class="btn-beli">Beli</button>
    </form>
</div>

<div class="product-card">
    <img src="{{ asset('image/rabbit.jpeg') }}" alt="rabbit">
    <h4>Makanan Kelinci</h4>

    <span id="harga-kelinci">Rp 40.000</span>

    <form action="{{ route('cart.add') }}" method="POST">
        @csrf

        <select name="nama" id="makananKelinciSelect" onchange="updateMakananKelinci()">
            <option value="Rabbit Food Pellet" data-harga="40000">Pellet</option>
            <option value="Rabbit Food Hay" data-harga="35000">Hay</option>
            <option value="Rabbit Food Vegetable Mix" data-harga="45000">Vegetable Mix</option>
        </select>

        <input type="number"
               name="qty"
               id="qtyKelinci"
               value="1"
               min="1"
               class="qty"
               oninput="updateMakananKelinci()">

        <input type="hidden" name="harga" id="hargaKelinciInput" value="40000">

        <button class="btn-beli">Beli</button>
    </form>
</div>

<div class="product-card">
    <img src="{{ asset('image/kura.jpeg') }}" alt="kura">
    <h4>Makanan Kura-kura</h4>

    <span id="harga-kura">Rp 55.000</span>

    <form action="{{ route('cart.add') }}" method="POST">
        @csrf

        <select name="nama" id="makananKuraSelect" onchange="updateMakananKura()">
            <option value="Turtle Food Pellet" data-harga="55000">Pellet</option>
            <option value="Turtle Food Shrimp" data-harga="65000">Udang Kering</option>
            <option value="Turtle Food Vegetable" data-harga="50000">Sayuran</option>
        </select>

        <input type="number"
               name="qty"
               id="qtyKura"
               value="1"
               min="1"
               class="qty"
               oninput="updateMakananKura()">

        <input type="hidden" name="harga" id="hargaKuraInput" value="55000">

        <button class="btn-beli">Beli</button>
    </form>
</div>

</div>
</div>

<script>
function updateMakananAnjing() {
    const select = document.getElementById('makananAnjingSelect');
    const qty = document.getElementById('qtyAnjing').value;
    const harga = select.options[select.selectedIndex].dataset.harga;
    const total = harga * qty;

    document.getElementById('harga-anjing').innerText =
        'Rp ' + Number(total).toLocaleString('id-ID');

    document.getElementById('hargaAnjingInput').value = harga;
}

function updateMakananKucing() {
    const select = document.getElementById('makananKucingSelect');
    const qty = document.getElementById('qtyKucing').value;
    const harga = select.options[select.selectedIndex].dataset.harga;
    const total = harga * qty;

    document.getElementById('harga-kucing').innerText =
        'Rp ' + Number(total).toLocaleString('id-ID');

    document.getElementById('hargaKucingInput').value = harga;
}

function updateMakananKelinci() {
    const select = document.getElementById('makananKelinciSelect');
    const qty = document.getElementById('qtyKelinci').value;
    const harga = select.options[select.selectedIndex].dataset.harga;
    const total = harga * qty;

    document.getElementById('harga-kelinci').innerText =
        'Rp ' + Number(total).toLocaleString('id-ID');

    document.getElementById('hargaKelinciInput').value = harga;
}

function updateMakananKura() {
    const select = document.getElementById('makananKuraSelect');
    const qty = document.getElementById('qtyKura').value;
    const harga = select.options[select.selectedIndex].dataset.harga;
    const total = harga * qty;

    document.getElementById('harga-kura').innerText =
        'Rp ' + Number(total).toLocaleString('id-ID');

    document.getElementById('hargaKuraInput').value = harga;
}
</script>

<div class="products">
<h2>🧼 Perawatan Hewan</h2>
<div class="product-grid">

<div class="product-card">
    <img src="{{ asset('image/dog.jpeg') }}" alt="dog">
    <h4>Perawatan Anjing</h4>

    <span id="harga-perawatan-anjing">Rp 50.000</span>

    <form action="{{ route('cart.add') }}" method="POST">
        @csrf

        <select name="nama" id="perawatanAnjingSelect" onchange="updatePerawatanAnjing()">
            <option value="Shampoo Anjing" data-harga="50000">
                Shampoo
            </option>
            <option value="Obat Kutu Anjing" data-harga="65000">
                Obat Kutu
            </option>
            <option value="Parfum Anjing" data-harga="40000">
                Parfum
            </option>
        </select>

        <input type="number"
               name="qty"
               id="qtyPerawatanAnjing"
               value="1"
               min="1"
               class="qty"
               oninput="updatePerawatanAnjing()">

        <input type="hidden" name="harga" id="hargaPerawatanAnjingInput" value="50000">

        <button class="btn-beli">Beli</button>
    </form>
</div>

<div class="product-card">
    <img src="{{ asset('image/cat.jpeg') }}" alt="cat">
    <h4>Perawatan Kucing</h4>

    <span id="harga-perawatan-kucing">Rp 45.000</span>

    <form action="{{ route('cart.add') }}" method="POST">
        @csrf

        <select name="nama" id="perawatanKucingSelect" onchange="updatePerawatanKucing()">
            <option value="Shampoo Kucing" data-harga="45000">
                Shampoo
            </option>
            <option value="Obat Kutu Kucing" data-harga="60000">
                Obat Kutu
            </option>
            <option value="Parfum Kucing" data-harga="35000">
                Parfum
            </option>
        </select>

        <input type="number"
               name="qty"
               id="qtyPerawatanKucing"
               value="1"
               min="1"
               class="qty"
               oninput="updatePerawatanKucing()">

        <input type="hidden" name="harga" id="hargaPerawatanKucingInput" value="45000">

        <button class="btn-beli">Beli</button>
    </form>
</div>

<div class="product-card">
    <img src="{{ asset('image/kelinci.jpeg') }}" alt="kelinci">
    <h4>Perawatan Kelinci</h4>

    <span id="harga-perawatan-kelinci">Rp 40.000</span>

    <form action="{{ route('cart.add') }}" method="POST">
        @csrf

        <select name="nama" id="perawatanKelinciSelect" onchange="updatePerawatanKelinci()">
            <option value="Shampoo Kelinci" data-harga="40000">Shampoo</option>
            <option value="Sisir Kelinci" data-harga="30000">Sisir</option>
            <option value="Vitamin Kulit Kelinci" data-harga="45000">Vitamin Kulit</option>
        </select>

        <input type="number"
               name="qty"
               id="qtyPerawatanKelinci"
               value="1"
               min="1"
               class="qty"
               oninput="updatePerawatanKelinci()">

        <input type="hidden" name="harga" id="hargaPerawatanKelinciInput" value="40000">

        <button class="btn-beli">Beli</button>
    </form>
</div>

<div class="product-card">
    <img src="{{ asset('image/kura.jpeg') }}" alt="kura">
    <h4>Perawatan Kura-kura</h4>

    <span id="harga-perawatan-kura">Rp 35.000</span>

    <form action="{{ route('cart.add') }}" method="POST">
        @csrf

        <select name="nama" id="perawatanKuraSelect" onchange="updatePerawatanKura()">
            <option value="Pembersih Cangkang" data-harga="35000">Pembersih Cangkang</option>
            <option value="Anti Jamur Kura-kura" data-harga="40000">Anti Jamur</option>
            <option value="Vitamin Cangkang" data-harga="45000">Vitamin Cangkang</option>
        </select>

        <input type="number"
               name="qty"
               id="qtyPerawatanKura"
               value="1"
               min="1"
               class="qty"
               oninput="updatePerawatanKura()">

        <input type="hidden" name="harga" id="hargaPerawatanKuraInput" value="35000">

        <button class="btn-beli">Beli</button>
    </form>
</div>

</div>
</div>

<script>
function updatePerawatanAnjing() {
    const select = document.getElementById('perawatanAnjingSelect');
    const qty = parseInt(document.getElementById('qtyPerawatanAnjing').value);
    const harga = parseInt(select.options[select.selectedIndex].dataset.harga);

    const total = harga * qty;

    document.getElementById('harga-perawatan-anjing').innerText =
        'Rp ' + total.toLocaleString('id-ID');

    document.getElementById('hargaPerawatanAnjingInput').value = harga;
}

function updatePerawatanKucing() {
    const select = document.getElementById('perawatanKucingSelect');
    const qty = parseInt(document.getElementById('qtyPerawatanKucing').value);
    const harga = parseInt(select.options[select.selectedIndex].dataset.harga);

    const total = harga * qty;

    document.getElementById('harga-perawatan-kucing').innerText =
        'Rp ' + total.toLocaleString('id-ID');

    document.getElementById('hargaPerawatanKucingInput').value = harga;
}

function updatePerawatanKelinci() {
    const select = document.getElementById('perawatanKelinciSelect');
    const qty = parseInt(document.getElementById('qtyPerawatanKelinci').value);
    const harga = parseInt(select.options[select.selectedIndex].dataset.harga);

    const total = harga * qty;

    document.getElementById('harga-perawatan-kelinci').innerText =
        'Rp ' + total.toLocaleString('id-ID');

    document.getElementById('hargaPerawatanKelinciInput').value = harga;
}

function updatePerawatanKura() {
    const select = document.getElementById('perawatanKuraSelect');
    const qty = parseInt(document.getElementById('qtyPerawatanKura').value);
    const harga = parseInt(select.options[select.selectedIndex].dataset.harga);

    const total = harga * qty;

    document.getElementById('harga-perawatan-kura').innerText =
        'Rp ' + total.toLocaleString('id-ID');

    document.getElementById('hargaPerawatanKuraInput').value = harga;
}

updatePerawatanAnjing();
updatePerawatanKucing();
updatePerawatanKelinci();
updatePerawatanKura();

</script>

<div class="products">
<h2>💊 Suplemen Hewan</h2>
<div class="product-grid">

<div class="product-card">
    <img src="{{ asset('image/dog.jpeg') }}" alt="dog">
    <h4>Suplemen Anjing</h4>

    <span id="harga-suplemen-anjing">Rp 90.000</span>

    <form action="{{ route('cart.add') }}" method="POST">
        @csrf

        <select name="nama" id="suplemenAnjingSelect" onchange="updateSuplemenAnjing()">
            <option value="Vitamin Bulu Anjing" data-harga="90000">
                Vitamin Bulu
            </option>
            <option value="Vitamin Nafsu Makan Anjing" data-harga="85000">
                Vitamin Nafsu Makan
            </option>
            <option value="Vitamin Tulang Anjing" data-harga="95000">
                Vitamin Tulang
            </option>
        </select>

        <input type="number"
               name="qty"
               id="qtySuplemenAnjing"
               value="1"
               min="1"
               class="qty"
               oninput="updateSuplemenAnjing()">

        <input type="hidden" name="harga" id="hargaSuplemenAnjingInput" value="90000">

        <button class="btn-beli">Beli</button>
    </form>
</div>

<div class="product-card">
    <img src="{{ asset('image/cat.jpeg') }}" alt="cat">
    <h4>Suplemen Kucing</h4>

    <span id="harga-suplemen-kucing">Rp 70.000</span>

    <form action="{{ route('cart.add') }}" method="POST">
        @csrf

        <select name="nama" id="suplemenKucingSelect" onchange="updateSuplemenKucing()">
            <option value="Vitamin Bulu Kucing" data-harga="70000">
                Vitamin Bulu
            </option>
            <option value="Vitamin Nafsu Makan Kucing" data-harga="75000">
                Vitamin Nafsu Makan
            </option>
            <option value="Vitamin Daya Tahan Kucing" data-harga="85000">
                Vitamin Daya Tahan
            </option>
        </select>

        <input type="number"
               name="qty"
               id="qtySuplemenKucing"
               value="1"
               min="1"
               class="qty"
               oninput="updateSuplemenKucing()">

        <input type="hidden" name="harga" id="hargaSuplemenKucingInput" value="70000">

        <button class="btn-beli">Beli</button>
    </form>
</div>

<div class="product-card">
    <img src="{{ asset('image/kelinci.jpeg') }}" alt="kelinci">
    <h4>Suplemen Kelinci</h4>

    <span id="harga-suplemen-kelinci">Rp 55.000</span>

    <form action="{{ route('cart.add') }}" method="POST">
        @csrf

        <select name="nama" id="suplemenKelinciSelect" onchange="updateSuplemenKelinci()">
            <option value="Vitamin Pencernaan Kelinci" data-harga="55000">
                Vitamin Pencernaan
            </option>
            <option value="Vitamin Imun Kelinci" data-harga="60000">
                Vitamin Imun
            </option>
            <option value="Vitamin Bulu Kelinci" data-harga="50000">
                Vitamin Bulu
            </option>
        </select>

        <input type="number"
               name="qty"
               id="qtySuplemenKelinci"
               value="1"
               min="1"
               class="qty"
               oninput="updateSuplemenKelinci()">

        <input type="hidden" name="harga" id="hargaSuplemenKelinciInput" value="55000">

        <button class="btn-beli">Beli</button>
    </form>
</div>

<div class="product-card">
    <img src="{{ asset('image/kura.jpeg') }}" alt="kura">
    <h4>Suplemen Kura-kura</h4>

    <span id="harga-suplemen-kura">Rp 65.000</span>

    <form action="{{ route('cart.add') }}" method="POST">
        @csrf

        <select name="nama" id="suplemenKuraSelect" onchange="updateSuplemenKura()">
            <option value="Vitamin Kalsium Kura-kura" data-harga="65000">
                Vitamin Kalsium
            </option>
            <option value="Vitamin Cangkang Kura-kura" data-harga="70000">
                Vitamin Cangkang
            </option>
            <option value="Vitamin D3 Kura-kura" data-harga="60000">
                Vitamin D3
            </option>
        </select>

        <input type="number"
               name="qty"
               id="qtySuplemenKura"
               value="1"
               min="1"
               class="qty"
               oninput="updateSuplemenKura()">

        <input type="hidden" name="harga" id="hargaSuplemenKuraInput" value="65000">

        <button class="btn-beli">Beli</button>
    </form>
</div>

</div>
</div>

<script>
function updateSuplemenAnjing() {
    const select = document.getElementById('suplemenAnjingSelect');
    const qty = parseInt(document.getElementById('qtySuplemenAnjing').value);
    const harga = parseInt(select.options[select.selectedIndex].dataset.harga);

    const total = harga * qty;

    document.getElementById('harga-suplemen-anjing').innerText =
        'Rp ' + total.toLocaleString('id-ID');

    document.getElementById('hargaSuplemenAnjingInput').value = harga;
}

function updateSuplemenKucing() {
    const select = document.getElementById('suplemenKucingSelect');
    const qty = parseInt(document.getElementById('qtySuplemenKucing').value);
    const harga = parseInt(select.options[select.selectedIndex].dataset.harga);

    const total = harga * qty;

    document.getElementById('harga-suplemen-kucing').innerText =
        'Rp ' + total.toLocaleString('id-ID');

    document.getElementById('hargaSuplemenKucingInput').value = harga;
}

function updateSuplemenKelinci() {
    const select = document.getElementById('suplemenKelinciSelect');
    const qty = parseInt(document.getElementById('qtySuplemenKelinci').value);
    const harga = parseInt(select.options[select.selectedIndex].dataset.harga);

    const total = harga * qty;

    document.getElementById('harga-suplemen-kelinci').innerText =
        'Rp ' + total.toLocaleString('id-ID');

    document.getElementById('hargaSuplemenKelinciInput').value = harga;
}

function updateSuplemenKura() {
    const select = document.getElementById('suplemenKuraSelect');
    const qty = parseInt(document.getElementById('qtySuplemenKura').value);
    const harga = parseInt(select.options[select.selectedIndex].dataset.harga);

    const total = harga * qty;

    document.getElementById('harga-suplemen-kura').innerText =
        'Rp ' + total.toLocaleString('id-ID');

    document.getElementById('hargaSuplemenKuraInput').value = harga;
}

updateSuplemenAnjing();
updateSuplemenKucing();
updateSuplemenKelinci();
updateSuplemenKura();
</script>


</body>
</html>
