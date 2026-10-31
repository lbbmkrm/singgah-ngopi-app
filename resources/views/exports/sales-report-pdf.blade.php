<html>
<body style="font-family: sans-serif; font-size: 12px">
    <h2>Laporan Penjualan — Singgah Ngopi</h2>
    <p>Periode: {{ $startDate }} s/d {{ $endDate }}</p>
    <p>Total Penjualan: Rp {{ number_format($summary['total_penjualan'], 0, ',', '.') }}</p>
    <p>Jumlah Transaksi: {{ $summary['jumlah_transaksi'] }}</p>
    <table
        width="100%"
        border="1"
        cellpadding="5"
        style="border-collapse: collapse"
    >
        <tr>
            <th>Invoice</th>
            <th>Tanggal</th>
            <th>Total</th>
        </tr>
        @foreach ($transactions as $trx)
            <tr>
                <td>{{ $trx->invoice_number }}</td>
                <td>{{ $trx->transaction_date->format('d-m-Y H:i') }}</td>
                <td>Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
