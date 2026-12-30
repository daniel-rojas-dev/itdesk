<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Asset Sheet — {{ $asset->serial_number }}</title>
    <style>
        @page { margin: 32px 36px; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #18181b;
            margin: 0;
        }
        .header {
            background-color: #09090b;
            color: #ffffff;
            padding: 18px 22px;
            border-bottom: 4px solid #FF2D20;
            margin-bottom: 18px;
        }
        .header table { width: 100%; border-collapse: collapse; }
        .brand { font-size: 17px; font-weight: bold; }
        .subtitle { font-size: 10px; color: #a1a1aa; margin-top: 2px; }
        .serial-tag {
            text-align: right;
            font-family: DejaVu Sans Mono, monospace;
            font-size: 14px;
            font-weight: bold;
            color: #ffffff;
        }
        .section-title {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #52525b;
            border-bottom: 1px solid #d4d4d8;
            padding-bottom: 4px;
            margin: 16px 0 8px 0;
        }
        table.info { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        table.info td {
            padding: 6px 8px;
            border: 1px solid #e4e4e7;
            font-size: 9.5px;
        }
        table.info td.label {
            width: 24%;
            background-color: #f4f4f5;
            font-weight: bold;
            color: #3f3f46;
        }
        .notes-box {
            border: 1px solid #e4e4e7;
            background-color: #fafafa;
            padding: 10px 12px;
            font-size: 9.5px;
            color: #3f3f46;
        }
        table.data { width: 100%; border-collapse: collapse; margin-top: 6px; }
        table.data th {
            background-color: #18181b;
            color: #ffffff;
            font-size: 8px;
            text-transform: uppercase;
            text-align: left;
            padding: 7px 8px;
        }
        table.data td {
            padding: 7px 8px;
            border-bottom: 1px solid #e4e4e7;
            vertical-align: top;
            font-size: 9px;
        }
        table.data tr:nth-child(even) td { background-color: #fafafa; }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 7.5px;
            font-weight: bold;
            border-radius: 3px;
            text-transform: uppercase;
        }
        .b-critical { background-color: #fee2e2; color: #b91c1c; }
        .b-medium { background-color: #fef3c7; color: #92400e; }
        .b-low { background-color: #e0f2fe; color: #075985; }
        .b-open { background-color: #dbeafe; color: #1d4ed8; }
        .b-in_progress { background-color: #fef3c7; color: #92400e; }
        .b-resolved, .b-available { background-color: #dcfce7; color: #15803d; }
        .b-closed, .b-retired { background-color: #e4e4e7; color: #3f3f46; }
        .b-assigned { background-color: #dbeafe; color: #1d4ed8; }
        .b-maintenance { background-color: #fef3c7; color: #92400e; }
        .mono { font-family: DejaVu Sans Mono, monospace; }
        .footer {
            position: fixed;
            bottom: -16px;
            left: 0;
            right: 0;
            font-size: 8px;
            color: #71717a;
            border-top: 1px solid #e4e4e7;
            padding-top: 5px;
        }
        .footer table { width: 100%; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td>
                    <div class="brand">IT Desk Manager</div>
                    <div class="subtitle">Hardware Asset Technical Sheet &amp; Incident Record</div>
                </td>
                <td class="serial-tag">
                    {{ $asset->serial_number }}<br>
                    <span style="font-family: DejaVu Sans, sans-serif; font-size: 8.5px; font-weight: normal; color: #a1a1aa;">
                        {{ $asset->status->label() }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    <div class="section-title">Asset Specifications</div>
    <table class="info">
        <tr>
            <td class="label">Asset Name</td>
            <td>{{ $asset->name }}</td>
            <td class="label">Category</td>
            <td>{{ $asset->category->label() }}</td>
        </tr>
        <tr>
            <td class="label">Brand</td>
            <td>{{ $asset->brand ?? '—' }}</td>
            <td class="label">Model</td>
            <td>{{ $asset->model ?? '—' }}</td>
        </tr>
        <tr>
            <td class="label">Serial Number</td>
            <td class="mono"><strong>{{ $asset->serial_number }}</strong></td>
            <td class="label">Status</td>
            <td><span class="badge b-{{ $asset->status->value }}">{{ $asset->status->label() }}</span></td>
        </tr>
        <tr>
            <td class="label">Registered</td>
            <td>{{ $asset->created_at->format('M d, Y') }}</td>
            <td class="label">Total Tickets</td>
            <td><strong>{{ $asset->tickets->count() }}</strong></td>
        </tr>
    </table>

    <div class="section-title">Assignment &amp; Location</div>
    <table class="info">
        <tr>
            <td class="label">Assigned User</td>
            <td>
                @if($asset->assignedUser)
                    <strong>{{ $asset->assignedUser->name }}</strong> ({{ $asset->assignedUser->email }})
                @else
                    Unassigned / Department Shared
                @endif
            </td>
        </tr>
        <tr>
            <td class="label">Department</td>
            <td>{{ $asset->department?->name ?? '—' }}</td>
        </tr>
        <tr>
            <td class="label">Location</td>
            <td>{{ $asset->department?->location ?? '—' }}</td>
        </tr>
    </table>

    @if($asset->notes)
        <div class="section-title">Technical Notes</div>
        <div class="notes-box">{{ $asset->notes }}</div>
    @endif

    <div class="section-title">Incident History ({{ $asset->tickets->count() }})</div>
    <table class="data">
        <thead>
            <tr>
                <th style="width: 12%;">Code</th>
                <th style="width: 32%;">Issue</th>
                <th style="width: 16%;">Reporter</th>
                <th style="width: 13%;">Priority</th>
                <th style="width: 14%;">Status</th>
                <th style="width: 13%;">Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($asset->tickets as $ticket)
                <tr>
                    <td class="mono"><strong>{{ $ticket->ticket_code }}</strong></td>
                    <td>
                        <div>{{ $ticket->title }}</div>
                        <div style="color: #71717a; font-size: 8px;">Assignee: {{ $ticket->assignee?->name ?? 'Unassigned' }}</div>
                    </td>
                    <td>{{ $ticket->reporter->name }}</td>
                    <td><span class="badge b-{{ $ticket->priority->value }}">{{ $ticket->priority->label() }}</span></td>
                    <td><span class="badge b-{{ $ticket->status->value }}">{{ $ticket->status->label() }}</span></td>
                    <td>{{ $ticket->created_at->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 18px; color: #71717a;">
                        No support incidents have been reported for this asset.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <table>
            <tr>
                <td>Generated by {{ $generatedBy }} &bull; {{ $generatedAt->format('M d, Y H:i') }}</td>
                <td style="text-align: right;">IT Desk Manager &mdash; Asset Record</td>
            </tr>
        </table>
    </div>
</body>
</html>