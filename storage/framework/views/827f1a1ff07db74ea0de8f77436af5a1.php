<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - GamingGears</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <style>
        .slideshow-container {
            width: 100%;
            max-width: 1000px;  /* <- ADJUST WIDTH HERE */
            height: 500px;      
            margin: 20px auto;
            overflow: hidden;
            position: relative;
            border-radius: 12px;
        }

        .slideshow-wrapper {
            display: flex;
            width: 100%;
            height: 100%;
            animation: slideShow 16s infinite;
        }

        .slideshow-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover; 
            flex-shrink: 0;
        }

        @keyframes slideShow {
            0%    { transform: translateX(0%); }
            20%   { transform: translateX(0%); }
            25%   { transform: translateX(-100%); }
            45%   { transform: translateX(-100%); }
            50%   { transform: translateX(-200%); }
            70%   { transform: translateX(-200%); }
            75%   { transform: translateX(-300%); }
            100%  { transform: translateX(-300%); }
        }
    </style>

</head>
<body class="bg-gray-900 text-white min-h-screen">

    <!-- TOP NAVBAR -->
    <div class="bg-yellow-400 p-4">
        <div class="max-w-6xl mx-auto flex items-center justify-between">

            <!-- Left side buttons -->
            <div class="flex space-x-4">
                <a href="/orders" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">View Orders</a>
                <a href="/wishlist" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">View Wishlist</a>
            </div>

            <!-- Title -->
            <h1 class="text-3xl font-bold text-blue-900">GamingGears</h1>

            <!-- Search + Profile -->
            <div class="flex items-center space-x-6">
                <div class="flex w-64">
                    <input 
                        type="text"
                        placeholder="Search"
                        class="w-full px-3 py-2 rounded-l-md bg-white text-black focus:outline-none"
                    >
                    <button class="bg-purple-700 px-4 py-2 rounded-r-md">🔍</button>
                </div>

                <div class="flex items-center space-x-6 text-blue-900 font-semibold">
                    <a href="/profile" class="hover:text-blue-600">Profile Settings</a>
                    <form method="POST" action="/logout">
                        <?php echo csrf_field(); ?>
                        <button class="text-red-700 font-bold">Logout</button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- CATEGORY MENU -->
    <nav class="bg-gray-100 text-gray-800 shadow">
        <div class="max-w-2xl mx-auto flex space-x-20 py-3 text-sm font-semibold">
            <a href="/Categories/keyboard" class="hover:text-blue-600">Keyboards</a>
            <a href="/Categories/mouse" class="hover:text-blue-600">Mouses</a>
            <a href="/Categories/monitor" class="hover:text-blue-600">Monitors</a>
            <a href="/Categories/mousepad" class="hover:text-blue-600">Mousepads</a>
            <a href="/Categories/headset" class="hover:text-blue-600">Headsets</a>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto p-8">

        <!-- Dashboard Title -->
        <div class="text-center mt-8 mb-10">
            <h2 class="text-4xl font-bold text-blue-400">Welcome to Your Dashboard</h2>
            <p class="text-xl text-gray-300 mt-2">Manage your GamingGears account and items</p>
        </div>

        <!-- FIXED SLIDESHOW -->
        <div class="slideshow-container">
            <div class="slideshow-wrapper">
                <img src="/images/slide1.jpg" alt="Slide 1">
                <img src="/images/slide2.jpg" alt="Slide 2">
                <img src="/images/slide3.jpg" alt="Slide 3">
                <img src="/images/slide4.jpg" alt="Slide 4">
            </div>
        </div>

    </main>

</body>
</html>
<?php /**PATH C:\php\phpsite\gaming gears\resources\views/dashboard.blade.php ENDPATH**/ ?>