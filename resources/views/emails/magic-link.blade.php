{{--
    Template email magic link (HTML polos, tanpa komponen markdown mail::*):
    project ini tidak mem-publish `vendor:publish --tag=laravel-mail`, sehingga
    namespace view `mail::` tidak terdaftar dan @component('mail::message')
    menyebabkan 500 ("No hint path defined for [mail]"). Jangan pakai komponen
    markdown sebelum view mail bawaan Laravel di-publish.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ __('mail.magicLink.subject') }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f8eded;font-family:Arial,Helvetica,sans-serif;color:#344054;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8eded;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;background-color:#ffffff;border:1px solid #eaecf0;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="padding:28px 32px 0 32px;text-align:center;">
                            <span style="font-size:15px;font-weight:700;letter-spacing:.04em;color:#101828;">{{ __('login.tenantName') }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px 28px 32px;font-size:15px;line-height:1.6;color:#344054;">
                            <p style="margin:0 0 12px 0;font-size:17px;font-weight:700;color:#101828;">{{ __('mail.magicLink.greeting', ['name' => $user->name]) }}</p>
                            <p style="margin:0 0 24px 0;">{{ __('mail.magicLink.intro') }}</p>

                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 auto 24px auto;">
                                <tr>
                                    <td align="center" style="border-radius:12px;background-color:#ea6267;">
                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                                           style="display:inline-block;padding:13px 28px;font-size:15px;font-weight:600;color:#ffffff;text-decoration:none;border-radius:12px;">
                                            {{ __('mail.magicLink.button') }}
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 10px 0;font-size:13px;color:#667085;">{{ __('mail.magicLink.expires') }}</p>
                            <p style="margin:0 0 18px 0;font-size:13px;word-break:break-all;">
                                <a href="{{ $url }}" style="color:#ea6267;text-decoration:underline;">{{ $url }}</a>
                            </p>
                            <p style="margin:0 0 18px 0;font-size:13px;color:#667085;">{{ __('mail.magicLink.ignore') }}</p>
                            <p style="margin:0;font-size:13px;color:#98a2b3;">{{ __('login.brandTagline') }} — {{ __('login.tenantName') }}</p>
                        </td>
                    </tr>
                </table>
                <p style="margin:16px 0 0 0;font-size:12px;color:#98a2b3;">{{ __('mail.magicLink.subcopy') }}</p>
            </td>
        </tr>
    </table>
</body>
</html>
