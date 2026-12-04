@php
    $settings = app(\App\Services\SettingService::class);
    $eventName = $settings->get('event_name', 'ভিলেজ ম্যারাথন ২০২৭');
    $eventDate = $settings->get('event_date', '১ মার্চ, ২০২৭');
    $venue = $settings->get('event_venue', 'কুয়াদা বাজার, মনিরামপুর, যশোর');
@endphp
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>নিবন্ধন রিপোর্ট — {{ $eventName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Hind Siliguri', 'Segoe UI', Arial, sans-serif;
            color: #202820;
            background: #f2f7f3;
            font-size: 12px;
        }
        .toolbar {
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #075b35;
            color: #fff;
            padding: 12px 24px;
        }
        .toolbar a, .toolbar button {
            border: 0;
            border-radius: 8px;
            padding: 8px 16px;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }
        .toolbar button { background: #79c84a; color: #08351f; }
        .toolbar a { background: rgba(255,255,255,0.14); color: #fff; }
        .sheet {
            max-width: 1000px;
            margin: 24px auto;
            background: #fff;
            border: 1px solid #e4ece5;
            border-radius: 14px;
            padding: 32px;
        }
        .head { display: flex; justify-content: space-between; gap: 16px; border-bottom: 2px solid #075b35; padding-bottom: 16px; }
        .head h1 { margin: 0; font-size: 22px; color: #075b35; }
        .head p { margin: 4px 0 0; color: #66736a; font-size: 12px; }
        .brand { text-align: right; color: #66736a; font-size: 11px; }
        .summary { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin: 20px 0; }
        .summary .box { background: #f8fbf8; border: 1px solid #e4ece5; border-radius: 10px; padding: 12px; }
        .summary .box .label { color: #66736a; font-size: 11px; }
        .summary .box .value { font-size: 18px; font-weight: 700; color: #075b35; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: #075b35;
            color: #fff;
            text-align: left;
            font-size: 11px;
            padding: 8px 6px;
            white-space: nowrap;
        }
        tbody td { padding: 7px 6px; border-bottom: 1px solid #eef3ef; font-size: 11px; }
        tbody tr:nth-child(even) { background: #f8fbf8; }
        .status-approved { color: #078a45; font-weight: 600; }
        .status-rejected { color: #b42318; font-weight: 600; }
        .status-pending { color: #b54708; font-weight: 600; }
        .foot { margin-top: 20px; display: flex; justify-content: space-between; color: #8a978f; font-size: 10px; border-top: 1px solid #e4ece5; padding-top: 10px; }
        .empty { text-align: center; color: #66736a; padding: 24px; }
        @media print {
            body { background: #fff; }
            .toolbar { display: none; }
            .sheet { margin: 0; border: 0; border-radius: 0; padding: 0; max-width: none; }
            thead th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            tbody tr:nth-child(even) { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <div>
            <strong>নিবন্ধন রিপোর্ট</strong>
            <span style="opacity:.75;">— প্রিন্ট ডায়ালগ থেকে “Save as PDF” নির্বাচন করুন</span>
        </div>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('admin.registrations.index', request()->query()) }}">← ফিরে যান</a>
            <button type="button" onclick="window.print()">প্রিন্ট / PDF</button>
        </div>
    </div>

    <div class="sheet">
        <div class="head">
            <div>
                <h1>{{ $eventName }} — নিবন্ধন রিপোর্ট</h1>
                <p>{{ $eventDate }} · {{ $venue }}</p>
            </div>
            <div class="brand">
                রিপোর্ট তৈরি: {{ bangla_datetime($generatedAt) }}<br>
                মোট রেকর্ড: {{ bangla_number($total) }}
            </div>
        </div>

        <div class="summary">
            <div class="box">
                <div class="label">মোট নিবন্ধন</div>
                <div class="value">{{ bangla_number($total) }}</div>
            </div>
            <div class="box">
                <div class="label">অনুমোদিত</div>
                <div class="value">{{ bangla_number($approvedCount) }}</div>
            </div>
            <div class="box">
                <div class="label">মোট আদায়</div>
                <div class="value">{{ taka($collected) }}</div>
            </div>
            <div class="box">
                <div class="label">ফিল্টার</div>
                <div class="value" style="font-size:12px;font-weight:600;">
                    {{ $filters['status'] ? ($filters['status'] === 'approved' ? 'অনুমোদিত' : ($filters['status'] === 'rejected' ? 'বাতিল' : 'অপেক্ষমাণ')) : 'সব' }}
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>কোড</th>
                    <th>নাম</th>
                    <th>ক্যাটাগরি</th>
                    <th>মোবাইল</th>
                    <th>ফি</th>
                    <th>স্ট্যাটাস</th>
                    <th>BIB</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($registrations as $index => $registration)
                    <tr>
                        <td>{{ bangla_number($index + 1) }}</td>
                        <td style="font-family:Inter,sans-serif;">{{ $registration->registration_code }}</td>
                        <td>{{ $registration->full_name }}</td>
                        <td>{{ $registration->raceCategory?->name_bn }}</td>
                        <td style="font-family:Inter,sans-serif;">{{ bangla_number($registration->phone) }}</td>
                        <td>{{ taka($registration->amount) }}</td>
                        <td class="status-{{ $registration->payment_status }}">{{ $registration->status_label }}</td>
                        <td style="font-family:Inter,sans-serif;">{{ $registration->bib_number ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty">কোনো নিবন্ধন পাওয়া যায়নি।</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="foot">
            <span>{{ $eventName }} — প্রশাসনিক রিপোর্ট</span>
            <span>স্বয়ংক্রিয়ভাবে তৈরি</span>
        </div>
    </div>

    <script>
        window.addEventListener('load', function () {
            window.setTimeout(function () { window.print(); }, 700);
        });
    </script>
</body>
</html>