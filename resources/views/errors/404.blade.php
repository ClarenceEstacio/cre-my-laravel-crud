<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found | 404 Error</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        .ghost {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="flex items-center justify-center p-4">
    <div class="max-w-md w-full space-y-6 bg-white p-8 rounded-xl shadow-lg">
        <div class="text-center">
            <!-- Animated Ghost -->
            <div class="ghost mb-4">
                <svg class="mx-auto h-32 w-32 text-indigo-500" viewBox="0 0 512 512" fill="currentColor">
                    <path d="M256,0C114.62,0,0,86.63,0,193.06c0,74.22,49.2,141,124.1,175.85a47.76,47.76,0,0,0-10.6,29.71c0,25.71,21.06,46.63,47,46.63H202.4a1.94,1.94,0,0,0,1.45-3.26,90.48,90.48,0,0,1-21.17-60.26c0-50.08,40.9-90.87,91.32-90.87s91.32,40.79,91.32,90.87a90.48,90.48,0,0,1-21.17,60.26,1.94,1.94,0,0,0,1.45,3.26h41.9c25.94,0,47-20.92,47-46.63a47.76,47.76,0,0,0-10.6-29.71C462.8,334,512,267.28,512,193.06,512,86.63,397.38,0,256,0Z"/>
                    <circle cx="170.67" cy="170.67" r="42.67"/>
                    <circle cx="341.33" cy="170.67" r="42.67"/>
                    <path d="M319.18,277.09c-17.47-7.25-37-11.09-57.85-11.09-20.5,0-40.16,3.78-57.73,10.86a16.22,16.22,0,0,0-9.44,16.8c1.67,15.1,7.31,40.65,12.58,58.84a16.1,16.1,0,0,0,15.47,11.63h13.87c7.82,0,14.47-5.49,16.11-13.13,3.58-16.63,7.9-35.12,12.69-51.09a8.08,8.08,0,0,1,15.58,0c4.79,16,9.11,34.46,12.69,51.09,1.64,7.64,8.29,13.13,16.11,13.13h13.87a16.1,16.1,0,0,0,15.47-11.63c5.27-18.19,10.91-43.74,12.58-58.84A16.22,16.22,0,0,0,319.18,277.09Z"/>
                </svg>
            </div>
            
            <!-- Error Code -->
            <h1 class="text-7xl font-bold text-indigo-600">404</h1>
            
            <!-- Error Message -->
            <h2 class="mt-4 text-2xl font-bold text-gray-900">Page not found</h2>
            <p class="mt-2 text-gray-600">Sorry, we couldn't find the page you're looking for.</p>
            
            <!-- Action Buttons -->
            <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="#" class="w-full sm:w-auto flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition duration-300">
                    <i class="fas fa-home mr-2"></i> Go home
                </a>
                <a href="#" class="w-full sm:w-auto flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition duration-300">
                    <i class="fas fa-arrow-left mr-2"></i> Go back
                </a>
            </div>
            
            <!-- Search Form -->
            <div class="mt-6">
                <p class="text-gray-600 text-sm mb-3">Try searching</p>
                <form class="flex items-center">
                    <div class="relative flex-1">
                        <input type="text" class="w-full py-2 px-3 border border-gray-300 rounded-l-lg focus:ring-indigo-500 focus:border-indigo-500 text-sm" placeholder="Search...">
                    </div>
                    <button type="submit" class="py-2 px-4 bg-indigo-600 text-white font-medium rounded-r-lg hover:bg-indigo-700 transition duration-300 text-sm">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>