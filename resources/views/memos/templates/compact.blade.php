<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compact Notice — {{ $memo->memo_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 14mm 14mm 14mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            background: #f3f4f6;
            margin: 0;
            padding: 16px;
        }

        .toolbar {
            max-width: 210mm;
            margin: 0 auto 12px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .btn {
            padding: 7px 12px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 5px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #111827;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background: #0f766e;
            border-color: #0f766e;
            color: #ffffff;
        }

        .sheet {
            width: 210mm;
            min-height: 148mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 14mm;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        .header {
            border-bottom: 2px solid #0f766e;
            padding-bottom: 8px;
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .org-title {
            font-size: 14px;
            font-weight: 700;
            margin: 0;
            color: #0f766e;
        }

        .doc-label {
            font-size: 11px;
            color: #4b5563;
            margin-top: 2px;
        }

        .status-badge {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 2px 8px;
            border-radius: 4px;
            background: #f0fdfa;
            border: 1px solid #0f766e;
            color: #0f766e;
        }

        .meta-strip {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            padding: 8px 10px;
            font-size: 11px;
            margin-bottom: 12px;
        }

        .meta-strip span {
            display: block;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            color: #6b7280;
            margin-bottom: 2px;
        }

        .subject-row {
            font-size: 13px;
            font-weight: 700;
            padding-bottom: 8px;
            border-bottom: 1px dashed #d1d5db;
            margin-bottom: 12px;
        }

        .memo-body {
            font-size: 12px;
            line-height: 1.5;
            color: #1f2937;
            min-height: 55mm;
        }

        .memo-body p {
            margin: 0 0 8px 0;
        }

        .footer-meta {
            margin-top: 16px;
            padding-top: 8px;
            border-top: 1px solid #e5e7eb;
            font-size: 10px;
            color: #4b5563;
        }

        .rejection-box {
            margin-top: 10px;
            padding: 8px 10px;
            border: 1px solid #fca5a5;
            background: #fef2f2;
            border-radius: 4px;
            font-size: 11px;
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
        <button type="button" onclick="window.print()" class="btn btn-primary">Print Compact Notice</button>
    </div>

    <div class="sheet">
        <div class="header">
            <div>
                <h1 class="org-title">BERNAS — Compact Internal Notice</h1>
                <div class="doc-label">Padiberas Nasional Berhad</div>
            </div>
            <span class="status-badge">{{ strtoupper($memo->status ?? 'PENDING') }}</span>
        </div>

        <div class="meta-strip">
            <div>
                <span>Memo No.</span>
                <strong>{{ $memo->memo_number }}</strong>
            </div>
            <div>
                <span>Date</span>
                {{ optional($memo->created_at)->format('d M Y') }}
            </div>
            <div>
                <span>From</span>
                {{ $memo->requester }}
            </div>
            <div>
                <span>Department</span>
                {{ $memo->department }}
            </div>
        </div>

        <div class="subject-row">
            To: {{ $memo->target }} &nbsp;|&nbsp; Subject: {{ $memo->title }}
        </div>

        <div class="memo-body">
            {!! $memo->body ?: '<p><em>No memo content provided.</em></p>' !!}
        </div>

        @if (in_array($memo->status, ['approved', 'rejected'], true))
            <div class="footer-meta">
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