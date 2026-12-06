
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Resmi - KUA Kecamatan Karang Baru</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    @php
        $jumlahFilter = count($filter ?? []);
        $modeRingkas = $jumlahFilter >= 3;
    @endphp

    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 13mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: #fff;
            color: #000;
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            margin: 0;
            padding: 20px;
        }

        .sheet {
            width: 100%;
            max-width: 800px;
            margin: auto;
            padding: 10px 25px;
            background: #fff;
        }

        /* KOP SURAT */
        .kop-surat {
            display: flex;
            align-items: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .kop-logo {
            width: 80px;
            height: auto;
            object-fit: contain;
            margin-right: 12px;
        }

        .kop-text {
            text-align: center;
            width: 100%;
        }

        .kop-text h4,
        .kop-text h5,
        .kop-text h6 {
            margin: 0;
            font-weight: bold;
            text-transform: uppercase;
        }

        .kop-text h4 {
            font-size: 14pt;
        }

        .kop-text h5 {
            font-size: 12pt;
        }

        .kop-text h6 {
            font-size: 10.5pt;
            font-weight: normal;
            margin-top: 3px;
        }

        /* JUDUL LAPORAN */
        .judul-laporan {
            text-align: center;
            margin-bottom: 20px;
        }

        .judul-laporan h5 {
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
        }

        .judul-laporan p {
            margin: 0;
            font-size: 11pt;
        }

        /* JUDUL BAGIAN */
        .section-title {
            font-weight: bold;
            font-size: 11.5pt;
            margin-top: 15px;
            margin-bottom: 7px;
            background-color: #e9ecef;
            padding: 5px 10px;
            border-left: 4px solid #204e3b;
        }

        /* TABEL */
        .table-formal {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }

        .table-formal th,
        .table-formal td {
            border: 1px solid #000;
            padding: 7px 10px;
            font-size: 11pt;
        }

        .table-formal th {
            background-color: #f2f2f2;
            text-align: center;
            text-transform: uppercase;
            font-size: 10pt;
        }

        .table-formal tr {
            page-break-inside: avoid;
        }

        /* PENUTUP */
        .penutup {
            clear: both;
            margin-top: 20px;
        }

        .penutup p {
            font-size: 11pt;
            line-height: 1.5;
            margin-bottom: 0;
            text-align: justify;
        }

        /* TANDA TANGAN */
        .signature-section {
            width: 260px;
            text-align: center;
            margin-top: 25px;
            margin-left: auto;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .signature-section p {
            margin-bottom: 0;
            font-size: 11pt;
        }

        .signature-space {
            height: 65px;
        }

        .signature-name {
            font-weight: bold;
            text-decoration: underline;
        }

        /* MODE RINGKAS JIKA 3-4 TABEL */
        .mode-ringkas .kop-surat {
            padding-bottom: 7px;
            margin-bottom: 12px;
        }

        .mode-ringkas .kop-logo {
            width: 70px;
        }

        .mode-ringkas .kop-text h4 {
            font-size: 12pt;
        }

        .mode-ringkas .kop-text h5 {
            font-size: 10.5pt;
        }

        .mode-ringkas .kop-text h6 {
            font-size: 9pt;
        }

        .mode-ringkas .judul-laporan {
            margin-bottom: 12px;
        }

        .mode-ringkas .judul-laporan h5 {
            font-size: 11pt;
        }

        .mode-ringkas .judul-laporan p {
            font-size: 10pt;
        }

        .mode-ringkas .section-title {
            font-size: 10pt;
            padding: 3px 7px;
            margin-top: 8px;
            margin-bottom: 4px;
        }

        .mode-ringkas .table-formal {
            margin-bottom: 8px;
        }

        .mode-ringkas .table-formal th,
        .mode-ringkas .table-formal td {
            font-size: 9.5pt;
            padding: 4px 7px;
        }

        .mode-ringkas .penutup {
            margin-top: 10px;
        }

        .mode-ringkas .penutup p {
            font-size: 9.5pt;
            line-height: 1.3;
        }

        .mode-ringkas .signature-section {
            margin-top: 12px;
        }

        .mode-ringkas .signature-section p {
            font-size: 9.5pt;
        }

        .mode-ringkas .signature-space {
            height: 40px;
        }

        /* CETAK */
        @media print {

            html,
            body {
                width: 100%;
                height: auto;
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
            }

            .no-print {
                display: none !important;
            }

            .sheet {
                width: 100%;
                max-width: none;
                margin: 0;
                padding: 0;
            }

            .section-title {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .table-formal th {
                background: #f2f2f2 !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .table-formal,
            .table-formal tr,
            .signature-section {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }

            /* Tidak membuat halaman baru secara paksa */
            .kop-surat,
            .judul-laporan,
            .penutup {
                page-break-after: avoid;
            }
        }
    </style>
</head>

<body>

    <div class="sheet {{ $modeRingkas ? 'mode-ringkas' : '' }}">

        {{-- TOMBOL CETAK --}}
        <div class="no-print mb-4 text-end">
            <button onclick="window.print()"
                class="btn btn-success btn-sm fw-bold px-4">
                Cetak / Simpan PDF
            </button>

            <a href="{{ route('admin.laporan.index') }}"
                class="btn btn-secondary btn-sm px-3">
                Kembali ke Dashboard
            </a>
        </div>

        {{-- KOP SURAT --}}
        <div class="kop-surat">
            <img src="{{ asset('foto/landing/7.png') }}"
                alt="Logo Kemenag"
                class="kop-logo">

            <div class="kop-text">
                <h6>KEMENTERIAN AGAMA REPUBLIK INDONESIA</h6>
                <h5>KANTOR WILAYAH KEMENTERIAN AGAMA PROVINSI ACEH</h5>
                <h4>KANTOR URUSAN AGAMA (KUA) KECAMATAN KARANG BARU</h4>
                <h6>Kabupaten Aceh Tamiang, Provinsi Aceh</h6>
            </div>
        </div>

        {{-- JUDUL LAPORAN --}}
        <div class="judul-laporan">
            <h5>LAPORAN REKAPITULASI DATA SISTEM INFORMASI</h5>
            <p>
                Periode Tanggal Cetak:
                <strong>{{ $tanggalCetak }}</strong>
            </p>
        </div>

        {{-- A. BERITA --}}
        @if(in_array('berita', $filter))
        <div class="section-title">
            A. STATISTIK PUBLIKASI BERITA
        </div>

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
                    <td>Total Keseluruhan Berita dan Artikel</td>
                    <td class="text-center">
                        <strong>{{ number_format($totalBerita) }}</strong>
                    </td>
                </tr>
                <tr>
                    <td class="text-center">2</td>
                    <td>Publikasi Berita Periode Bulan Berjalan</td>
                    <td class="text-center">
                        <strong>{{ number_format($beritaBulanIni) }}</strong>
                    </td>
                </tr>
            </tbody>
        </table>
        @endif

        {{-- B. LAYANAN --}}
        @if(in_array('layanan', $filter))
        <div class="section-title">
            B. DATA ADMINISTRASI DAN JENIS LAYANAN KUA
        </div>

        <table class="table-formal">
            <thead>
                <tr>
                    <th width="10%">No</th>
                    <th width="65%">Jenis Layanan KUA</th>
                    <th width="25%">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td>Total Jenis Layanan Tersedia</td>
                    <td class="text-center">
                        <strong>{{ number_format($totalLayanan) }}</strong>
                    </td>
                </tr>
            </tbody>
        </table>
        @endif

        {{-- C. PENGAJUAN --}}
        @if(in_array('pengajuan', $filter))
        <div class="section-title">
            C. REKAPITULASI PERMOHONAN MASYARAKAT
        </div>

        <table class="table-formal">
            <thead>
                <tr>
                    <th width="10%">No</th>
                    <th width="65%">Keterangan Permohonan</th>
                    <th width="25%">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td>Total Keseluruhan Pengajuan Layanan</td>
                    <td class="text-center">
                        <strong>{{ number_format($totalPengajuan) }}</strong>
                    </td>
                </tr>
                <tr>
                    <td class="text-center">2</td>
                    <td>Pengajuan Permohonan Selesai / Disetujui</td>
                    <td class="text-center">
                        <strong>{{ number_format($pengajuanSelesai) }}</strong>
                    </td>
                </tr>
                <tr>
                    <td class="text-center">3</td>
                    <td>Pengajuan Permohonan Dalam Status Pending</td>
                    <td class="text-center">
                        <strong>{{ number_format($pengajuanPending) }}</strong>
                    </td>
                </tr>
            </tbody>
        </table>
        @endif

        {{-- D. SARAN DAN KOMENTAR --}}
        @if(in_array('saran', $filter))
        <div class="section-title">
            D. INTERAKSI DAN KOTAK SARAN MASYARAKAT
        </div>

        <table class="table-formal">
            <thead>
                <tr>
                    <th width="10%">No</th>
                    <th width="65%">Kategori Pesan dan Interaksi</th>
                    <th width="25%">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td>Total Saran dan Pertanyaan Masyarakat</td>
                    <td class="text-center">
                        <strong>{{ number_format($totalSaran) }}</strong>
                    </td>
                </tr>
                <tr>
                    <td class="text-center">2</td>
                    <td>Total Komentar Berita</td>
                    <td class="text-center">
                        <strong>{{ number_format($totalKomentar) }}</strong>
                    </td>
                </tr>
            </tbody>
        </table>
        @endif

        {{-- PENUTUP --}}
        <div class="penutup">
            <p>
                Demikian laporan rekapitulasi data sistem informasi ini
                dibuat dengan sebenar-benarnya dan dapat dipergunakan
                sebagaimana mestinya untuk kepentingan administrasi
                Kantor Urusan Agama (KUA) Kecamatan Karang Baru.
            </p>
        </div>

        {{-- TANDA TANGAN --}}
        <div class="signature-section">

            <p>Karang Baru, {{ $tanggalCetak }}</p>

            <p>
                <strong>Kepala KUA Kecamatan Karang Baru</strong>
            </p>

            <div class="signature-space"></div>

            <p class="signature-name">
                SYAHFUDDIN, S.Ag
            </p>

            <p style="margin-top: 2px;">
                NIP. 19701009 199905 1 001
            </p>

        </div>

    </div>

</body>
</html>
