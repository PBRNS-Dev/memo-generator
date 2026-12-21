<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memo — {{ $memo->memo_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 18mm 20mm 18mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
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
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }

        .sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 20mm;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }

        .header {
            border-bottom: 2px solid #111827;
            padding-bottom: 12px;
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .org-title {
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .doc-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            color: #374151;
            margin-top: 4px;
        }

        .status-badge {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 999px;
            border: 1px solid #9ca3af;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .meta-table td {
            padding: 6px 8px;
            vertical-align: top;
            border-bottom: 1px solid #e5e7eb;
        }

        .meta-label {
            width: 120px;
            font-weight: 700;
            color: #374151;
        }

        .memo-body {
            font-size: 14px;
            line-height: 1.6;
            color: #111827;
            margin-top: 16px;
            min-height: 120mm;
        }

        .memo-body p {
            margin: 0 0 10px 0;
        }

        .rejection-box {
            margin-top: 16px;
            padding: 10px 12px;
            border: 1px solid #fca5a5;
            background: #fef2f2;
            border-radius: 6px;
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
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ route('dashboard') }}" class="btn">&larr; Back to Registry</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">Print A4 Memo</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div>
                <h1 class="org-title">PADIBERAS NASIONAL BERHAD (BERNAS)</h1>
                <div class="doc-label">Internal Memorandum</div>
            </div>
            <span class="status-badge">{{ strtoupper($memo->status ?? 'PENDING') }}</span>
        </div>

        <table class="meta-table">
            <tr>
                <td class="meta-label">Memo No.</td>
                <td><strong>{{ $memo->memo_number }}</strong></td>
                <td class="meta-label">Date</td>
                <td>{{ optional($memo->created_at)->format('d M Y') }}</td>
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
            <tr>
                <td class="meta-label">Subject</td>
                <td colspan="3"><strong>{{ $memo->title }}</strong></td>
            </tr>
        </table>

        <div class="memo-body">
            {!! $memo->body ?: '<p><em>No memo content provided.</em></p>' !!}
        </div>

        @if (in_array($memo->status, ['approved', 'rejected'], true))
            <div style="margin-top: 28px; padding-top: 12px; border-top: 1px solid #d1d5db; font-size: 12px; color: #374151;">
                <strong>{{ strtoupper($memo->status) }} BY:</strong>
                {{ $memo->approver->name ?? 'Administrator' }}
                @if ($memo->approved_at)
                    &middot; <strong>DATE:</strong> {{ $memo->approved_at->format('d M Y, h:i A') }}
                @endif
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