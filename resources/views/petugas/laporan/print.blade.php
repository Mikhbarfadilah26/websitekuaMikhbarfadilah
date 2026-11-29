<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Resmi Petugas - KUA Kecamatan Karang Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            color: #000000;
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            margin: 0;
            padding: 20px;
        }
        .sheet {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 10px 30px;
        }
        .kop-surat {
            display: flex;
            align-items: center;
            border-bottom: 3px double #000;
            padding-bottom: 12px;
            margin-bottom: 25px;
        }
        .kop-logo {
            width: 85px;
            height: auto;
            object-fit: contain;
            margin-right: 15px;
        }
        .kop-text {
            text-align: center;
            width: 100%;
        }
        .kop-text h4, .kop-text h5, .kop-text h6 {
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
        }
        .kop-text h6 {
            font-size: 11pt;
            font-weight: normal;
            margin-top: 3px;
        }
        .judul-laporan {
            text-align: center;
            margin-bottom: 25px;
        }
        .judul-laporan h5 {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .judul-laporan p {
            margin: 0;
            font-size: 11pt;
        }
        .table-formal {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table-formal th, .table-formal td {
            border: 1px solid #000;
            padding: 8px 12px;
            font-size: 11pt;
        }
        .table-formal th {
            background-color: #f2f2f2;
            text-align: center;
            text-transform: uppercase;
            font-size: 10.5pt;
        }
        .section-title {
            font-weight: bold;
            font-size: 11.5pt;
            margin-top: 20px;
            margin-bottom: 8px;
            background-color: #e9ecef;
            padding: 5px 10px;
            border-left: 4px solid #1e3a8a;
        }
        .signature-section {
            float: right;
            width: 270px;
            text-align: center;
            margin-top: 40px;
        }
        .signature-space {
            height: 75px;
        }
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="sheet">
        
        {{-- TOMBOL KONTROL (TIDAK IKUT TERCETAK) --}}
        <div class="no-print mb-4 text-end">
            <button onclick="window.print()" class="btn btn-success btn-sm fw-bold px-4">Cetak / Simpan PDF</button>
            <a href="{{ route('petugas.laporan.index') }}" class="btn btn-secondary btn-sm px-3">Kembali ke Dashboard</a>
        </div>

        {{-- KOP SURAT RESMI KUA --}}
        <div class="kop-surat">
            <img src="{{ asset('foto/landing/7.png') }}" alt="Logo Kemenag" class="kop-logo">
            <div class="kop-text">
                <h6>KEMENTERIAN AGAMA REPUBLIK INDONESIA</h6>
                <h5>KANTOR WILAYAH KEMENTERIAN AGAMA PROVINSI ACEH</h5>
                <h4>CANTOR URUSAN AGAMA (KUA) KECAMATAN KARANG BARU</h4>
                <h6>Kabupaten Aceh Tamiang, Provinsi Aceh</h6>
            </div>
        </div>

        {{-- JUDUL DOKUMEN --}}
        <div class="judul-laporan">
            <h5>LAPORAN REKAPITULASI OPERASIONAL PETUGAS KUA</h5>
            <p>
                Periode: 
                @if($tipeFilter === 'harian') Tanggal {{ date('d-m-Y', strtotime($tanggal)) }}
                @elseif($tipeFilter === 'bulanan') Bulan {{ $bulan }} / Tahun {{ $tahun }}
                @else Tahun {{ $tahun }} @endif
                | Tanggal Cetak: <strong>{{ $tanggalCetak }}</strong>
            </p>
        </div>

        {{-- KONTEN BERDASARKAN PILIHAN FILTER --}}
        
        @if(in_array('permohonan', $filter))
            <div class="section-title">A. RINGKASAN STATUS PENGAJUAN LAYANAN MASYARAKAT</div>
            <table class="table-formal">
                <thead>
                    <tr>
                        <th width="10%">No</th>
                        <th width="65%">Indikator Status Pengajuan</th>
                        <th width="25%">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td>Total Pengajuan Masuk Periode Ini</td>
                        <td class="text-center"><strong>{{ number_format($jumlahPengajuan) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td>Permohonan Disetujui</td>
                        <td class="text-center"><strong>{{ number_format($jumlahDisetujui) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-center">3</td>
                        <td>Permohonan Pending (Dalam Proses)</td>
                        <td class="text-center"><strong>{{ number_format($jumlahPending) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-center">4</td>
                        <td>Permohonan Ditolak</td>
                        <td class="text-center"><strong>{{ number_format($jumlahDitolak) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        @endif

        @if(in_array('statistik', $filter))
            <div class="section-title">B. STATISTIK KESELURUHAN SISTEM KUA</div>
            <table class="table-formal">
                <thead>
                    <tr>
                        <th width="10%">No</th>
                        <th width="65%">Komponen Data Sistem</th>
                        <th width="25%">Total / Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td>Masyarakat Terdaftar</td>
                        <td class="text-center"><strong>{{ number_format($jumlahMasyarakat) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td>Artikel Berita Dipublikasi</td>
                        <td class="text-center"><strong>{{ number_format($jumlahBerita) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-center">3</td>
                        <td>Jenis Layanan KUA</td>
                        <td class="text-center"><strong>{{ number_format($jumlahLayanan) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-center">4</td>
                        <td>Saran & Tanya Admin Masuk</td>
                        <td class="text-center"><strong>{{ number_format($jumlahSaran) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-center">5</td>
                        <td>Komentar Berita Publik</td>
                        <td class="text-center"><strong>{{ number_format($jumlahKomentar) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        @endif

        @if(in_array('tabel_permohonan', $filter))
            <div class="section-title">C. RINCIAN DATA PERMOHONAN LAYANAN</div>
            <table class="table-formal" style="font-size: 10pt;">
                <thead>
                    <tr>
                        <th width="8%">No</th>
                        <th width="20%">Tanggal</th>
                        <th width="32%">Nama Masyarakat</th>
                        <th width="25%">Jenis Layanan</th>
                        <th width="15%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataPermohonan as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-' }}</td>
                            <td>{{ $item->masyarakat->nama ?? '-' }}</td>
                            <td>{{ $item->layanan->judul ?? 'Layanan Umum' }}</td>
                            <td class="text-center text-uppercase" style="font-size: 9.5pt;">{{ $item->status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada data permohonan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        @endif

        {{-- PENUTUP & TANDA TANGAN --}}
        <div style="clear: both; margin-top: 30px;">
            <p style="font-size: 11pt; line-height: 1.5;">
                Demikian laporan rekapitulasi operasional pelayanan ini dicetak dan dilaporkan untuk dipergunakan sebagaimana mestinya dalam lingkungan Kantor Urusan Agama (KUA) Kecamatan Karang Baru.
            </p>
        </div>

        <div class="signature-section">
            <p style="margin-bottom: 0;">Karang Baru, {{ $tanggalCetak }}</p>
            <p style="font-weight: bold; margin-bottom: 0;">Kepala KUA Kecamatan Karang Baru</p>
            <div class="signature-space"></div>
            <p class="signature-name mb-0">SYAHFUDDIN, S.Ag</p>
            <p style="margin-top: 2px; font-size: 10.5pt;">NIP. 197xxxx xxxxxxx xxx</p>
        </div>

    </div>

</body>
</html>