<<<<<<< HEAD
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
            max-width: 1000px; 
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


    <div class="bg-yellow-400 p-4">
        <div class="max-w-6xl mx-auto flex items-center justify-between">


            <div class="flex space-x-4">
                <a href="/orders" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">View Orders</a>
                <a href="/wishlist" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">View Wishlist</a>
            </div>


            <h1 class="text-3xl font-bold text-blue-900">GamingGears</h1>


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
                        @csrf
                        <button class="text-red-700 font-bold">Logout</button>
                    </form>
                </div>
            </div>

        </div>
    </div>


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


        <div class="text-center mt-8 mb-10">
            <h2 class="text-4xl font-bold text-blue-400">Welcome to Your Dashboard</h2>
            <p class="text-xl text-gray-300 mt-2">Manage your GamingGears account and items</p>
        </div>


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
=======
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - GamingGears</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-900 text-white min-h-screen">
    <!-- Header -->
    <header class="bg-gray-800 p-4">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold text-blue-400">GamingGears</h1>
            <div class="flex items-center space-x-4">
                <span class="text-gray-300">Welcome, {{ Auth::user()->name }}!</span>
                <form method="POST" action="/logout" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto p-8">
        <div class="text-center mb-8">
            <h2 class="text-4xl font-bold text-blue-400 mb-4">Dashboard</h2>
            <p class="text-xl text-gray-300">Welcome to your GamingGears account!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gray-800 p-6 rounded-lg">
                <h3 class="text-xl font-semibold text-white mb-2">Profile</h3>
                <p class="text-gray-400 mb-4">Manage your account settings</p>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Edit Profile</button>
            </div>

            <div class="bg-gray-800 p-6 rounded-lg">
                <h3 class="text-xl font-semibold text-white mb-2">Orders</h3>
                <p class="text-gray-400 mb-4">View your order history</p>
                <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">View Orders</button>
            </div>

            <div class="bg-gray-800 p-6 rounded-lg">
                <h3 class="text-xl font-semibold text-white mb-2">Wishlist</h3>
                <p class="text-gray-400 mb-4">Your saved items</p>
                <button class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded">View Wishlist</button>
            </div>
        </div>
    </main>
</body>
</html>
>>>>>>> c0eadfd063991834d2f455ed4decec38c93b4b19
