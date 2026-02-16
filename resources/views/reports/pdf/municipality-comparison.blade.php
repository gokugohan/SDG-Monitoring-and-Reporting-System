<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Municipality Comparison Report</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 10px; color: #333; margin: 30px; }
        h1 { font-size: 18px; color: #1a1a2e; margin-bottom: 3px; }
        .subtitle { font-size: 9px; color: #888; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #1a1a2e; color: white; padding: 6px 8px; text-align: center; font-size: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        th:first-child { text-align: left; }
        td { padding: 6px 8px; border-bottom: 1px solid #eee; text-align: center; font-size: 9px; }
        td:first-child { text-align: left; font-weight: bold; font-size: 10px; }
        tr:nth-child(even) { background: #fafafa; }
        .score-high { background: #dcfce7; color: #166534; font-weight: bold; }
        .score-mid { background: #fef9c3; color: #854d0e; font-weight: bold; }
        .score-low { background: #fee2e2; color: #991b1b; font-weight: bold; }
        .score-none { color: #999; }
        .footer { margin-top: 20px; padding-top: 10px; border-top: 1px solid #eee; font-size: 8px; color: #aaa; }
        .legend { margin-top: 15px; font-size: 8px; color: #666; }
        .legend span { display: inline-block; width: 12px; height: 12px; border-radius: 2px; vertical-align: middle; margin-right: 4px; }
    </style>
</head>
<body>
    <h1>Municipality SDG Performance Comparison</h1>
    <div class="subtitle">Government of Timor-Leste | Generated {{ $date }}</div>

    <table>
        <thead>
            <tr>
                <th style="min-width: 100px;">Municipality</th>
                @foreach($sdgs as $sdg)
                    <th>SDG {{ $sdg->number }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($municipalities as $muni)
                <tr>
                    <td>{{ $muni['name'] }}</td>
                    @foreach($sdgs as $sdg)
                        @php
                            $score = $muni['scores'][$sdg->number] ?? 0;
                            $class = 'score-none';
                            if ($score >= 65) $class = 'score-high';
                            elseif ($score >= 50) $class = 'score-mid';
                            elseif ($score > 0) $class = 'score-low';
                        @endphp
                        <td class="{{ $class }}">
                            {{ $score > 0 ? round($score, 1) : '-' }}
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="legend">
        <span style="background: #dcfce7;"></span> 65%+ On Track
        <span style="background: #fef9c3; margin-left: 15px;"></span> 50-64% Needs Attention
        <span style="background: #fee2e2; margin-left: 15px;"></span> Below 50% At Risk
    </div>

    <div class="footer">
        SDG Monitoring and Reporting System - Government of Timor-Leste
    </div>
</body>
</html>
