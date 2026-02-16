<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Indicator Report - {{ $indicator->code }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #333; margin: 40px; }
        h1 { font-size: 20px; color: #1a1a2e; margin-bottom: 3px; }
        h2 { font-size: 14px; color: #4f46e5; margin-top: 25px; margin-bottom: 10px; }
        .subtitle { font-size: 10px; color: #888; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 25px; }
        .meta-grid { display: table; width: 100%; margin-bottom: 25px; }
        .meta-item { display: table-cell; width: 25%; padding: 12px; background: #f8f8fc; border-radius: 6px; }
        .meta-label { font-size: 9px; text-transform: uppercase; letter-spacing: 1px; color: #888; }
        .meta-value { font-size: 16px; font-weight: bold; color: #1a1a2e; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #1a1a2e; color: white; padding: 8px 12px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 8px 12px; border-bottom: 1px solid #eee; }
        tr:nth-child(even) { background: #fafafa; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 1px solid #eee; font-size: 9px; color: #aaa; }
    </style>
</head>
<body>
    <h1>{{ $indicator->code }} - {{ $indicator->title }}</h1>
    <div class="subtitle">SDG {{ $indicator->sdg->number }}: {{ $indicator->sdg->title }} | Generated {{ $date }}</div>

    @if($indicator->description)
        <p style="color: #666; line-height: 1.6;">{{ $indicator->description }}</p>
    @endif

    <div class="meta-grid">
        <div class="meta-item">
            <div class="meta-label">Unit</div>
            <div class="meta-value">{{ $indicator->unit ?? 'N/A' }}</div>
        </div>
        <div class="meta-item">
            <div class="meta-label">Target</div>
            <div class="meta-value">{{ $indicator->target_value ?? 'N/A' }}</div>
        </div>
        <div class="meta-item">
            <div class="meta-label">Target Year</div>
            <div class="meta-value">{{ $indicator->target_year ?? 'N/A' }}</div>
        </div>
        <div class="meta-item">
            <div class="meta-label">Progress</div>
            <div class="meta-value">{{ $indicator->progress_to_target ? round($indicator->progress_to_target, 1) . '%' : 'N/A' }}</div>
        </div>
    </div>

    <h2>Historical Data</h2>
    <table>
        <thead>
            <tr>
                <th>Year</th>
                <th>Value</th>
                <th>Unit</th>
                <th>Organization</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($indicator->dataPoints as $dp)
                <tr>
                    <td style="font-weight: bold;">{{ $dp->year }}</td>
                    <td>{{ number_format((float)$dp->value, 2) }}</td>
                    <td>{{ $dp->unit ?? $indicator->unit }}</td>
                    <td>{{ $dp->organization->name ?? 'N/A' }}</td>
                    <td style="font-size: 10px; color: #666;">{{ $dp->notes ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($indicator->organizations->isNotEmpty())
        <h2>Data Sources</h2>
        <ul>
            @foreach($indicator->organizations as $org)
                <li>{{ $org->name }} ({{ $org->type }})</li>
            @endforeach
        </ul>
    @endif

    <div class="footer">
        SDG Monitoring and Reporting System - Government of Timor-Leste
    </div>
</body>
</html>
