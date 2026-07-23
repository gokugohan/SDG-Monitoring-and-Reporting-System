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
        <div class="mb-8">
            <h1 class="text-2xl font-semibold mb-2">SDG Monitoring API</h1>
            <p class="text-gray-600 dark:text-gray-400 text-sm">Public REST API v1 for accessing SDG data for Timor-Leste</p>
            <div class="mt-4 flex gap-2">
                <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">v1.0</span>
                <span class="inline-flex items-center rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">Rate Limit: 60 req/min</span>
                <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-600/20">Read-Only</span>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6 mb-6 shadow-sm">
            <h2 class="text-sm font-semibold mb-2">Base URL</h2>
            <code class="text-indigo-600 bg-indigo-50 dark:bg-indigo-950/30 px-4 py-2 rounded-lg block mt-2 text-sm font-medium">{{ url('/api/v1') }}</code>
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

        <div class="space-y-4">
            @foreach($endpoints as $ep)
                <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
                    <div class="px-6 py-4 flex items-center gap-3 border-b border-gray-200 dark:border-gray-700">
                        <span class="inline-flex items-center rounded-md bg-emerald-600 px-2 py-1 text-xs font-medium text-white">{{ $ep['method'] }}</span>
                        <code class="text-sm font-medium text-gray-900 dark:text-gray-100">/api/v1{{ $ep['path'] }}</code>
                    </div>
                    <div class="px-6 py-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">{{ $ep['description'] }}</p>
                        @if(count($ep['params']) > 0)
                            <div class="text-xs font-medium text-gray-700 dark:text-gray-300 mb-3">Query Parameters</div>
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-200 dark:border-gray-700">
                                        <th class="text-left py-2 text-xs font-medium text-gray-500 dark:text-gray-400 w-1/4">Parameter</th>
                                        <th class="text-left py-2 text-xs font-medium text-gray-500 dark:text-gray-400 w-1/6">Type</th>
                                        <th class="text-left py-2 text-xs font-medium text-gray-500 dark:text-gray-400">Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ep['params'] as $param)
                                        <tr class="border-b border-gray-100 dark:border-gray-800">
                                            <td class="py-2"><code class="text-indigo-600 dark:text-indigo-400 font-medium">{{ $param['name'] }}</code></td>
                                            <td class="py-2 text-gray-600 dark:text-gray-400">{{ $param['type'] }}</td>
                                            <td class="py-2 text-gray-600 dark:text-gray-400">{{ $param['desc'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8 bg-gray-900 dark:bg-gray-950 rounded-xl p-6 text-white border border-gray-800">
            <h2 class="text-sm font-semibold mb-4">Example Request</h2>
            <code class="text-emerald-400 text-sm block">curl {{ url('/api/v1/sdgs') }}</code>
            <div class="mt-6">
                <h3 class="text-xs font-medium text-gray-400 mb-3">Example Response</h3>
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

        <div class="mt-8 text-center text-xs text-gray-500 dark:text-gray-400">
            SDG Monitoring and Reporting System - Government of Timor-Leste
        </div>
    </div>
</body>
</html>
