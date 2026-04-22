<!DOCTYPE html>
<html>
<head>
    <title>Catatan Keuangan</title>
    <style>
        body{
            margin:0;
            padding:30px;
            font-family:Arial, Helvetica, sans-serif;
            background:linear-gradient(135deg,#4facfe,#ff6ec4);
            min-height:100vh;
        }

        .container{
            max-width:700px;
            margin:auto;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 10px 25px rgba(0,0,0,0.15);
            margin-bottom:20px;
        }

        h1{
            text-align:center;
            color:white;
            margin-bottom:20px;
        }

        .saldo{
            font-size:28px;
            font-weight:bold;
            text-align:center;
            color:#333;
        }

        .btn{
            display:block;
            text-align:center;
            background:linear-gradient(90deg,#4facfe,#ff6ec4);
            color:white;
            padding:12px;
            text-decoration:none;
            border-radius:12px;
            font-weight:bold;
            margin-bottom:20px;
        }

        .item{
            padding:15px 10px;
            border-bottom:1px solid #eee;
            font-size:16px;
        }

        .masuk{
            color:green;
            font-weight:bold;
            float:right;
        }

        .keluar{
            color:red;
            font-weight:bold;
            float:right;
        }

        .kosong{
            text-align:center;
            color:#777;
        }
    </style>
</head>
<body>

<div class="container">

<h1>Catatan Keuangan</h1>

<div class="card">
    <div class="saldo">
        Saldo: Rp {{ number_format($saldo,0,',','.') }}
    </div>
</div>

<a href="/transaksi/create" class="btn">+ Tambah Transaksi</a>

<div class="card">

@if(count($data) > 0)

@foreach($data as $t)
<div class="item">
    {{ $t->tanggal }} | {{ $t->keterangan }}

    @if($t->jenis == 'masuk')
        <span class="masuk">
            + Rp {{ number_format($t->jumlah,0,',','.') }}
        </span>
    @else
        <span class="keluar">
            - Rp {{ number_format($t->jumlah,0,',','.') }}
        </span>
    @endif
</div>
@endforeach

@else

<div class="kosong">
    Belum ada transaksi
</div>

@endif

</div>

</div>

</body>
</html>