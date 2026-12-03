<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Kontak Baru — Rise Community</title>
</head>
<body style="font-family: Arial, sans-serif; color: #101828; line-height: 1.6; margin: 0; padding: 24px; background-color: #f8fafc;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px;">
        <h2 style="margin: 0 0 16px; font-size: 18px; color: #0B2559;">Pesan Baru dari Halaman Kontak Rise Community</h2>

        <p style="margin: 0 0 8px;"><strong>Nama:</strong> {{ $senderName }}</p>
        <p style="margin: 0 0 8px;"><strong>Email:</strong> {{ $senderEmail }}</p>
        <p style="margin: 0 0 16px;"><strong>Subjek:</strong> {{ $subjectLine }}</p>

        <div style="border-top: 1px solid #e2e8f0; padding-top: 16px;">
            <p style="margin: 0 0 8px;"><strong>Isi Pesan:</strong></p>
            <p style="margin: 0; white-space: pre-line; color: #334155;">{{ $messageBody }}</p>
        </div>
    </div>
</body>
</html>
