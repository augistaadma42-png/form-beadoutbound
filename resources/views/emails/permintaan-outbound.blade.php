
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permintaan Outbound Baru</title>
</head>
<body style="margin: 0; padding: 20px; background-color: #f4f6f9; font-family: Arial, sans-serif; color: #333;">

    <table width="100%" cellpadding="0" cellspacing="0" style="max-width: 600px; margin: auto; background-color: #ffffff; border-radius: 8px; overflow: hidden;">

        <!-- Header -->
        <tr>
            <td style="background-color: #12366b; padding: 25px; text-align: center;">
                <h1 style="margin: 0; color: #ffffff; font-size: 24px;">
                    BeAD OUTBOUND
                </h1>
                <p style="margin: 8px 0 0; color: #ffffff; font-size: 14px;">
                    Notifikasi Permintaan Outbound
                </p>
            </td>
        </tr>

        <!-- Isi Email -->
        <tr>
            <td style="padding: 30px;">
                <h2 style="margin-top: 0; color: #12366b; font-size: 20px;">
                    Permintaan Outbound Baru!
                </h2>

                <p style="font-size: 14px; line-height: 1.6;">
                    Halo Admin BeAD Outbound,
                </p>

                <p style="font-size: 14px; line-height: 1.6;">
                    Terdapat permintaan outbound baru yang telah dikirimkan melalui website Form.
                    Berikut adalah detail informasi permintaan:
                </p>

                <!-- Detail Permintaan -->
                <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse: collapse; font-size: 14px;">

                    <tr style="background-color: #f4f6f9;">
                        <td width="40%" style="font-weight: bold;">Nama </td>
                        <td>{{ $permintaan->nama }}</td>
                    </tr>

                    <tr>
                        <td style="font-weight: bold;">Perusahaan</td>
                        <td>{{ $permintaan->perusahaan }}</td>
                    </tr>

                   <tr style="background-color: #f4f6f9;">
                        <td style="font-weight: bold;">Nomor WhatsApp</td>
                        <td>
                            <a href="https://wa.me/{{ str_starts_with(preg_replace('/\D/', '', $permintaan->whatsapp), '0') ? '62' . substr(preg_replace('/\D/', '', $permintaan->whatsapp), 1) : preg_replace('/\D/', '', $permintaan->whatsapp) }}"
                                style="color: #12366b; text-decoration: none; font-weight: bold;">
                                {{ $permintaan->whatsapp }}
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td style="font-weight: bold;">Jumlah Peserta</td>
                        <td>{{ $permintaan->jumlah_peserta }} orang</td>
                    </tr>
                    <tr style="background-color: #f4f6f9;">
                        <td style="font-weight: bold;">Tanggal Mulai Acara</td>
                        <td>{{ \Carbon\Carbon::parse($permintaan->tanggal_mulai)->format('d-m-Y') }}</td>
                    </tr>

                    <tr>
                        <td style="font-weight: bold;">Tanggal Selesai Acara</td>
                        <td>{{ \Carbon\Carbon::parse($permintaan->tanggal_selesai)->format('d-m-Y') }}</td>
                    </tr>

                    <tr style="background-color: #f4f6f9;">
                        <td style="font-weight: bold;">Lokasi Outbound</td>
                        <td>{{ $namaLokasi }}</td>
                    </tr>

                    <tr>
                        <td style="font-weight: bold;">Tanggal Permintaan</td>
                        <td>{{ $permintaan->created_at->format('d-m-Y H:i') }}</td>
                    </tr>

                </table>

                <p style="margin-top: 25px; font-size: 14px; line-height: 1.6; text-align: center;">
                    Silakan periksa detail permintaan tersebut melalui dashboard admin.
                </p>

                <p style="font-size: 14px; line-height: 1.6; text-align: center">
                    Terima kasih.
                </p>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="background-color: #f4f6f9; padding: 18px; text-align: center;">
                <p style="margin: 0; font-size: 12px; color: #666;">
                    Email ini dikirim secara otomatis oleh sistem Form.
                </p>
                <p style="margin: 8px 0 0; font-size: 12px; color: #888;">
                    &copy; {{ date('Y') }} BeAD Outbound
                </p>
            </td>
        </tr>

    </table>

</body>
</html>
