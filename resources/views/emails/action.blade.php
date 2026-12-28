<!DOCTYPE html>
<html lang="tr">
<body style="font-family: sans-serif; color: #16170f; line-height: 1.6;">
    <p>Merhaba,</p>
    <p>{{ $intro }}</p>
    <p><a href="{{ $url }}" style="display: inline-block; padding: 12px 22px; border-radius: 999px; background: #16170f; color: #f7f7f2; text-decoration: none;">{{ $action }}</a></p>
    <p>@isset($minutes)Link {{ $minutes }} dakika geçerli. @endisset Bu isteği sen yapmadıysan bu e-postayı yok sayabilirsin.</p>
    <p style="font-size: 13px; color: #5d5f52; word-break: break-all;">{{ $url }}</p>
</body>
</html>
