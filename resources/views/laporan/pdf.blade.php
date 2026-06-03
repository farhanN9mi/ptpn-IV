<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
    h2 { text-align: center; margin-bottom: 4px; }
    p.sub { text-align: center; color: #666; margin-top: 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th { background: #374151; color: #fff; padding: 6px 8px; text-align: left; }
    td { padding: 5px 8px; border-bottom: 1px solid #e5e7eb; }
    tr:nth-child(even) td { background: #f9fafb; }
    .badge-kopi { background: #fef3c7; color: #92400e; padding: 2px 6px; border-radius: 4px; }
    .badge-teh  { background: #d1fae5; color: #065f46; padding: 2px 6px; border-radius: 4px; }
    .stok-habis { color: #dc2626; font-weight: bold; }
</style>
</head>
<body>
<h2>
    @if($jenis === 'stok') Rekap Stok Barang
    @elseif($jenis === 'masuk') Rekap Barang Masuk
    @else Rekap Barang Keluar
    @endif
</h2>
<p class="sub">
    @if($jenis !== 'stok')
        Periode: {{ $tanggalDari ? \Carbon\Carbon::parse($tanggalDari)->format('d/m/Y') : '-' }}
        s/d {{ $tanggalSampai ? \Carbon\Carbon::parse($tanggalSampai)->format('d/m/Y') : '-' }}
    @endif
    &nbsp;&nbsp;Dicetak: {{ now()->format('d/m/Y H:i') }}
</p>
<table>
    <thead>
        @if($jenis === 'stok')
        <tr><th>No</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Satuan</th><th>Harga</th></tr>
        @elseif($jenis === 'masuk')
        <tr><th>No</th><th>Tanggal</th><th>Barang</th><th>Jumlah</th><th>Supplier</th><th>Dicatat Oleh</th></tr>
        @else
        <tr><th>No</th><th>Tanggal</th><th>Barang</th><th>Jumlah</th><th>Tujuan</th><th>Dicatat Oleh</th></tr>
        @endif
    </thead>
    <tbody>
        @forelse($data as $i => $row)
        @if($jenis === 'stok')
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $row->nama_barang }}</td>
            <td><span class="{{ $row->kategori === 'Kopi' ? 'badge-kopi' : 'badge-teh' }}">{{ $row->kategori }}</span></td>
            <td class="{{ $row->stok <= 0 ? 'stok-habis' : '' }}">{{ $row->stok }}</td>
            <td>{{ $row->satuan }}</td>
            <td>Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
        </tr>
        @elseif($jenis === 'masuk')
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
            <td>{{ $row->barang?->nama_barang }}</td>
            <td>{{ $row->jumlah }}</td>
            <td>{{ $row->supplier ?? '-' }}</td>
            <td>{{ $row->user?->nama }}</td>
        </tr>
        @else
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y') }}</td>
            <td>{{ $row->barang?->nama_barang }}</td>
            <td>{{ $row->jumlah }}</td>
            <td>{{ $row->tujuan ?? '-' }}</td>
            <td>{{ $row->user?->nama }}</td>
        </tr>
        @endif
        @empty
        <tr><td colspan="6" style="text-align:center;color:#999">Tidak ada data</td></tr>
        @endforelse
    </tbody>
</table>
</body>
</html>
