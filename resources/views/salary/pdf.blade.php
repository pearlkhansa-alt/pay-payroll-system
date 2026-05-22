<head>
    <meta charset="UTF-8">
    <title>Slip Gaji</title>

    {{-- GOOGLE FONT --}}
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@400&family=Lexend+Mega:wght@700&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family: "Lexend Deca", sans-serif;
            font-weight:400;
            background:#F6EAE0;
            color:#111827;
            font-size:12px;
        }

        .page{
            padding:32px;
        }

        /* ================= HEADER ================= */

        .header{
            width:100%;
            border-bottom:1.5px solid #9ca3af;
            padding-bottom:18px;
            margin-bottom:22px;
        }

        .header table{
            width:100%;
        }

        .company-name{
            font-size:24px;
            font-weight:bold;
            color:#1d4ed8;
            margin-bottom:8px;
        }

        .company-info{
            font-size:12px;
            color:#374151;
            line-height:1.7;
        }

        .slip-title{
            text-align:right;
            font-size:26px;
            font-family: "Lexend Mega", sans-serif;
            font-weight:700;
            color:#000000;
            letter-spacing:1px;
        }

        .slip-period{
            text-align:right;
            margin-top:8px;
            font-size:13px;
            color:#2563eb;
            font-weight:600;
        }

        /* ================= INFO KARYAWAN ================= */

        .employee-box{
            border:1px solid #9ca3af;
            border-radius:16px;
            padding:22px;
            margin-bottom:26px;
        }

        .employee-table{
            width:100%;
            border-collapse:collapse;
        }

        .employee-table td{
            vertical-align:top;
        }

        .employee-divider{
            width:1px;
            background:#9ca3af;
        }

        .info-item{
            margin-bottom:22px;
        }

        .label{
            color:#4b5563;
            font-size:12px;
            margin-bottom:4px;
        }

        .value{
            font-size:15px;
            font-weight:bold;
            color:#111827;
        }

        /* ================= SECTION TITLE ================= */

        .section-badge{
            display:inline-block;
            padding:6px 16px;
            border-radius:999px;
            font-size:13px;
            font-weight:bold;
            color:#F6EAE0;
            margin-bottom:12px;
        }

        .income{
            background:#FF0032;
        }

        .deduction{
            background:#6200D4;
            color:#F6EAE0;
        }

        /* ================= TABLE ================= */

        .salary-table{
            width:100%;
            border-collapse:collapse;
            margin-bottom:20px;
        }

        .salary-table td{
            padding:12px 10px;
            border-bottom:1px solid #d1d5db;
            font-size:13px;
        }

        .salary-table td:last-child{
            text-align:right;
            font-weight:bold;
        }

        .green{
            color:#16a34a;
        }

        .red{
            color:#ef4444;
        }

        /* ================= TOTAL ================= */

        .total-wrapper{
            border-top:1.5px dashed #9ca3af;
            margin-top:18px;
            padding-top:18px;
        }

        .total-box{
            border:1px solid #9ca3af;
            border-radius:14px;
            padding:18px 20px;
        }

        .total-table{
            width:100%;
        }

        .total-label{
            font-size:16px;
            font-weight:bold;
            color:#1f2937;
        }

        .total-value{
            text-align:right;
            font-size:26px;
            font-weight:bold;
            color:#1d4ed8;
        }

        /* ================= SIGN ================= */

        .sign-area{
            margin-top:36px;
            width:100%;
        }

        .sign-table{
            width:100%;
        }

        .sign-right{
            text-align:right;
        }

        .sign-date{
            color:#2563eb;
            font-size:13px;
            margin-top:4px;
        }

        .sign-name{
            margin-top:70px;
            font-weight:bold;
            font-size:13px;
        }

        .sign-line{
            width:180px;
            border-top:1px solid #6b7280;
            margin-top:8px;
            margin-left:auto;
        }

        /* ================= FOOTER ================= */

        .footer{
            margin-top:26px;
            border:1px solid #9ca3af;
            border-radius:14px;
            padding:16px 18px;
        }

        .footer table{
            width:100%;
        }

        .footer td{
            vertical-align:top;
            font-size:11px;
            color:#374151;
        }

        .footer-divider{
            width:1px;
            background:#9ca3af;
        }

        .printed{
            text-align:right;
        }

    </style>
</head>
<body>

