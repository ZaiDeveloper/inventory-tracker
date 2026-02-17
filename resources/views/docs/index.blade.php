<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inventory Tracker API Documentation</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

    <div class="min-h-screen flex flex-col">
        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <h1 class="text-3xl font-bold text-gray-900">
                    Inventory Tracker API <span class="text-indigo-600 text-lg align-top">v1.0</span>
                </h1>
                <div class="text-sm text-gray-500">
                    Base URL: <code class="bg-gray-100 px-2 py-1 rounded text-red-500">{{ url('/api/v1') }}</code>
                </div>
            </div>
        </header>

        <main class="flex-grow max-w-7xl w-full mx-auto py-10 px-4 sm:px-6 lg:px-8">

            <!-- Introduction -->
            <section class="mb-12">
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded text-blue-700">
                    <p class="font-bold">Public API Access</p>
                    <p>This API is publicly accessible and does not require authentication tokens or API keys.</p>
                </div>
            </section>

            <!-- Navigation / Table of Contents -->
            <nav class="mb-10 flex space-x-4 border-b border-gray-200 pb-2">
                <a href="#list-products" class="text-gray-600 hover:text-indigo-600 font-medium pb-2 border-b-2 border-transparent hover:border-indigo-600 transition">List Products</a>
                <a href="#upload-products" class="text-gray-600 hover:text-indigo-600 font-medium pb-2 border-b-2 border-transparent hover:border-indigo-600 transition">Upload Products</a>
            </nav>

            <!-- Endpoint: List Products -->
            <div id="list-products" class="mb-16 bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900">List Products</h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">Retrieve a paginated list of products with optional filtering.</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        GET
                    </span>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <div class="mb-4">
                        <code class="block bg-gray-800 text-green-400 p-3 rounded font-mono text-sm overflow-x-auto">
                            GET /api/v1/products
                        </code>
                    </div>

                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wide mb-3">Query Parameters</h4>
                    <div class="overflow-x-auto mb-8">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Parameter</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Required</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 text-sm">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-mono text-indigo-600">page</td>
                                    <td class="px-6 py-4 whitespace-nowrap">Integer</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-400">Optional</td>
                                    <td class="px-6 py-4">Page number for pagination. Default: 1.</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-mono text-indigo-600">limit</td>
                                    <td class="px-6 py-4 whitespace-nowrap">Integer</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-400">Optional</td>
                                    <td class="px-6 py-4">Items per page (1-100). Default: 15.</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-mono text-indigo-600">search</td>
                                    <td class="px-6 py-4 whitespace-nowrap">String</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-400">Optional</td>
                                    <td class="px-6 py-4">Global search by Product ID, Type, Brand, Model, or Capacity.</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-mono text-indigo-600">product_id</td>
                                    <td class="px-6 py-4 whitespace-nowrap">Integer</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-400">Optional</td>
                                    <td class="px-6 py-4">Filter by exact Product ID.</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-mono text-indigo-600">type</td>
                                    <td class="px-6 py-4 whitespace-nowrap">String</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-400">Optional</td>
                                    <td class="px-6 py-4">Filter by product type (e.g., <code>Smartphone</code>, <code>Laptop</code>).</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-mono text-indigo-600">sort_by</td>
                                    <td class="px-6 py-4 whitespace-nowrap">String</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-400">Optional</td>
                                    <td class="px-6 py-4">Column to sort by (<code>id</code>, <code>type</code>, <code>brand</code>, <code>model</code>, <code>capacity</code>, <code>quantity</code>). Default: <code>id</code>.</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-mono text-indigo-600">sort_order</td>
                                    <td class="px-6 py-4 whitespace-nowrap">String</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-400">Optional</td>
                                    <td class="px-6 py-4">Sort direction (<code>asc</code> or <code>desc</code>). Default: <code>asc</code>.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wide mb-3">Example Response (200 OK)</h4>
                    <pre class="bg-gray-800 text-gray-300 p-4 rounded text-xs overflow-x-auto">{
    "status": "success",
    "message": "Products retrieved successfully",
    "data": [
        {
            "id": 1,
            "product_id": "4450",
            "type": "Smartphone",
            "brand": "Apple",
            "model": "iPhone SE",
            "capacity": "2GB/16GB",
            "quantity": 13,
            "created_at": "2024-02-17T12:00:00.000000Z",
            "updated_at": "2024-02-17T12:00:00.000000Z"
        }
    ],
    "pagination": {
        "current_page": 1,
        "last_page": 1,
        "total_record": 1,
        "page_size": 15,
        "has_more_page": false
    }
}</pre>
                </div>
            </div>

            <!-- Endpoint: Upload Products -->
            <div id="upload-products" class="mb-16 bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Upload Products</h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">Bulk upload products via Excel file for asynchronous processing.</p>
                    </div>
                    <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        POST
                    </span>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <div class="mb-4">
                        <code class="block bg-gray-800 text-blue-400 p-3 rounded font-mono text-sm overflow-x-auto">
                            POST /api/v1/products/upload
                        </code>
                    </div>

                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wide mb-3">Request Body (Multipart/Form-Data)</h4>
                    <div class="overflow-x-auto mb-8">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Field</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Required</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 text-sm">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap font-mono text-indigo-600">file</td>
                                    <td class="px-6 py-4 whitespace-nowrap">File (Excel)</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-red-500 font-bold">Yes</td>
                                    <td class="px-6 py-4">
                                        Asynchronous processing. Supported formats: .xlsx, .xls. <br>
                                        <span class="text-red-600 font-semibold italic">Strict Validation:</span> <br>
                                        Required columns: <code>product_id</code>, <code>types</code>, <code>brand</code>, <code>model</code>, <code>capacity</code>, <code>status</code>.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wide mb-3">Example Response (202 Accepted)</h4>
                    <pre class="bg-gray-800 text-gray-300 p-4 rounded text-xs overflow-x-auto">{
    "status": "success",
    "message": "File uploaded successfully. Processing in background.",
    "data": null
}</pre>

                    <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wide mt-6 mb-3">Error Response (422 Unprocessable Content)</h4>
                    <pre class="bg-gray-800 text-red-300 p-4 rounded text-xs overflow-x-auto">{
    "message": "The file field is required.",
    "errors": {
        "file": [
            "The file field is required."
        ]
    }
}</pre>
                </div>
            </div>

        </main>

        <footer class="bg-white border-t border-gray-200 mt-auto">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <p class="text-center text-sm text-gray-500">
                    &copy; {{ date('Y') }} Inventory Tracker API. All rights reserved.
                </p>
            </div>
        </footer>
    </div>
</body>

</html>