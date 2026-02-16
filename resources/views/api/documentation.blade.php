<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SDG API Documentation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 font-sans">
    <div class="max-w-4xl mx-auto py-16 px-6">
        <div class="mb-12">
            <h1 class="text-4xl font-black tracking-tight mb-2">SDG Monitoring API</h1>
            <p class="text-gray-500 text-sm">Public REST API v1 for accessing SDG data for Timor-Leste</p>
            <div class="mt-4 flex gap-3">
                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold">v1.0</span>
                <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-bold">Rate Limit: 60 req/min</span>
                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">Read-Only</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-gray-200 p-8 mb-8">
            <h2 class="text-lg font-black uppercase tracking-tight mb-1">Base URL</h2>
            <code class="text-indigo-600 bg-indigo-50 px-4 py-2 rounded-lg block mt-3 text-sm font-bold">{{ url('/api/v1') }}</code>
        </div>

        @php
            $endpoints = [
                [
                    'method' => 'GET',
                    'path' => '/sdgs',
                    'description' => 'List all 17 SDGs with composite scores and indicator counts.',
                    'params' => [],
                ],
                [
                    'method' => 'GET',
                    'path' => '/sdgs/{id}',
                    'description' => 'Get a single SDG with its indicators.',
                    'params' => [],
                ],
                [
                    'method' => 'GET',
                    'path' => '/indicators',
                    'description' => 'List indicators with optional filters.',
                    'params' => [
                        ['name' => 'sdg_id', 'type' => 'integer', 'desc' => 'Filter by SDG ID'],
                        ['name' => 'status', 'type' => 'string', 'desc' => 'Filter by status name (e.g. "SDG Achieved")'],
                        ['name' => 'category', 'type' => 'string', 'desc' => 'Filter by category name'],
                        ['name' => 'per_page', 'type' => 'integer', 'desc' => 'Results per page (default 25)'],
                    ],
                ],
                [
                    'method' => 'GET',
                    'path' => '/indicators/{id}',
                    'description' => 'Get a single indicator with SDG, status, category, and organizations.',
                    'params' => [],
                ],
                [
                    'method' => 'GET',
                    'path' => '/municipalities',
                    'description' => 'List all municipalities.',
                    'params' => [],
                ],
                [
                    'method' => 'GET',
                    'path' => '/municipalities/{id}',
                    'description' => 'Get a municipality with SDG scores.',
                    'params' => [],
                ],
                [
                    'method' => 'GET',
                    'path' => '/data-points',
                    'description' => 'List approved data points with filters.',
                    'params' => [
                        ['name' => 'indicator_id', 'type' => 'integer', 'desc' => 'Filter by indicator ID'],
                        ['name' => 'year', 'type' => 'integer', 'desc' => 'Filter by year'],
                        ['name' => 'municipality_id', 'type' => 'integer', 'desc' => 'Filter by municipality ID'],
                        ['name' => 'per_page', 'type' => 'integer', 'desc' => 'Results per page (default 25)'],
                    ],
                ],
                [
                    'method' => 'GET',
                    'path' => '/data-points/{id}',
                    'description' => 'Get a single approved data point.',
                    'params' => [],
                ],
            ];
        @endphp

        <div class="space-y-6">
            @foreach($endpoints as $ep)
                <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                    <div class="px-8 py-5 flex items-center gap-4 border-b border-gray-100">
                        <span class="px-3 py-1 bg-emerald-600 text-white rounded-lg text-xs font-black">{{ $ep['method'] }}</span>
                        <code class="text-sm font-bold text-gray-800">/api/v1{{ $ep['path'] }}</code>
                    </div>
                    <div class="px-8 py-5">
                        <p class="text-sm text-gray-600 mb-4">{{ $ep['description'] }}</p>
                        @if(count($ep['params']) > 0)
                            <div class="text-xs font-black uppercase text-gray-400 tracking-widest mb-3">Query Parameters</div>
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-100">
                                        <th class="text-left py-2 text-xs font-bold text-gray-400 w-1/4">Parameter</th>
                                        <th class="text-left py-2 text-xs font-bold text-gray-400 w-1/6">Type</th>
                                        <th class="text-left py-2 text-xs font-bold text-gray-400">Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ep['params'] as $param)
                                        <tr class="border-b border-gray-50">
                                            <td class="py-2"><code class="text-indigo-600 font-bold">{{ $param['name'] }}</code></td>
                                            <td class="py-2 text-gray-500">{{ $param['type'] }}</td>
                                            <td class="py-2 text-gray-600">{{ $param['desc'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12 bg-gray-900 rounded-2xl p-8 text-white">
            <h2 class="text-lg font-black uppercase tracking-tight mb-4">Example Request</h2>
            <code class="text-emerald-400 text-sm block">curl {{ url('/api/v1/sdgs') }}</code>
            <div class="mt-6">
                <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-3">Example Response</h3>
                <pre class="text-xs text-gray-300 overflow-x-auto"><code>{
  "data": [
    {
      "id": 1,
      "number": 1,
      "title": "No Poverty",
      "score": 62.5,
      "performance_label": "Significant Challenges",
      "indicators_count": 8
    }
  ]
}</code></pre>
            </div>
        </div>

        <div class="mt-8 text-center text-xs text-gray-400">
            SDG Monitoring and Reporting System - Government of Timor-Leste
        </div>
    </div>
</body>
</html>
