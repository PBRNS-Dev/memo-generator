<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Memo — {{ $memo->memo_number }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 18mm 18mm 18mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #111827;
            background: #f3f4f6;
            margin: 0;
            padding: 24px;
            line-height: 1.5;
        }

        .toolbar {
            max-width: 210mm;
            margin: 0 auto 16px auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .btn {
            display: inline-block;
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #111827;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }

        .a4-sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #ffffff;
            padding: 20mm;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }

        .memo-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #111827;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .org-title {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin: 0 0 4px 0;
        }

        .org-subtitle {
            font-size: 12px;
            color: #4b5563;
            margin: 0;
        }

        .memo-ref {
            text-align: right;
            font-size: 13px;
        }

        .status-badge {
            display: inline-block;
            margin-top: 6px;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            border-radius: 4px;
            border: 1px solid #9ca3af;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
            font-size: 13.5px;
        }

        .meta-table td {
            padding: 5px 4px;
            vertical-align: top;
        }

        .meta-label {
            width: 120px;
            font-weight: 700;
            color: #111827;
        }

        .meta-colon {
            width: 14px;
            font-weight: 700;
        }

        .divider {
            border: 0;
            border-top: 1px solid #d1d5db;
            margin: 16px 0;
        }

        .memo-body {
            font-size: 14px;
            color: #111827;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .memo-body p {
            margin: 0 0 10px 0;
        }

        .memo-body ul,
        .memo-body ol {
            margin: 0 0 10px 0;
            padding-left: 24px;
        }

        .memo-body img {
            max-width: 100%;
            height: auto;
        }

        .approval-box {
            margin-top: 32px;
            padding-top: 14px;
            border-top: 1px dashed #9ca3af;
            font-size: 12.5px;
            color: #374151;
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }

            .toolbar {
                display: none !important;
            }

            .a4-sheet {
                width: 100%;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a href="{{ url()->previous() }}" class="btn">&larr; Back</a>
        <button type="button" class="btn btn-primary" onclick="window.print()">Print A4 Memo</button>
    </div>

    <div class="a4-sheet">
        <div class="memo-header">
            <div>
                <h1 class="org-title">PADIBERAS NASIONAL BERHAD (BERNAS)</h1>
                <p class="org-subtitle">Internal Memorandum — {{ $memo->department }}</p>
            </div>
            <div class="memo-ref">
                <div><strong>Memo No:</strong> {{ $memo->memo_number }}</div>
                <div><strong>Date:</strong> {{ $memo->created_at?->format('d M Y') ?? now()->format('d M Y') }}</div>
                <span class="status-badge">{{ $memo->status }}</span>
            </div>
        </div>

        <table class="meta-table">
            <tr>
                <td class="meta-label">To / Target</td>
                <td class="meta-colon">:</td>
                <td>{{ $memo->target }}</td>
            </tr>
            <tr>
                <td class="meta-label">From</td>
                <td class="meta-colon">:</td>
                <td>{{ $memo->requester }} ({{ $memo->department }})</td>
            </tr>
            <tr>
                <td class="meta-label">Subject</td>
                <td class="meta-colon">:</td>
                <td><strong>{{ $memo->title }}</strong></td>
            </tr>
        </table>

        <hr class="divider">

        <div class="memo-body">
            {!! $memo->body !!}
        </div>

        <div class="approval-box">
            <strong>Status:</strong> {{ ucfirst($memo->status) }}
            @if(!empty($memo->approved_at))
                &nbsp;|&nbsp; <strong>Approved At:</strong> {{ \Illuminate\Support\Carbon::parse($memo->approved_at)->format('d M Y, h:i A') }}
            @endif
            @if(!empty($memo->rejection_reason) && $memo->status === 'rejected')
                <div style="margin-top: 6px; color: #991b1b;">
                    <strong>Rejection Reason:</strong> {{ $memo->rejection_reason }}
                </div>
            @endif
        </div>
    </div>
</body>
</html>