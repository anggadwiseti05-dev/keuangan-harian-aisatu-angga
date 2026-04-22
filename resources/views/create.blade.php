<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>
    <style>
        body{
            margin:0;
            padding:0;
            font-family:Arial, Helvetica, sans-serif;
            background:linear-gradient(135deg,#4facfe,#ff6ec4);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .card{
            background:white;
            width:400px;
            padding:30px;
            border-radius:20px;
            box-shadow:0 10px 25px rgba(0,0,0,0.2);
        }

        h2{
            text-align:center;
            margin-bottom:20px;
            color:#333;
        }

        input, select{
            width:100%;
            padding:12px;
            margin:10px 0;
            border:1px solid #ddd;
            border-radius:10px;
            font-size:15px;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            border-radius:10px;
            background:linear-gradient(90deg,#4facfe,#ff6ec4);
            color:white;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            margin-top:10px;
        }

        button:hover{
            opacity:0.9;
        }

        a{
            display:block;
            text-align:center;
            margin-top:15px;
            text-decoration:none;
            color:#555;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Tambah Transaksi</h2>

    <form action="/transaksi" method="POST">
        @csrf

        <input type="date" name="tanggal" required>

        <input type="text" name="keterangan" placeholder="Keterangan" required>

        <input type="number" name="jumlah" placeholder="Jumlah Uang" required>

        <select name="jenis">
            <option value="masuk">Pemasukan</option>
            <option value="keluar">Pengeluaran</option>
        </select>

        <button type="submit">Simpan</button>
    </form>

    <a href="/transaksi">← Kembali</a>
</div>

</body>
</html>