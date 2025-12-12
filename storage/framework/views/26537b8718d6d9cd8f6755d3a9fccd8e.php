<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Headset Categories - GamingGears</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-900 text-white min-h-screen">

    <!-- Page Header -->
    <div class="p-6">
        <h1 class="text-3xl font-bold text-blue-400 mb-6">Headsets</h1>
    </div>

    <div class="flex px-6 space-x-6">

        <!-- Filters Sidebar -->
        <aside class="w-1/4 bg-gray-800 p-4 rounded-lg">
            <h2 class="font-semibold text-lg mb-4">Categories</h2>
            <ul class="space-y-2">
                <li><input type="checkbox" class="mr-2">Adapters-Cables-Hubs</li>
                <li><input type="checkbox" class="mr-2">Anti-virus</li>
                <li><input type="checkbox" class="mr-2">Adapter</li>
                <li><input type="checkbox" class="mr-2">Arcade Sticks</li>
                <li><input type="checkbox" class="mr-2">Cables</li>
                <li><input type="checkbox" class="mr-2">Controllers</li>
                <li><input type="checkbox" class="mr-2" checked>Headsets</li>
            </ul>

            <div class="mt-6">
                <h2 class="font-semibold text-lg mb-2">Connectivity</h2>
                <ul class="space-y-2">
                    <li><input type="checkbox" class="mr-2">Wired</li>
                    <li><input type="checkbox" class="mr-2">Wireless</li>
                </ul>
            </div>
        </aside>

        <!-- Products Grid -->
        <main class="flex-1 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- Example Product Card -->
            <div class="bg-gray-800 p-4 rounded-lg relative">
                <span class="absolute top-2 left-2 bg-red-600 text-xs px-2 py-1 rounded">Save ₱120.00</span>
                <img src="/mnt/data/5602bf6b-79fa-4b2f-ad19-d838405650d2.png" alt="Headset" class="w-full h-40 object-contain mb-4">
                <h3 class="font-semibold text-lg mb-2">Razer Blackshark V2 X Multi</h3>
                <p class="text-blue-400 font-bold text-lg mb-1">₱2,160.00</p>
                <p class="line-through text-gray-400 mb-2">₱2,280.00</p>
                <button class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded">View Details</button>
            </div>

            <!-- Duplicate this card for more headsets -->
            <div class="bg-gray-800 p-4 rounded-lg relative">
                <span class="absolute top-2 left-2 bg-red-600 text-xs px-2 py-1 rounded">Save ₱1,000.00</span>
                <img src="/mnt/data/5602bf6b-79fa-4b2f-ad19-d838405650d2.png" alt="Headset" class="w-full h-40 object-contain mb-4">
                <h3 class="font-semibold text-lg mb-2">Logitech Pro X Gaming Headset</h3>
                <p class="text-blue-400 font-bold text-lg mb-1">₱5,995.00</p>
                <p class="line-through text-gray-400 mb-2">₱6,995.00</p>
                <button class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded">View Details</button>
            </div>

            <div class="bg-gray-800 p-4 rounded-lg">
                <img src="/mnt/data/5602bf6b-79fa-4b2f-ad19-d838405650d2.png" alt="Headset" class="w-full h-40 object-contain mb-4">
                <h3 class="font-semibold text-lg mb-2">Steelseries Arctis 1 4-In-1 Wireless</h3>
                <p class="text-blue-400 font-bold text-lg mb-1">₱3,775.00</p>
            </div>

            <div class="bg-gray-800 p-4 rounded-lg">
                <img src="/mnt/data/5602bf6b-79fa-4b2f-ad19-d838405650d2.png" alt="Headset" class="w-full h-40 object-contain mb-4">
                <h3 class="font-semibold text-lg mb-2">Logitech G333 Gaming Earphones</h3>
                <p class="text-blue-400 font-bold text-lg mb-1">₱2,246.00</p>
            </div>

        </main>
    </div>

</body>
</html>
<?php /**PATH C:\php\phpsite\gaming gears\resources\views/categories/headset.blade.php ENDPATH**/ ?>