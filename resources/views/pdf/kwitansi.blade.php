<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kwitansi Pembayaran Pinjaman</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header img {
            margin: 5px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
        }

        .subtitle {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            border: 1px solid #444;
            padding: 8px;
        }

        table th {
            background: #f0f0f0;
            text-align: left;
        }

        .thanks {
            margin-top: 25px;
            font-style: italic;
            text-align: center;
        }

        .ttd {
            margin-top: 50px;
            width: 100%;
        }

        .ttd td {
            text-align: center;
        }
    </style>
</head>

<body>
    <!-- HEADER -->
    <div class="header">
        <img src="{{ public_path('assets/img/logo.png') }}" alt="Logo" style="max-height: 70px;">
        <div class="title">Kwitansi Pembayaran Pinjaman</div>
        <div class="subtitle">Bukti resmi pembayaran cicilan pinjaman</div>
        <div class="subtitle">No. {{ $uid }}</div>
    </div>

    <!-- TABLE -->
    <table>
        <tr>
            <th>Nama Peminjam</th>
            <td>{{ $user->name }}</td>
        </tr>
        <tr>
            <th>Nomor Pinjaman</th>
            <td>{{ $loan->id }}</td>
        </tr>
        <tr>
            <th>Cicilan Ke</th>
            <td>{{ $installment->installment_number }} dari {{ $loan->tenor_months }}</td>
        </tr>
        <tr>
            <th>Jumlah Cicilan</th>
            <td><b>Rp {{ number_format($installment->amount, 0, ',', '.') }}</b></td>
        </tr>
        <tr>
            <th>Jatuh Tempo</th>
            <td>{{ \Carbon\Carbon::parse($installment->due_date)->format('d-m-Y') }}</td>
        </tr>
        <tr>
            <th>Tanggal Bayar</th>
            <td>{{ $installment->paid_date ? \Carbon\Carbon::parse($installment->paid_date)->format('d-m-Y H:i') : '-' }}</td>
        </tr>
        <tr>
            <th>Approved By</th>
            <td>{{ $approveuser->name }}</td>
        </tr>
    </table>

    <!-- FOOTER -->
    <div class="thanks">Terima kasih telah melakukan pembayaran pinjaman.</div>

    <!-- TANDA TANGAN -->
    <table class="ttd">
        <tr>
            <td>Peminjam</td>
            <td>Administrator</td>
        </tr>
        <tr>
            <td style="padding-top:60px;">( {{ $user->name }} )</td>
            <td style="padding-top:20px;">
                <div>( {{ $approveuser->name }} )</div>
                <img src="{{ public_path('assets/img/tdd.png') }}" alt="Tanda Tangan" style="max-height: 70px;">
            </td>
        </tr>
    </table>
</body>

</html>
