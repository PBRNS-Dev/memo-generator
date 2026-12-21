<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formal Memo — {{ $memo->memo_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 20mm 22mm 20mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Georgia, "Times New Roman", Times, serif;
            color: #111827;
            background: #f3f4f6;
            margin: 0;
            padding: 20px;
        }

        .toolbar {
            max-width: 210mm;
            margin: 0 auto 16px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-family: Arial, Helvetica, sans-serif;
        }

        .btn {
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #111827;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background: #1e3a8a;
            border-color: #1e3a8a;
            color: #ffffff;
        }

        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 22mm;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            border-top: 6px solid #1e3a8a;
        }

        .header {
            text-align: center;
            border-bottom: 3px double #111827;
            padding-bottom: 14px;
            margin-bottom: 22px;
        }

        .org-title {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 0;
            color: #111827;
        }

        .doc-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #1e3a8a;
            margin-top: 6px;
        }

        .status-line {
            margin-top: 10px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-block;
            padding: 3px 12px;
            border: 1px solid #1e3a8a;
            color: #1e3a8a;
        }

        .meta-box {
            border: 1px solid #d1d5db;
            padding: 12px 16px;
            margin-bottom: 22px;
            background: #f9fafb;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .meta-table td {
            padding: 6px 8px;
            vertical-align: top;
        }

        .meta-label {
            width: 120px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            color: #374151;
        }

        .subject-bar {
            border-top: 1px solid #111827;
            border-bottom: 1px solid #111827;
            padding: 10px 0;
            margin-bottom: 20px;
            font-size: 15px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .memo-body {
            font-size: 14px;
            line-height: 1.75;
            color: #111827;
            min-height: 115mm;
            text-align: justify;
        }

        .memo-body p {
            margin: 0 0 12px 0;
        }

        .approval-block {
            margin-top: 32px;
            padding: 14px 16px;
            border: 1px solid #9ca3af;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #111827;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .signature-line {
            width: 180px;
            border-top: 1px solid #111827;
            padding-top: 4px;
            text-align: center;
            font-size: 11px;
            color: #4b5563;
        }

        .rejection-box {
            margin-top: 16px;
            padding: 10px 14px;
            border: 1px solid #fca5a5;
            background: #fef2f2;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            color: #991b1b;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .toolbar {
                display: none !important;
            }

            .sheet {
                width: 100%;
                min-height: auto;
                padding: 0;
                box-shadow: none;
                border-top: none;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('dashboard') }}" class="btn">&larr; Back to Registry</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">Print Formal Memo</button>
    </div>

    <div class="sheet">
        <div class="header">
            <h1 class="org-title">PADIBERAS NASIONAL BERHAD (BERNAS)</h1>
            <div class="doc-label">Executive Internal Memorandum</div>
            <div class="status-line">{{ strtoupper($memo->status ?? 'PENDING') }}</div>
        </div>

        <div class="meta-box">
            <table class="meta-table">
                <tr>
                    <td class="meta-label">Reference No.</td>
                    <td><strong>{{ $memo->memo_number }}</strong></td>
                    <td class="meta-label">Date</td>
                    <td>{{ optional($memo->created_at)->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td class="meta-label">From</td>
                    <td>{{ $memo->requester }}</td>
                    <td class="meta-label">Department</td>
                    <td>{{ $memo->department }}</td>
                </tr>
                <tr>
                    <td class="meta-label">To</td>
                    <td colspan="3">{{ $memo->target }}</td>
                </tr>
            </table>
        </div>

        <div class="subject-bar">
            SUBJECT: {{ $memo->title }}
        </div>

        <div class="memo-body">
            {!! $memo->body ?: '<p><em>No memo content provided.</em></p>' !!}
        </div>

        @if (in_array($memo->status, ['approved', 'rejected'], true))
            <div class="approval-block">
                <div>
                    <strong>{{ strtoupper($memo->status) }} BY:</strong>
                    {{ $memo->approver->name ?? 'Administrator' }}<br>
                    @if ($memo->approved_at)
                        <span style="color: #4b5563;">Date: {{ $memo->approved_at->format('d F Y, h:i A') }}</span>
                    @endif
                </div>
                <div class="signature-line">
                    Authorized Signatory
                </div>
            </div>
        @endif

        @if (($memo->status ?? '') === 'rejected' && !empty($memo->rejection_reason))
            <div class="rejection-box">
                <strong>Rejection Reason:</strong> {{ $memo->rejection_reason }}
            </div>
        @endif
    </div>
</body>
</html>