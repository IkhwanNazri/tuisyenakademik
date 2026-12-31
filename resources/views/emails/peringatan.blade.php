{{-- Email: guna table dan style inline kerana Gmail/Outlook abaikan CSS moden --}}
<!DOCTYPE html>
<html lang="ms">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $isi['tajuk'] }}</title></head>
<body style="margin:0;padding:0;background:#F3EDFD;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F3EDFD;"><tr><td align="center" style="padding:24px 12px;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#FFFFFF;border-radius:20px;overflow:hidden;font-family:Poppins,Arial,sans-serif;color:#241A3D;">
    @if ($banner)
        <tr><td><img src="{{ $message->embedData($banner, 'banner.jpg', 'image/jpeg') }}" width="560" alt="{{ $isi['besar'] }}" style="display:block;width:100%;height:auto;border:0;"></td></tr>
    @else
        <tr><td style="background:#4A1A96;padding:22px 28px;color:#FFFFFF;font-size:17px;font-weight:bold;">Pusat Tuisyen Akademik Terbilang</td></tr>
    @endif
    <tr><td style="padding:28px;font-size:16px;line-height:1.6;">
        <p style="margin:0 0 16px;">{{ $isi['sapaan'] }}</p>
        <p style="margin:0 0 8px;font-size:24px;line-height:1.25;font-weight:bold;color:#4A1A96;">{{ $isi['besar'] }}</p>
        @foreach ($isi['baris'] as $baris)
            <p style="margin:0;">{{ $baris }}</p>
        @endforeach
        @if ($isi['nota'] ?? null)
            <p style="margin:18px 0 0;padding:12px 16px;background:#FFF3C4;border-radius:12px;">{{ $isi['nota'] }}</p>
        @endif
        <table role="presentation" cellpadding="0" cellspacing="0" style="margin-top:26px;"><tr><td style="background:#5B21B6;border-radius:999px;">
            <a href="{{ $isi['pautan'] }}" style="display:inline-block;padding:14px 30px;color:#FFFFFF;font-weight:bold;text-decoration:none;">{{ $isi['butang'] }}</a>
        </td></tr></table>
        <p style="margin:26px 0 0;font-size:13px;color:#6B6680;">Pusat Tuisyen Akademik Terbilang</p>
    </td></tr>
</table>
</td></tr></table>
</body>
</html>
