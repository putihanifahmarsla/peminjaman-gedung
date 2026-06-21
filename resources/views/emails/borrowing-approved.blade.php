<!DOCTYPE html>

<html>

<head>
    <meta charset="utf-8">
</head>

<body style="font-family: Arial, sans-serif; color:#334155; line-height:1.6;">

    <div style="max-width:600px; margin:auto; border:1px solid #e2e8f0;">

        <!-- Header -->
        <div style="padding:20px 25px;text-align:center;">

            <h2 style="margin:0;color:#0d100e;">
                SIPEGE PNP
            </h2>

            <p style="margin:4px 0;color:#64748b;">
                Sistem Peminjaman Gedung Politeknik Negeri Padang
            </p>

            <p style="margin:0;color:#64748b;">
                Politeknik Negeri Padang
            </p>

        </div>

        <hr style="border:none;border-top:2px solid #0d100e;margin:0;">

        <!-- Content -->
        <div style="padding:25px;">

            <p>
                Yth. <strong>{{ $borrowing->borrowing_name }}</strong>,
            </p>

            <p>
                Pengajuan peminjaman gedung yang Anda ajukan telah <strong>disetujui</strong> oleh pengelola.
            </p>

            <!-- Kode Pengajuan -->
            <div style="text-align:center; margin:30px 0;">

                <div style="font-size:13px; color:#64748b;">
                    KODE PENGAJUAN
                </div>

                <div
                    style="
                font-size:28px;
                font-weight:bold;
                color:#166534;
                letter-spacing:2px;
                margin-top:8px;
            ">
                    {{ $borrowing->borrowing_code }}
                </div>

            </div>

            <table style="width:100%; border-collapse:collapse;">

                <tr>
                    <td width="35%">
                        <strong>Gedung</strong>
                    </td>
                    <td>
                        {{ $borrowing->building->building_name }}
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>Tanggal</strong>
                    </td>
                    <td>
                        {{ \Carbon\Carbon::parse($borrowing->start_date)->translatedFormat('d F Y') }}
                    </td>
                </tr>

                <tr>
                    <td>
                        <strong>Status</strong>
                    </td>
                    <td>
                        <span style="color:#16a34a;font-weight:bold;">
                            Disetujui
                        </span>
                    </td>
                </tr>

            </table>

            <hr style="margin:25px 0;">

            <p>
                Silakan menggunakan gedung sesuai jadwal yang telah disetujui.
            </p>

            <p>
                Terima kasih telah menggunakan layanan SIPEGE.
            </p>

        </div>

        <!-- Footer -->
        <div
            style="
        background:#f8fafc;
        padding:12px;
        text-align:center;
        font-size:12px;
        color:#64748b;
        border-top:1px solid #e2e8f0;
    ">
            Email ini dikirim secara otomatis oleh SIPEGE PNP.
        </div>

    </div>
    ```

</body>

</html>