<div class="page">

    {{-- ================= HEADER ================= --}}
    <div class="header">
        <table>
            <tr>
                <td>
                    <div class="company-name">
                        PT. Nama Perusahaan
                    </div>

                    <div class="company-info">
                        Jl. Contoh Alamat No. 1, Kota, Indonesia
                    </div>

                    <div class="company-info">
                        Telp: (021) 000-0000 &nbsp; | &nbsp; hr@perusahaan.com
                    </div>
                </td>

                <td style="text-align:right; vertical-align:top;">
                    <div class="slip-title">
                        SLIP GAJI
                    </div>

                    <div class="slip-period">
                        @php
                            $namaBulan = [
                                1=>'Januari',
                                2=>'Februari',
                                3=>'Maret',
                                4=>'April',
                                5=>'Mei',
                                6=>'Juni',
                                7=>'Juli',
                                8=>'Agustus',
                                9=>'September',
                                10=>'Oktober',
                                11=>'November',
                                12=>'Desember'
                            ];
                        @endphp

                        Periode:
                        {{ $namaBulan[$salary->bulan] }}
                        {{ $salary->tahun }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ================= INFO KARYAWAN ================= --}}
    <div class="employee-box">

        <table class="employee-table">
            <tr>

                <td width="48%">

                    <div class="info-item">
                        <div class="label">Nama Karyawan</div>
                        <div class="value">
                            {{ $salary->employee->name }}
                        </div>
                    </div>

                    <div class="info-item" style="margin-bottom:0;">
                        <div class="label">Jabatan</div>
                        <div class="value">
                            {{ $salary->employee->position ?? '-' }}
                        </div>
                    </div>

                </td>

                <td width="4%">
                    <div style="height:90px; border-left:1px solid #9ca3af; margin:auto;"></div>
                </td>

                <td width="48%">

                    <div class="info-item">
                        <div class="label">NIK</div>
                        <div class="value">
                            {{ $salary->employee->nik ?? '-' }}
                        </div>
                    </div>

                    <div class="info-item" style="margin-bottom:0;">
                        <div class="label">Departemen</div>
                        <div class="value">
                            {{ $salary->employee->department ?? '-' }}
                        </div>
                    </div>

                </td>

            </tr>
        </table>

    </div>

    {{-- ================= PENDAPATAN ================= --}}
    <div class="section-badge income">
        PENDAPATAN
    </div>

    <table class="salary-table">

        <tr>
            <td>Gaji Pokok</td>
            <td>
                Rp {{ number_format($salary->gaji_pokok,0,',','.') }}
            </td>
        </tr>

        <tr>
            <td>Tunjangan Makan</td>
            <td class="green">
                + Rp {{ number_format($salary->tunjangan_makan,0,',','.') }}
            </td>
        </tr>

        <tr>
            <td>Tunjangan Transportasi</td>
            <td class="green">
                + Rp {{ number_format($salary->tunjangan_transportasi,0,',','.') }}
            </td>
        </tr>

    </table>

    {{-- ================= POTONGAN ================= --}}
    <div class="section-badge deduction">
        POTONGAN
    </div>

    <table class="salary-table">

        <tr>
            <td>Potongan</td>
            <td class="red">
                - Rp {{ number_format($salary->potongan,0,',','.') }}
            </td>
        </tr>

    </table>

    {{-- ================= TOTAL ================= --}}
    <div class="total-wrapper">

        <div class="total-box">

            <table class="total-table">
                <tr>
                    <td class="total-label">
                        GAJI BERSIH DITERIMA
                    </td>

                    <td class="total-value">
                        Rp {{ number_format($salary->gaji_bersih,0,',','.') }}
                    </td>
                </tr>
            </table>

        </div>

    </div>

    {{-- ================= TTD ================= --}}
    <div class="sign-area">

        <table class="sign-table">
            <tr>

                <td></td>

                <td class="sign-right">

                    <div>Hormat kami,</div>

                    <div class="sign-date">
                        {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                    </div>

                    <div class="sign-name">
                        HRD / Manager
                    </div>

                    <div class="sign-line"></div>

                </td>

            </tr>
        </table>

    </div>

    {{-- ================= FOOTER ================= --}}
    <div class="footer">

        <table>
            <tr>

                <td width="60%">
                    Dokumen ini digenerate otomatis oleh sistem payroll.<br>
                    Tidak memerlukan tanda tangan basah.
                </td>

                <td width="5%"></td>

                <td class="printed">
                    Dicetak:<br>

                    <span style="color:#1d4ed8; font-weight:bold;">
                        {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
                    </span>
                </td>

            </tr>
        </table>

    </div>

</div>

</body>
</html>