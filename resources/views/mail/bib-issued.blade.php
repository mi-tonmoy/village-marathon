@php
    $eventName = $settings->get('event_name', 'ভিলেজ ম্যারাথন ২০২৭');
    $eventDate = $settings->get('event_date', '১ মার্চ, ২০২৭');
    $venue = $settings->get('event_venue', 'কুয়াদা বাজার, মনিরামপুর, যশোর');
    $contactEmail = $settings->get('contact_email', 'contact@villagemarathon.org');
    $contactPhone = $settings->get('contact_phone', '+৮৮০ ১৯১৬ ০০৬ ৮৮৬');
@endphp
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>আপনার BIB নম্বর</title>
</head>
<body style="margin:0;padding:0;background:#f2f7f3;font-family:'Hind Siliguri','Segoe UI',Arial,sans-serif;color:#202820;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f2f7f3;padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background:#ffffff;border-radius:16px;overflow:hidden;border:1px solid #e4ece5;">
                    <tr>
                        <td style="background:#075b35;padding:28px 32px;">
                            <p style="margin:0;color:#ffffff;font-size:20px;font-weight:700;">{{ $eventName }}</p>
                            <p style="margin:6px 0 0;color:#a9e07f;font-size:13px;">একসাথে দৌড়াই, সুস্থ সমাজ গড়ি</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0;font-size:16px;">প্রিয় {{ $registration->full_name }},</p>
                            <p style="margin:12px 0 0;font-size:14px;line-height:1.7;color:#43504a;">
                                আপনার পেমেন্ট সফলভাবে যাচাই করা হয়েছে। {{ $eventName }}-এ অংশগ্রহণের জন্য আপনাকে আন্তরিক শুভেচ্ছা।
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:24px 0;background:#eaf6ec;border-radius:12px;border:1px dashed #078a45;">
                                <tr>
                                    <td align="center" style="padding:22px;">
                                        <p style="margin:0;font-size:12px;letter-spacing:1px;color:#075b35;text-transform:uppercase;">আপনার BIB নম্বর</p>
                                        <p style="margin:6px 0 0;font-size:38px;font-weight:800;letter-spacing:8px;color:#075b35;">{{ $registration->bib_number }}</p>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;color:#202820;">
                                <tr>
                                    <td style="padding:6px 0;color:#66736a;">রেস ক্যাটাগরি</td>
                                    <td style="padding:6px 0;text-align:right;font-weight:600;">{{ $registration->raceCategory?->name_bn }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;color:#66736a;">রেজিস্ট্রেশন কোড</td>
                                    <td style="padding:6px 0;text-align:right;font-weight:600;">{{ $registration->registration_code }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;color:#66736a;">ইভেন্ট তারিখ</td>
                                    <td style="padding:6px 0;text-align:right;font-weight:600;">{{ $eventDate }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;color:#66736a;">ভেন্যু</td>
                                    <td style="padding:6px 0;text-align:right;font-weight:600;">{{ $venue }}</td>
                                </tr>
                            </table>

                            <p style="margin:24px 0 0;font-size:13px;line-height:1.7;color:#66736a;">
                                রেসের দিন এই BIB নম্বরটি সঙ্গে রাখুন। যেকোনো প্রয়োজনে আমাদের সাথে যোগাযোগ করুন:
                                <br>ইমেইল: <a href="mailto:{{ $contactEmail }}" style="color:#078a45;">{{ $contactEmail }}</a>
                                <br>ফোন: <span style="color:#078a45;">{{ $contactPhone }}</span>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#f8fbf8;padding:20px 32px;border-top:1px solid #e4ece5;">
                            <p style="margin:0;font-size:12px;line-height:1.6;color:#8a978f;text-align:center;">
                                এটি একটি স্বয়ংক্রিয় ইমেইল। অনুগ্রহ করে এই ইমেইলটি সংরক্ষণ করুন। © {{ $settings->get('event_year', '2027') }} {{ $eventName }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>