<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $projectName }} — giriş məlumatlarınız</title>
</head>
<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial,Helvetica,sans-serif;color:#111827;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f4f6;padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">
                <tr>
                    <td style="background:#1e1b4b;padding:20px 28px;color:#ffffff;font-size:18px;font-weight:bold;">
                        {{ $projectName }} — giriş məlumatlarınız
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px;font-size:15px;line-height:1.6;">
                        <p style="margin:0 0 16px;">Salam{{ $recipientName ? ', ' . $recipientName : '' }}!</p>
                        <p style="margin:0 0 20px;"><strong>{{ $projectName }}</strong> sisteminə giriş üçün məlumatlarınız aşağıdadır.</p>

                        <p style="margin:0 0 24px;text-align:center;">
                            <a href="{{ $loginUrl }}" target="_blank"
                               style="display:inline-block;background:#4f46e5;color:#ffffff;text-decoration:none;padding:12px 28px;border-radius:8px;font-weight:bold;">
                                Sistemə daxil ol
                            </a>
                        </p>

                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;">
                            <tr>
                                <td style="padding:12px 16px;color:#6b7280;width:130px;">Giriş linki</td>
                                <td style="padding:12px 16px;word-break:break-all;"><a href="{{ $loginUrl }}" style="color:#4f46e5;">{{ $loginUrl }}</a></td>
                            </tr>
                            <tr>
                                <td style="padding:12px 16px;color:#6b7280;border-top:1px solid #e5e7eb;">İstifadəçi adı</td>
                                <td style="padding:12px 16px;border-top:1px solid #e5e7eb;font-family:Consolas,monospace;">{{ $username }}</td>
                            </tr>
                            <tr>
                                <td style="padding:12px 16px;color:#6b7280;border-top:1px solid #e5e7eb;">Parol</td>
                                <td style="padding:12px 16px;border-top:1px solid #e5e7eb;font-family:Consolas,monospace;">{{ $password }}</td>
                            </tr>
                        </table>

                        @if($note)
                            <p style="margin:20px 0 0;white-space:pre-line;">{{ $note }}</p>
                        @endif

                        <p style="margin:20px 0 0;padding:12px 16px;background:#fffbeb;border:1px solid #fde68a;border-radius:8px;font-size:14px;color:#92400e;">
                            Təhlükəsizlik üçün ilk girişdən sonra parolu dəyişməyiniz tövsiyə olunur. Bu məktubu başqası ilə paylaşmayın.
                        </p>

                        <p style="margin:24px 0 0;">Hörmətlə,<br>RS Code komandası</p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:16px 28px;background:#f9fafb;border-top:1px solid #e5e7eb;font-size:12px;color:#6b7280;">
                        Suallarınız üçün bu məktuba cavab yaza və ya info@rs-code.az ünvanına müraciət edə bilərsiniz.
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
