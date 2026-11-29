<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Resmi - KUA Kecamatan Karang Baru</title>
    <!-- Bootstrap CSS for layout structures -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            color: #000000;
            font-family: 'Times New Roman', Times, serif; /* Standar Surat Dinas Resmi */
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
        /* Kop Surat Resmi */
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
        /* Judul Laporan */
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
        /* Tabel Rekapitulasi Formal */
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
            border-left: 4px solid #204e3b;
        }
        /* Tanda Tangan */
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
        /* Tombol print disembunyikan saat dicetak */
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
        
        {{-- TOMBOL KONTROL CETAK (TIDAK IKUT TERCETAK) --}}
        <div class="no-print mb-4 text-end">
            <button onclick="window.print()" class="btn btn-success btn-sm fw-bold px-4">Cetak / Simpan PDF</button>
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary btn-sm px-3">Kembali ke Dashboard</a>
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
            <h5>LAPORAN REKAPITULASI DATA & STATISTIK SISTEM INFORMASI</h5>
            <p>Periode Tanggal Cetak: <strong>{{ $tanggalCetak }}</strong></p>
        </div>

        {{-- KONTEN BERDASARKAN PILIHAN FILTER --}}
        
        @if(in_array('berita', $filter))
            <div class="section-title">A. STATISTIK PUBLIKASI & SYIAR WARTA</div>
            <table class="table-formal">
                <thead>
                    <tr>
                        <th width="10%">No</th>
                        <th width="65%">Indikator / Kategori Data</th>
                        <th width="25%">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td>Total Keseluruhan Berita & Artikel Keagamaan</td>
                        <td class="text-center"><strong>{{ number_format($totalBerita) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td>Publikasi Berita Periode Bulan Berjalan</td>
                        <td class="text-center"><strong>{{ number_format($beritaBulanIni) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        @endif

        @if(in_array('layanan', $filter))
            <div class="section-title">B. DATA ADMINISTRASI & JENIS LAYANAN KUA</div>
            <table class="table-formal">
                <thead>
                    <tr>
                        <th width="10%">No</th>
                        <th width="65%">Jenis Layanan Umat Terdaftar</th>
                        <th width="25%">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td>Total Jenis Layanan Tersedia (Nikah, Rujuk, Konsultasi, dll)</td>
                        <td class="text-center"><strong>{{ number_format($totalLayanan) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        @endif

        @if(in_array('pengajuan', $filter))
            <div class="section-title">C. REKAPITULASI PERMOHONAN / PENGAJUAN MASYARAKAT</div>
            <table class="table-formal">
                <thead>
                    <tr>
                        <th width="10%">No</th>
                        <th width="65%">Keterangan Permohonan Layanan</th>
                        <th width="25%">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td>Total Keseluruhan Pengajuan Layanan Masyarakat</td>
                        <td class="text-center"><strong>{{ number_format($totalPengajuan) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td>Pengajuan Permohonan Selesai / Disetujui</td>
                        <td class="text-center"><strong>{{ number_format($pengajuanSelesai) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-center">3</td>
                        <td>Pengajuan Permohonan Dalam Status Pending</td>
                        <td class="text-center"><strong>{{ number_format($pengajuanPending) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        @endif

        @if(in_array('saran', $filter))
            <div class="section-title">D. INTERAKSI, KONSULTASI & KOTAK SARAN UMAT</div>
            <table class="table-formal">
                <thead>
                    <tr>
                        <th width="10%">No</th>
                        <th width="65%">Kategori Pesan & Interaksi Publik</th>
                        <th width="25%">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td>Saran & Tanya Admin (Konsultasi Masyarakat)</td>
                        <td class="text-center"><strong>{{ number_format($totalSaran) }}</strong></td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td>Komentar Masuk Pada Berita / Warta</td>
                        <td class="text-center"><strong>{{ number_format($totalKomentar) }}</strong></td>
                    </tr>
                </tbody>
            </table>
        @endif

        {{-- PENUTUP & TANDA TANGAN --}}
        <div style="clear: both; margin-top: 30px;">
            <p style="font-size: 11pt; line-height: 1.5;">
                Demikian laporan rekapitulasi data sistem informasi ini dibuat dengan sebenar-benarnya dan dapat dipergunakan sebagaimana mestinya untuk kepentingan administrasi resmi Kantor Urusan Agama (KUA) Kecamatan Karang Baru.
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