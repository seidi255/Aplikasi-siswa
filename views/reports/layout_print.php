<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $title ?? 'Laporan' ?>
    </title>
    <!-- Use Bootstrap for consistent basic styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff;
            color: #000;
            font-family: 'Times New Roman', Times, serif;
            /* Formal font for reports */
        }

        .report-header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .report-header h1 {
            font-size: 24px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
        }

        .report-header p {
            margin: 5px 0 0;
            font-size: 14px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .table th,
        .table td {
            border: 1px solid #000;
            padding: 8px;
        }

        .table th {
            background-color: #f0f0f0 !important;
            /* Force print background */
            -webkit-print-color-adjust: exact;
            text-align: center;
            font-weight: bold;
        }

        .footer-signature {
            margin-top: 50px;
            display: flex;
            justify-content: flex-end;
        }

        .signature-box {
            text-align: center;
            width: 250px;
        }

        .signature-line {
            margin-top: 80px;
            border-bottom: 1px solid #000;
        }

        /* Screen only elements */
        @media screen {
            .no-print {
                display: block;
            }

            .print-only {
                display: none;
            }

            .report-container {
                max-width: 210mm;
                /* A4 width */
                margin: 20px auto;
                padding: 20px;
                background: white;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }
        }

        /* Print specific styles */
        @media print {
            @page {
                size: A4;
                margin: 20mm;
            }

            body {
                margin: 0;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }

            .print-only {
                display: block !important;
            }

            .report-container {
                width: 100%;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }

            .btn,
            header,
            footer,
            nav,
            .sidebar {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <!-- Control Bar (Screen Only) -->
    <div class="container mt-3 mb-3 no-print">
        <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded border">
            <div>
                <a href="<?= BASE_URL ?>/reports" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Kembali ke
                    Pusat Laporan</a>
            </div>
            <div>
                <button onclick="window.print()" class="btn btn-primary fw-bold"><i class="bi bi-printer"></i> Cetak
                    Laporan (PDF)</button>
            </div>
        </div>
    </div>

    <!-- Report Content -->
    <div class="report-container">
        <!-- Header -->
        <div class="report-header">
            <h1>SEKOLAH MENENGAH ATAS (SMA) CONTOH</h1>
            <p>Jl. Pendidikan No. 123, Kota Pelajar, Indonesia</p>
            <p>Telp: (021) 1234567 | Email: info@smacontoh.sch.id</p>
        </div>

        <!-- Title -->
        <div class="text-center mb-4">
            <h3 class="fw-bold text-uppercase">
                <?= $reportTitle ?? 'Laporan' ?>
            </h3>
            <p class="mb-0">
                <?= $reportSubtitle ?? '' ?>
            </p>
        </div>

        <!-- Content -->
        <?= $content ?? '' ?>

        <!-- Signature -->
        <div class="footer-signature">
            <div class="signature-box">
                <p>Kota Pelajar,
                    <?= date('d F Y') ?>
                </p>
                <p>Kepala Sekolah</p>
                <div class="signature-line"></div>
                <p class="fw-bold">( ....................................... )</p>
                <p>NIP. ...........................</p>
            </div>
        </div>
    </div>

</body>

</html>