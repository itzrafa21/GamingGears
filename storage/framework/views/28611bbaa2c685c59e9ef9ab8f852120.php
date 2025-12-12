<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor Categories (Unofficial)</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-900 text-white min-h-screen">

    <!-- MAIN WRAPPER -->
    <div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-12 gap-6">

        <!-- FILTER SIDEBAR -->
        <div class="col-span-12 md:col-span-3 bg-gray-800 p-4 rounded-lg h-fit">

            <h2 class="text-xl font-bold mb-4">Filters</h2>

            <!-- RESOLUTION -->
            <div class="mb-6">
                <h3 class="font-semibold text-blue-400 mb-2">RESOLUTION</h3>
                <div class="space-y-2 text-sm">
                    <label class="flex items-center gap-2"><input type="checkbox"> UWQHD</label>
                    <label class="flex items-center gap-2"><input type="checkbox"> UWFHD</label>
                    <label class="flex items-center gap-2"><input type="checkbox"> WQHD</label>
                    <label class="flex items-center gap-2"><input type="checkbox"> WUXGA</label>
                    <label class="flex items-center gap-2"><input type="checkbox"> 4K HDR</label>
                    <label class="flex items-center gap-2"><input type="checkbox"> 4K UHD</label>
                    <label class="flex items-center gap-2"><input type="checkbox"> WFHD</label>
                </div>
            </div>

            <!-- SCREEN SIZE -->
            <div class="mb-6">
                <h3 class="font-semibold text-blue-400 mb-2">SCREEN SIZE</h3>
                <div class="space-y-2 text-sm">
                    <label class="flex items-center gap-2"><input type="checkbox"> 24" and below</label>
                    <label class="flex items-center gap-2"><input type="checkbox"> 25" - 27"</label>
                    <label class="flex items-center gap-2"><input type="checkbox"> 28" - 32"</label>
                    <label class="flex items-center gap-2"><input type="checkbox"> 33" and above</label>
                </div>
            </div>

            <!-- ADAPTIVE SYNC -->
            <div class="mb-6">
                <h3 class="font-semibold text-blue-400 mb-2">ADAPTIVE SYNC</h3>
                <div class="space-y-2 text-sm">
                    <label class="flex items-center gap-2"><input type="checkbox"> FreeSync</label>
                    <label class="flex items-center gap-2"><input type="checkbox"> FreeSync Premium</label>
                    <label class="flex items-center gap-2"><input type="checkbox"> FreeSync Premium Pro</label>
                </div>
            </div>

        </div>

        <!-- PRODUCT GRID -->
        <div class="col-span-12 md:col-span-9">

            <h1 class="text-3xl font-bold text-blue-400 mb-6">
                Monitor Categories (Unofficial)
            </h1>

            <!-- PRODUCTS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- PRODUCT CARD -->
                <div class="bg-gray-800 p-4 rounded-lg shadow">
                    <img src="https://via.placeholder.com/400x250" class="w-full h-40 object-cover rounded">
                    <p class="text-blue-300 font-bold mt-2">₱10,195.00</p>
                    <p class="text-sm mt-1">LG 27SR50F-W 27" FHD IPS 60Hz Smart Monitor</p>
                    <button class="w-full mt-3 bg-blue-500 hover:bg-blue-600 py-2 rounded text-sm font-semibold">Add to cart</button>
                </div>

                <!-- PRODUCT CARD -->
                <div class="bg-gray-800 p-4 rounded-lg shadow">
                    <img src="https://via.placeholder.com/400x250" class="w-full h-40 object-cover rounded">
                    <p class="text-blue-300 font-bold mt-2">₱4,395.00</p>
                    <p class="text-sm mt-1">MSI Pro MP251 25" FHD IPS 100Hz Business Monitor</p>
                    <button class="w-full mt-3 bg-blue-500 hover:bg-blue-600 py-2 rounded text-sm font-semibold">Add to cart</button>
                </div>

                <!-- PRODUCT CARD -->
                <div class="bg-gray-800 p-4 rounded-lg shadow">
                    <img src="https://via.placeholder.com/400x250" class="w-full h-40 object-cover rounded">
                    <p class="text-blue-300 font-bold mt-2">₱13,550.00</p>
                    <p class="text-sm mt-1">LG 34WQ500-B 34" Ultrawide FHD 100Hz HDR</p>
                    <button class="w-full mt-3 bg-blue-500 hover:bg-blue-600 py-2 rounded text-sm font-semibold">Add to cart</button>
                </div>

            </div>

        </div>

    </div>

</body>
</html>
<?php /**PATH C:\php\phpsite\gaming gears\resources\views/categories/monitor.blade.php ENDPATH**/ ?>