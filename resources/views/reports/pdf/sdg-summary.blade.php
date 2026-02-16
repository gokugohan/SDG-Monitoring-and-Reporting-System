<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>SDG Summary Report</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #333; margin: 40px; }
        h1 { font-size: 22px; color: #1a1a2e; margin-bottom: 5px; }
        .subtitle { font-size: 10px; color: #888; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 30px; }
        .global-score { background: #f0f0ff; padding: 15px 20px; border-radius: 8px; margin-bottom: 30px; }
        .global-score span { font-size: 24px; font-weight: bold; color: #4f46e5; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #1a1a2e; color: white; padding: 10px 12px; text-align: left; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; }
        td { padding: 10px 12px; border-bottom: 1px solid #eee; }
        tr:nth-child(even) { background: #fafafa; }
        .status-badge { padding: 3px 10px; border-radius: 12px; font-size: 9px; font-weight: bold; color: white; }
        .achieved { background: #28a745; }
        .challenges { background: #ffc107; color: #333; }
        .significant { background: #fd7e14; }
        .major { background: #dc3545; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 1px solid #eee; font-size: 9px; color: #aaa; }
    </style>
</head>
<body>
    <h1>SDG Progress Summary Report</h1>
    <div class="subtitle">Generated on {{ $date }} | SDG Monitoring System - Timor-Leste</div>

    <div class="global-score">
        Global Composite Score: <span>{{ $globalScore }}%</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>SDG</th>
                <th>Title</th>
                <th>Indicators</th>
                <th>Score</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sdgs as $sdg)
                @php
                    $class = match(true) {
                        $sdg['score'] >= 85 => 'achieved',
                        $sdg['score'] >= 65 => 'challenges',
                        $sdg['score'] >= 50 => 'significant',
                        default => 'major',
                    };
                @endphp
                <tr>
                    <td style="font-weight: bold;">Goal {{ $sdg['number'] }}</td>
                    <td>{{ $sdg['title'] }}</td>
                    <td>{{ $sdg['indicators_count'] }}</td>
                    <td style="font-weight: bold;">{{ number_format($sdg['score'], 1) }}%</td>
                    <td><span class="status-badge {{ $class }}">{{ $sdg['label'] }}</span></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        SDG Monitoring and Reporting System - Government of Timor-Leste | SDSN Scoring Methodology
    </div>
</body>
</html>
