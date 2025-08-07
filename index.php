<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metropolitan Studio</title>
    <!-- Use a Google Font that resembles the one in the screenshot -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Load Tailwind CSS from CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom styles for matching the original design */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
        }

        .header-bg {
            background-color: #242424;
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            color: #f09359;
            font-size: 2.25rem;
        }

        .footer-bg {
            background-color: #d9e0d5;
        }

        .product-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .product-image-placeholder {
            background-color: #f3f4f6;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-link.active {
            color: #d17855;
            position: relative;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: -8px;
            height: 2px;
            background-color: #d17855;
            border-radius: 9999px;
        }

        /* Custom font for the "Manage Procurement" and Admin title */
        .manage-title {
            font-family: 'Playfair Display', serif;
        }

        /* Styles for the new procurement management page */
        .image-container {
            position: relative;
            cursor: pointer;
            overflow: hidden;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s ease-in-out;
            aspect-ratio: 1 / 1; /* Maintain a square aspect ratio for the images */
        }

        .image-container:hover {
            transform: scale(1.02);
        }

        /* Overlay for the edit and delete buttons */
        .button-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
            z-index: 10;
            gap: 0.5rem; /* Space between buttons */
        }

        .image-container:hover .button-overlay {
            opacity: 1;
        }

        .edit-button, .delete-button {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-weight: 600;
            transition: background-color 0.2s;
            width: 80%; /* Make buttons wider for better touch targets */
            max-width: 150px;
        }

        .edit-button {
            background-color: #f09359;
            color: white;
        }

        .edit-button:hover {
            background-color: #d17855;
        }

        .delete-button {
            background-color: #d17855;
            color: white;
        }

        .delete-button:hover {
            background-color: #f09359;
        }

        .modal-bg {
            background-color: rgba(0, 0, 0, 0.5);
        }

        .add-product-modal .modal-content, .edit-product-modal .modal-content {
            border-radius: 1rem;
            padding: 2rem;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: block;
        }

        /* Product View Modal specific styles */
        #productViewModal .modal-content {
            max-width: 80%;
            max-height: 90vh;
            overflow: hidden;
            position: relative;
        }

        .product-details-container {
            flex-grow: 1;
        }

        .product-image-display {
            object-fit: contain;
            width: 100%;
            height: auto;
            max-height: 500px;
        }

        /* Styles for the new "Added to Cart" popup */
        .cart-popup {
            position: fixed;
            top: 2rem;
            right: 2rem;
            background-color: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            z-index: 1000;
            transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out;
            opacity: 0;
            transform: translateX(100%);
        }

        .cart-popup.show {
            opacity: 1;
            transform: translateX(0);
        }

        /* Admin Login Modal Styles */
        .admin-login-modal .modal-content {
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        /* Styles for the new Admin Dashboard Cards */
        .admin-card {
            background-color: #ffffff;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
            padding: 1.5rem;
            display: flex;
            align-items: center;
        }

        .admin-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .admin-card-icon {
            background-color: #fce7d8;
            padding: 0.75rem;
            border-radius: 0.5rem;
            margin-right: 1rem;
        }

        .admin-card-icon svg {
            color: #d17855;
        }

        .admin-email {
            font-weight: 500;
            color: #d17855;
            font-family: 'Playfair Display', serif;
        }

        /* Checkout page styling */
        .checkout-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <header class="header-bg text-white shadow-md">
        <div class="container mx-auto px-4 py-8 relative">
            <!-- Logo and shopping cart -->
            <div class="flex justify-between items-center mb-6">
                <!-- Empty div to push the logo to the center -->
                <div class="flex-grow"></div>
                <!-- Centered Logo -->
                <div class="flex-shrink-0">
                    <h1 class="logo-text text-center">Metropolitan Studio<sup class="text-sm align-super">&reg;</sup></h1>
                </div>
                <!-- Right-aligned shopping cart and search icons -->
                <div class="flex-grow flex justify-end items-center space-x-6">
                    <!-- Search Icon (optional, based on image interpretation) -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white cursor-pointer" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>

                    <!-- Shopping Cart SVG Icon with Badge -->
                    <div id="cart-icon-container" class="relative cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <!-- Cart count badge -->
                        <span id="cart-count" class="absolute top-0 right-0 inline-flex items-center justify-center px-1 py-0 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-500 rounded-full">0</span>
                    </div>
                </div>
            </div>

            <!-- Navbar -->
            <nav class="flex justify-center items-center text-sm font-medium pt-4 border-t border-gray-700">
                <a href="#" id="nav-catalog" class="nav-link active px-6 text-sm font-medium transition-colors">PROCUREMENT CATALOG</a>
                <a href="#" id="nav-admin" class="nav-link px-6 text-sm font-medium transition-colors">ADMIN PORTAL</a>
            </nav>
        </div>
    </header>

    <!-- Main Content Section -->
    <main id="main-content">
        <!-- Initial content will be here -->
    </main>

    <!-- "Added to Cart" pop-up message -->
    <div id="cart-popup" class="cart-popup hidden">
        <h3 class="font-bold text-lg mb-2">Added to Cart</h3>
        <p id="cart-popup-text" class="text-gray-600 text-sm">"SW1010-14" has been added to your cart.</p>
    </div>

    <!-- Product View Modal -->
    <div id="productViewModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl w-full mx-4 sm:mx-6 md:mx-8 lg:mx-16 flex flex-col md:flex-row product-details-container">
            <!-- Close Button -->
            <!-- Updated close button styling for better visibility -->
            <button id="closeProductView" class="absolute top-4 right-4 p-2 text-gray-500 hover:text-gray-800 transition-colors cursor-pointer rounded-full bg-gray-100 hover:bg-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <!-- Product Image Section with Navigation Arrows -->
            <div class="relative w-full md:w-1/2 flex items-center justify-center p-4 bg-gray-100 rounded-l-xl">
                <!-- Left navigation arrow -->
                <button id="prevProductBtn" class="absolute left-2 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-900 focus:outline-none z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <img id="productViewImage" src="" alt="Product Image" class="product-image-display rounded-lg">
                <!-- Right navigation arrow -->
                <button id="nextProductBtn" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-900 focus:outline-none z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            </div>

            <!-- Product Details Section -->
            <div class="w-full md:w-1/2 p-8 flex flex-col justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-900 mb-2" id="productViewId"></h2>
                    <p class="text-lg font-bold text-gray-800 mb-4" id="productViewPrice"></p>
                    <p class="text-gray-600 leading-relaxed mb-6" id="productViewDescription"></p>

                    <!-- NEW: Add to Cart and Buy Now buttons -->
                    <div class="flex flex-col sm:flex-row items-center space-y-2 sm:space-y-0 sm:space-x-2 mt-4">
                        <button id="addToCartBtn" class="bg-white text-gray-800 font-bold py-2 px-4 rounded-full border border-gray-300 shadow-md flex items-center space-x-2 hover:bg-gray-50 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span class="text-sm">Add to Cart</span>
                        </button>
                        <button id="buyNowBtn" class="bg-[#e5733e] text-white font-bold py-2 px-4 rounded-full shadow-md flex items-center space-x-2 hover:bg-[#d16434] transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-[#e5733e] focus:ring-offset-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                            <span class="text-sm">Buy Now</span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>


    <!-- Footer Section -->
    <footer class="footer-bg py-16 text-gray-800">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <!-- About Section -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Metropolitan Studio</h3>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Crafting visionary spaces where design meets purpose. We specialize in innovative architecture and bespoke interiors that inspire.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li><a href="#" class="hover:underline">About Us</a></li>
                        <li><a href="#" class="hover:underline">Services</a></li>
                        <li><a href="#" class="hover:underline">Portfolio</a></li>
                        <li><a href="#" class="hover:underline">Journal</a></li>
                        <li><a href="#" class="hover:underline">Contact</a></li>
                    </ul>
                </div>

                <!-- Contact Us -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Contact Us</h3>
                    <div class="space-y-2 text-sm text-gray-600">
                        <div class="flex items-start">
                            <!-- Location Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <p>
                                Poole and Hunt Building, 2002 Clipper Park Rd #110A, Baltimore, MD 21211, United States
                            </p>
                        </div>
                        <div class="flex items-center">
                            <!-- Email Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:info@metropolitan.studio" class="hover:underline">info@metropolitan.studio</a>
                        </div>
                        <div class="flex items-center">
                            <!-- Phone Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <a href="tel:+14435087911" class="hover:underline">+14435087911</a>
                        </div>
                    </div>
                </div>

                <!-- Follow Us -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Follow Us</h3>
                    <div class="flex space-x-4">
                        <!-- Facebook Icon -->
                        <a href="#" class="text-gray-600 hover:text-gray-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2C6.477 2 2 6.477 2 12c0 5.011 3.65 9.176 8.441 9.878v-7.05h-2.122V12h2.122V9.89c0-2.115 1.292-3.27 3.178-3.27 0.906 0 1.686 0.067 1.916 0.097v2.18h-1.29c-1.018 0-1.214 0.48-1.214 1.189V12h2.433l-0.316 2.828h-2.117V21.878A10.016 10.016 0 0012 22c5.523 0 10-4.477 10-10S17.523 2 12 2z"/>
                            </svg>
                        </a>
                        <!-- Twitter Icon -->
                        <a href="#" class="text-gray-600 hover:text-gray-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M22.46 6c-.77.34-1.6.56-2.46.66.89-.54 1.57-1.39 1.89-2.4-0.83.49-1.75.85-2.73 1.05-0.78-.83-1.88-1.35-3.1-1.35-2.34 0-4.24 1.9-4.24 4.24 0 .33.04.66.1.97-3.52-.18-6.64-1.86-8.73-4.41-0.36.63-0.56 1.37-0.56 2.15 0 1.47.75 2.76 1.88 3.52-0.7-.02-1.35-0.22-1.92-0.53v0.06c0 2.05 1.46 3.76 3.39 4.15-0.36.1-0.74.15-1.13.15-0.28 0-0.55-0.03-0.82-0.08 0.54 1.68 2.1 2.91 3.96 2.95-1.45 1.14-3.28 1.82-5.27 1.82-0.34 0-0.67-0.02-1.01-0.06 1.87 1.2 4.09 1.91 6.49 1.91 7.78 0 12.03-6.44 12.03-12.04 0-0.18-0.01-0.37-0.01-0.55 0.83-0.6 1.55-1.36 2.11-2.22z"/>
                            </svg>
                        </a>
                        <!-- Instagram Icon -->
                        <a href="#" class="text-gray-600 hover:text-gray-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2.163c3.204 0 3.584.013 4.858.071 1.171.056 1.84.246 2.502.505a4.34 4.34 0 012.39 2.39c.259.662.45 1.331.505 2.502.058 1.274.07 1.654.07 4.858s-.012 3.584-.07 4.858c-.055 1.171-.246 1.84-.505 2.502a4.34 4.34 0 01-2.39 2.39c-.662.259-1.331.45-2.502.505-1.274.058-1.654.07-4.858.07s-3.584-.012-4.858-.07c-1.171-.055-1.84-.246-2.502-.505a4.34 4.34 0 01-2.39-2.39c-.259-.662-.45-1.331-.505-2.502-.058-1.274-.07-1.654-.07-4.858s.012-3.584.07-4.858c.055-1.171.246-1.84.505-2.502a4.34 4.34 0 012.39-2.39c.662-.259 1.331.45 2.502-.505 1.274-.058 1.654-.07 4.858-.07zm0-2.163c-3.267 0-3.682.013-4.957.071-1.206.058-2.022.25-2.73.522a6.438 6.438 0 00-3.714 3.714c-.272.708-.464 1.524-.522 2.73-.058 1.275-.07 1.69-.07 4.957s.012 3.682.07 4.957c.058 1.206.25 2.022.522 2.73a6.438 6.438 0 003.714 3.714c.708.272 1.524.464 2.73.522 1.275.058 1.69.07 4.957.07s3.682-.012 4.957-.07c1.206-.058 2.022-.25 2.73-.522a6.438 6.438 0 003.714-3.714c.272-.708.464-1.524.522-2.73.058-1.275.07-1.69.07-4.957s-.012-3.682-.07-4.957c-.058-1.206-.25-2.022-.522-2.73a6.438 6.438 0 00-3.714-3.714c-.708-.272-1.524-.464-2.73-.522-1.275-.058-1.69-.07-4.957-.07zm0 4.148a4.57 4.57 0 100 9.14 4.57 4.57 0 000-9.14zm0 7.478a2.908 2.908 0 110-5.816 2.908 2.908 0 010 5.816zM18.42 5.58a1.08 1.08 0 100 2.16 1.08 1.08 0 000-2.16z"/>
                            </svg>
                        </a>
                        <!-- LinkedIn Icon -->
                        <a href="#" class="text-gray-600 hover:text-gray-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M22.23 0H1.77C0.79 0 0 0.77 0 1.71v20.58C0 23.23 0.79 24 1.77 24h20.46c0.98 0 1.77-0.77 1.77-1.71V1.71C24 0.77 23.21 0 22.23 0zM7.12 20.31H3.63V9.06h3.49v11.25zM5.38 7.55c-1.16 0-1.95-0.78-1.95-1.75 0-0.97 0.79-1.75 1.95-1.75 1.16 0 1.95 0.78 1.95 1.75 0 0.97-0.79 1.75-1.95 1.75zM20.37 20.31h-3.48v-5.6c0-1.33-0.47-2.24-1.67-2.24-0.92 0-1.46 0.62-1.71 1.22-0.09 0.22-0.12 0.53-0.12 0.84v5.78h-3.48c0.04-0.99 0-11.25 0-11.25h3.48v1.65c0.46-0.65 1.25-1.58 2.96-1.58 2.17 0 3.8 1.44 3.8 4.54v6.64z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright Section -->
            <div class="mt-12 pt-8 border-t border-gray-300 text-center text-sm text-gray-500">
                <p>&copy; 2025 Metropolitan Studio. All rights reserved.</p>
                <p class="mt-1">Architecture & Design Firm</p>
            </div>
        </div>
    </footer>

    <!-- Modal for deleting images -->
    <div id="deleteModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-sm">
            <h3 class="text-xl font-bold mb-4">Confirm Deletion</h3>
            <p class="text-gray-700 mb-6">Are you sure you want to delete this image? This action cannot be undone.</p>
            <div class="flex justify-end space-x-4">
                <button type="button" id="cancelDelete" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-full transition-colors">Cancel</button>
                <button type="button" id="confirmDelete" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-full transition-colors">Delete</button>
            </div>
        </div>
    </div>

    <!-- Modal for adding new products -->
    <div id="addProductModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50 add-product-modal">
        <div class="modal-content bg-white p-8 rounded-xl shadow-xl w-full max-w-lg">
            <h3 class="manage-title text-2xl font-bold text-gray-900 mb-2">Add New Product</h3>
            <p class="text-gray-600 mb-6">Upload images to the catalog and add product details.</p>
            <form id="addProductForm" class="space-y-6">
                <!-- Product ID -->
                <div>
                    <label for="productId" class="form-label text-gray-800">Product ID</label>
                    <input type="text" id="productId" required placeholder="e.g., SW1010-14" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"/>
                </div>
                <!-- Product Images -->
                <div>
                    <label for="productImages" class="form-label text-gray-800">Product Images</label>
                    <input type="file" id="productImages" accept="image/*" multiple required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100"/>
                    <div id="imagePreviewsContainer" class="mt-4 grid grid-cols-3 gap-4">
                        <!-- Image previews will be dynamically added here -->
                    </div>
                </div>
                <!-- Product Description -->
                <div>
                    <label for="productDescription" class="form-label text-gray-800">Product Description</label>
                    <textarea id="productDescription" required rows="4" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                </div>
                <!-- Product Price -->
                <div>
                    <label for="productPrice" class="form-label text-gray-800">Price ($)</label>
                    <input type="number" id="productPrice" required placeholder="e.g., 500.00" min="0.01" step="0.01" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"/>
                </div>
                <!-- Buttons -->
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" id="cancelAddProduct" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-full transition-colors">Cancel</button>
                    <button type="submit" class="bg-[#d17855] hover:bg-[#f09359] text-white font-bold py-2 px-4 rounded-full transition-colors">Add Product</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal for editing existing products -->
    <div id="editProductModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50 edit-product-modal">
        <div class="modal-content bg-white p-8 rounded-xl shadow-xl w-full max-w-lg">
            <h3 class="manage-title text-2xl font-bold text-gray-900 mb-2">Edit Product</h3>
            <p class="text-gray-600 mb-6">Modify product details and images.</p>
            <form id="editProductForm" class="space-y-6">
                <!-- Product ID -->
                <div>
                    <label for="editProductId" class="form-label text-gray-800">Product ID</label>
                    <input type="text" id="editProductId" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"/>
                </div>
                <!-- Product Images -->
                <div>
                    <label class="form-label text-gray-800">Current Images</label>
                    <div id="currentImagesPreviewContainer" class="grid grid-cols-3 gap-4">
                        <!-- Current image previews will be dynamically added here -->
                    </div>
                    <label for="editProductImages" class="form-label text-gray-800 mt-4">Add More Images (optional)</label>
                    <input type="file" id="editProductImages" accept="image/*" multiple class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100"/>
                    <div id="newImagesPreviewContainer" class="mt-4 grid grid-cols-3 gap-4">
                        <!-- New image previews will be dynamically added here -->
                    </div>
                </div>
                <!-- Product Description -->
                <div>
                    <label for="editProductDescription" class="form-label text-gray-800">Product Description</label>
                    <textarea id="editProductDescription" required rows="4" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                </div>
                <!-- Product Price -->
                <div>
                    <label for="editProductPrice" class="form-label text-gray-800">Price ($)</label>
                    <input type="number" id="editProductPrice" required placeholder="e.g., 500.00" min="0.01" step="0.01" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"/>
                </div>
                <!-- Buttons -->
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" id="cancelEditProduct" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-full transition-colors">Cancel</button>
                    <button type="submit" class="bg-[#d17855] hover:bg-[#f09359] text-white font-bold py-2 px-4 rounded-full transition-colors">Update Product</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Admin Login Modal -->
    <div id="adminLoginModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50 admin-login-modal">
        <div class="modal-content bg-white p-8 rounded-xl text-center">
            <h2 class="manage-title text-2xl font-bold text-gray-900 mb-2">Admin Login</h2>
            <p class="text-gray-600 text-sm mb-6">Enter your credentials to access the dashboard.</p>
            <form id="adminLoginForm" class="space-y-4">
                <div class="text-left">
                    <label for="adminEmail" class="form-label text-gray-800">Email</label>
                    <input type="email" id="adminEmail" value="manager@metropolitan.studio" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"/>
                </div>
                <div class="text-left">
                    <label for="adminPassword" class="form-label text-gray-800">Password</label>
                    <input type="password" id="adminPassword" value="123456" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"/>
                </div>
                <p id="loginError" class="text-red-500 text-sm hidden"></p>
                <div class="flex justify-end pt-4">
                    <button type="submit" class="bg-[#f09359] hover:bg-[#d17855] text-white font-bold py-2 px-4 rounded-full transition-colors">Login</button>
                </div>
            </form>
        </div>
    </div>


    <script>
        // Data Store (in-memory)
        // This is a simple, non-persistent data store for demonstration purposes.
        let products = [];

<?php
require_once 'db_config.php';
$sql = "SELECT * FROM met_products";
if($result = mysqli_query($link, $sql)){
    if(mysqli_num_rows($result) > 0){
        echo 'let products = [';
        while($row = mysqli_fetch_assoc($result)){
            echo json_encode($row) . ', ';
        }
        echo '];';
    }
}
?>


        let cart = [];
        let isLoggedIn = false;
        const loggedInUserEmail = "manager@metropolitan.studio";

        // Global state variables for modals
        let productIdToDelete = null;
        let productIndexToEdit = null;
        let currentProductIndex = 0;
        let currentImageIndex = 0;

        // UI elements
        const mainContent = document.getElementById('main-content');
        const navCatalogLink = document.getElementById('nav-catalog');
        const navAdminLink = document.getElementById('nav-admin');
        const cartCountBadge = document.getElementById('cart-count');
        const cartIconContainer = document.getElementById('cart-icon-container');
        const productViewModal = document.getElementById('productViewModal');
        const addProductModal = document.getElementById('addProductModal');
        const editProductModal = document.getElementById('editProductModal');
        const deleteModal = document.getElementById('deleteModal');
        const adminLoginModal = document.getElementById('adminLoginModal');
        const cartPopup = document.getElementById('cart-popup');


        // Function to update the cart count in the header
        function updateCartCount() {
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            cartCountBadge.textContent = count;
            cartCountBadge.style.display = count > 0 ? 'inline-flex' : 'none';
        }

        // Function to set the active navigation link
        function setActiveNav(page) {
            navCatalogLink.classList.remove('active');
            navAdminLink.classList.remove('active');
            if (page === 'catalog') {
                navCatalogLink.classList.add('active');
            } else if (page.startsWith('admin')) {
                navAdminLink.classList.add('active');
            }
        }

        // Function to render the product catalog page
        function renderCatalogPage() {
            setActiveNav('catalog');
            let productGalleryHtml = '';

            // Render each product from the `products` array
            if (products.length > 0) {
                                productGalleryHtml = products.map((product, index) => `
                    <div class="product-card flex flex-col items-center p-4" data-product-index="${index}">
                        <img src="${product.image1}" alt="${product.name}" class="w-full h-40 object-cover rounded-md mb-4"/>
                        <p class="text-sm font-medium text-gray-900 mb-2">${product.name}</p>
                        <p class="text-lg font-bold text-gray-800">${product.price}</p>
                    </div>
                `).join('');
            } else {
                productGalleryHtml = `
                    <div class="col-span-full text-center py-8 text-gray-500">
                        <p>No products in the catalog yet.</p>
                    </div>
                `;
            }

            mainContent.innerHTML = `
                <div class="bg-gray-100 py-16 min-h-screen">
                    <div class="container mx-auto px-4 text-center">
                        <!-- Top Header with Title and Subtitle -->
                        <div class="max-w-2xl mx-auto mb-12">
                            <h2 class="manage-title text-4xl font-bold text-gray-900">Procurement Catalog</h2>
                            <p class="text-gray-600 mt-2">Browse and purchase from our exclusive collection.</p>
                        </div>

                        <!-- Product Gallery Grid -->
                        <div id="product-gallery" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                            ${productGalleryHtml}
                        </div>
                    </div>
                </div>
            `;

            // Attach event listeners for product cards - FIX applied here
            document.querySelectorAll('.product-card').forEach(card => {
                card.addEventListener('click', (e) => {
                    const productIndex = parseInt(e.currentTarget.dataset.productIndex);
                    showProductModal(productIndex);
                });
            });
        }

        // Function to render the cart page
        function renderCartPage() {
            setActiveNav(''); // No active nav link for this page
            let cartItemsHtml = '';
            let subtotal = 0;

            if (cart.length > 0) {
                cartItemsHtml = cart.map(item => {
                    subtotal += item.price * item.quantity;
                    return `
                        <div class="flex items-center justify-between py-4 border-b border-gray-200">
                            <div class="flex items-center space-x-4">
                                <img src="${item.image1}" alt="${item.name}" class="w-16 h-16 object-cover rounded-lg"/>
                                <div>
                                    <h3 class="font-bold text-gray-900">${item.name}</h3>
                                    <p class="text-sm text-gray-600">${item.description}</p>
                                    <p class="text-sm font-medium text-gray-500">Qty: ${item.quantity}</p>
                                </div>
                            </div>
                            <p class="font-bold text-gray-900">${(item.price * item.quantity).toFixed(2)}</p>
                        </div>
                    `;
                }).join('');
            } else {
                cartItemsHtml = `
                    <div class="text-center py-8 text-gray-500">
                        <p>Your cart is empty.</p>
                    </div>
                `;
            }

            mainContent.innerHTML = `
                <div class="bg-gray-100 py-16 min-h-screen">
                    <div class="container mx-auto px-4 max-w-3xl">
                        <h2 class="manage-title text-4xl font-bold text-gray-900 mb-6">Your Cart</h2>
                        <div class="bg-white p-6 rounded-xl shadow-lg">
                            <div class="space-y-4">
                                ${cartItemsHtml}
                            </div>
                            <div class="flex justify-end items-center mt-6 pt-4 border-t border-gray-200">
                                <span class="text-xl font-bold text-gray-900">Subtotal: ${subtotal.toFixed(2)}</span>
                            </div>
                            <div class="flex justify-end mt-4">
                                <button id="checkoutFromCartBtn" class="bg-[#e5733e] text-white font-bold py-3 px-8 rounded-full shadow-lg transition-colors hover:bg-[#d16434]">
                                    Checkout
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Attach event listener for the checkout button on the cart page
            document.getElementById('checkoutFromCartBtn').addEventListener('click', () => {
                renderCheckoutPage(cart);
            });
        }

        // Function to render the admin dashboard page
        function renderAdminDashboard() {
            setActiveNav('admin-dashboard');

            mainContent.innerHTML = `
                <div class="bg-gray-100 py-16 min-h-screen">
                    <div class="container mx-auto px-4">
                        <!-- Admin Dashboard Header -->
                        <div class="flex justify-between items-center mb-8">
                            <div>
                                <h1 class="manage-title text-4xl font-bold text-gray-900">Admin Portal</h1>
                                <p class="text-gray-600 mt-2">
                                    Welcome, <span class="admin-email">${loggedInUserEmail}</span>!
                                </p>
                            </div>
                            <button id="logoutBtn" class="flex items-center space-x-2 text-gray-600 hover:text-[#d17855] transition-colors">
                                <span>Logout</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </button>
                        </div>
                        <p class="text-gray-600 max-w-2xl mb-8">
                            Oversee all aspects of Metropolitan Studio from this central hub.
                        </p>

                        <!-- Admin Dashboard Grid of Cards -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            <!-- Manage Procurement Card -->
                            <div id="manageProcurementCard" class="admin-card">
                                <div class="admin-card-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="manage-title text-lg font-bold text-gray-900">Manage Procurement</h2>
                                    <p class="text-sm text-gray-500">View and manage all products.</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            `;

            // Attach event listeners for the dashboard cards and logout button
            document.getElementById('manageProcurementCard').addEventListener('click', renderManageProcurementPage);
            document.getElementById('logoutBtn').addEventListener('click', () => {
                isLoggedIn = false;
                renderCatalogPage();
            });
        }
        
        // Function to render the new checkout page
        function renderCheckoutPage(items) {
            setActiveNav('');
            let subtotal = 0;

            const itemsHtml = items.map(item => {
                const itemTotal = item.price * item.quantity;
                subtotal += itemTotal;
                return `
                    <div class="checkout-item">
                        <p class="font-medium text-gray-800">${item.name} (x${item.quantity})</p>
                        <p class="font-medium text-gray-800">${itemTotal.toFixed(2)}</p>
                    </div>
                `;
            }).join('');
            
            const total = subtotal;

            mainContent.innerHTML = `
                <div class="bg-gray-100 py-16 min-h-screen">
                    <div class="container mx-auto px-4 max-w-xl">
                        <div class="bg-white p-8 rounded-xl shadow-lg">
                            <h2 class="text-3xl font-bold text-gray-900 mb-2">Checkout</h2>
                            <p class="text-gray-600 mb-8">Please review your order and complete your purchase.</p>

                            <!-- Order Summary -->
                            <div class="border-b border-gray-200 pb-4 mb-4">
                                <h3 class="text-xl font-bold text-gray-800 mb-4">Order Summary</h3>
                                <div class="space-y-2">
                                    ${itemsHtml}
                                </div>
                            </div>
                            
                            <!-- Totals -->
                            <div class="space-y-2 text-gray-700">
                                <div class="flex justify-between">
                                    <span class="font-medium">Subtotal</span>
                                    <span class="font-bold">${subtotal.toFixed(2)}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium">Taxes</span>
                                    <span class="text-sm text-gray-500">Calculated at next step</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="font-medium">Shipping</span>
                                    <span class="text-sm text-gray-500">Calculated at next step</span>
                                </div>
                                <div class="flex justify-between pt-4 mt-4 border-t border-gray-200">
                                    <span class="text-xl font-bold">Total</span>
                                    <span class="text-xl font-bold">${total.toFixed(2)}</span>
                                </div>
                            </div>

                            <!-- Payment Section -->
                            <div class="mt-8 pt-6 border-t border-gray-200">
                                <h3 class="text-xl font-bold text-gray-800 mb-4">Payment Method</h3>
                                <div class="bg-gray-100 p-4 rounded-lg text-center text-gray-600 text-sm mb-6">
                                    You will be redirected to PayPal to complete your purchase.
                                </div>
                                <button id="payWithPaypalBtn" class="bg-[#003087] text-white font-bold py-3 px-8 rounded-full shadow-lg transition-colors hover:bg-[#002868] w-full">
                                    Pay with PayPal
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        // Function to render the procurement management page
        function renderManageProcurementPage() {
            setActiveNav('admin-procurement');

            // Generate HTML for the image gallery
            const imageGalleryHtml = products.map((product, index) => `
                <div class="image-container" data-product-id="${product.id}" data-product-index="${index}">
                    <img src="${product.images[0]}" alt="${product.description}" class="w-full h-full object-cover"/>
                    <div class="button-overlay">
                        <button class="edit-button" data-product-index="${index}">Edit</button>
                        <button class="delete-button" data-product-id="${product.id}">Delete</button>
                    </div>
                </div>
            `).join('');

            mainContent.innerHTML = `
                <div class="bg-gray-100 py-16 min-h-screen">
                    <div class="container mx-auto px-4">
                        <!-- Header for Manage Procurement -->
                        <div class="flex justify-between items-center mb-8">
                            <!-- Left side: Back button and title -->
                            <div class="flex items-center space-x-4">
                                <button id="backToAdminBtn" class="text-gray-500 hover:text-gray-900 focus:outline-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>
                                <div>
                                    <h1 class="manage-title text-2xl font-bold text-gray-900">Manage Procurement</h1>
                                    <p class="text-gray-600 text-sm">Modify existing products or add new ones.</p>
                                </div>
                            </div>
                            <!-- Right side: Add Image button and Logout -->
                            <div class="flex items-center space-x-4">
                                <button id="addProductBtn" class="bg-[#f09359] hover:bg-[#d17855] text-white font-bold py-2 px-6 rounded-full shadow-lg transition-colors">
                                    + Add Image
                                </button>
                                <button id="logoutBtn" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-6 rounded-full shadow-lg transition-colors">
                                    Logout
                                </button>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-xl shadow-lg">
                            <h2 class="manage-title text-xl font-bold text-gray-800 mb-2">Catalog Images</h2>
                            <p class="text-gray-600 text-sm mb-6">A list of all images in the procurement catalog.</p>
                            <!-- Image Gallery Grid -->
                            <div id="image-gallery" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                                ${imageGalleryHtml}
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Attach event listeners for the new page
            document.getElementById('addProductBtn').addEventListener('click', () => {
                addProductModal.classList.remove('hidden');
                addProductModal.classList.add('flex');
            });

            document.getElementById('backToAdminBtn').addEventListener('click', renderAdminDashboard);
            document.getElementById('logoutBtn').addEventListener('click', () => {
                isLoggedIn = false;
                renderCatalogPage();
            });

            document.querySelectorAll('.edit-button').forEach(button => {
                button.addEventListener('click', (e) => {
                    const productIndex = parseInt(e.target.dataset.productIndex);
                    openEditModal(productIndex);
                });
            });

            document.querySelectorAll('.delete-button').forEach(button => {
                button.addEventListener('click', (e) => {
                    productIdToDelete = e.target.dataset.productId;
                    deleteModal.classList.remove('hidden');
                    deleteModal.classList.add('flex');
                });
            });
        }

        // Function to open the edit product modal with data
        function openEditModal(index) {
            if (index < 0 || index >= products.length) return;
            const product = products[index];
            productIndexToEdit = index;
            document.getElementById('editProductId').value = product.id;
            document.getElementById('editProductDescription').value = product.description;
            document.getElementById('editProductPrice').value = product.price.toFixed(2);
            document.getElementById('currentImagesPreviewContainer').innerHTML = `
                <div class="relative w-full h-24">
                    <img src="${product.images[0]}" alt="${product.description}" class="w-full h-full object-cover rounded-lg"/>
                </div>
            `;
            editProductModal.classList.remove('hidden');
            editProductModal.classList.add('flex');
        }

        // Function to update the images array with new images from a file input
        function updateImages(product, files) {
            const newImages = Array.from(files).map(file => URL.createObjectURL(file));
            product.images = newImages; // This is a simplified approach, in a real app you'd upload and get URLs
        }

        // Function to handle adding a product to the cart
        function addToCart() {
            const product = products[currentProductIndex];
            if (product) {
                // Check if the product is already in the cart
                const existingItem = cart.find(item => item.id === product.id);
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cart.push({ ...product, quantity: 1 });
                }
                updateCartCount();
                showCartPopup(product.name);
            }
        }

        // Function to show the "Added to Cart" popup
        function showCartPopup(productId) {
            const popupText = document.getElementById('cart-popup-text');
            popupText.textContent = `"${productId}" has been added to your cart.`;
            cartPopup.classList.remove('hidden');
            setTimeout(() => {
                cartPopup.classList.add('show');
            }, 10); // A small delay to allow for the transition
            setTimeout(() => {
                cartPopup.classList.remove('show');
                setTimeout(() => {
                    cartPopup.classList.add('hidden');
                }, 300); // Wait for the fade-out transition to finish
            }, 3000); // Hide the popup after 3 seconds
        }

        // Function to show the product view modal
        function showProductModal(index) {
            if (index < 0 || index >= products.length) return; // Ensure index is valid
            const product = products[index];
            currentProductIndex = index;
            currentImageIndex = 0; // Reset image index when a new product is viewed

            let images = [product.image1, product.image2, product.image3].filter(img => img);

            // Show the first image
            document.getElementById('productViewImage').src = images[currentImageIndex];
            document.getElementById('productViewId').textContent = product.name;
            document.getElementById('productViewPrice').textContent = `${product.price}`;
            document.getElementById('productViewDescription').textContent = product.description;

            // Show the modal
            productViewModal.classList.remove('hidden');
            productViewModal.classList.add('flex');

            // Handle navigation button visibility
            document.getElementById('prevProductBtn').style.visibility = currentImageIndex > 0 ? 'visible' : 'hidden';
            document.getElementById('nextProductBtn').style.visibility = currentImageIndex < images.length - 1 ? 'visible' : 'hidden';
        }


        // Event listeners for modals
        document.getElementById('closeProductView').addEventListener('click', () => {
            productViewModal.classList.add('hidden');
            productViewModal.classList.remove('flex');
        });

        document.getElementById('cancelAddProduct').addEventListener('click', () => {
            addProductModal.classList.add('hidden');
            addProductModal.classList.remove('flex');
        });

        document.getElementById('cancelEditProduct').addEventListener('click', () => {
            editProductModal.classList.add('hidden');
            editProductModal.classList.remove('flex');
        });

        document.getElementById('cancelDelete').addEventListener('click', () => {
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');
        });


        // Event listener for the "add product" form submission
        document.getElementById('addProductForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('productId').value;
            const description = document.getElementById('productDescription').value;
            const price = parseFloat(document.getElementById('productPrice').value);
            const imageFiles = document.getElementById('productImages').files;

            // Simple validation
            if (products.find(p => p.id === id)) {
                // In a real application, you might show a proper error message here.
                console.error("Product ID already exists.");
                return;
            }

            const images = Array.from(imageFiles).map(file => URL.createObjectURL(file));

            const newProduct = {
                id,
                images,
                description,
                price
            };

            products.push(newProduct);
            addProductModal.classList.add('hidden');
            addProductModal.classList.remove('flex');
            this.reset();
            renderManageProcurementPage(); // Re-render the page to show the new product
        });

        // Event listener for the "edit product" form submission
        document.getElementById('editProductForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const productToEdit = products[productIndexToEdit];
            if (productToEdit) {
                const id = document.getElementById('editProductId').value;
                const description = document.getElementById('editProductDescription').value;
                const price = parseFloat(document.getElementById('editProductPrice').value);
                const fileInput = document.getElementById('editProductImages');

                productToEdit.id = id;
                productToEdit.description = description;
                productToEdit.price = price;

                // Handle new images if they are selected
                if (fileInput.files.length > 0) {
                    const newImages = Array.from(fileInput.files).map(file => URL.createObjectURL(file));
                    productToEdit.images = newImages; // Simplified update
                }

                editProductModal.classList.add('hidden');
                editProductModal.classList.remove('flex');
                renderManageProcurementPage(); // Re-render the page
            }
        });

        // Event listener for the delete confirmation button
        document.getElementById('confirmDelete').addEventListener('click', () => {
            if (productIdToDelete) {
                products = products.filter(product => product.id !== productIdToDelete);
                // Also remove from cart if it exists
                cart = cart.filter(item => item.id !== productIdToDelete);
                updateCartCount();

                productIdToDelete = null;
                deleteModal.classList.add('hidden');
                deleteModal.classList.remove('flex');
                renderManageProcurementPage(); // Re-render the page after deletion
            }
        });

        // Event listener for previous product button
        document.getElementById('prevProductBtn').addEventListener('click', () => {
            if (currentImageIndex > 0) {
                currentImageIndex--;
                const product = products[currentProductIndex];
                document.getElementById('productViewImage').src = product.images[currentImageIndex];
            }
            // Update button visibility
            document.getElementById('prevProductBtn').style.visibility = currentImageIndex > 0 ? 'visible' : 'hidden';
            document.getElementById('nextProductBtn').style.visibility = currentImageIndex < products[currentProductIndex].images.length - 1 ? 'visible' : 'hidden';
        });

        // Event listener for next product button
        document.getElementById('nextProductBtn').addEventListener('click', () => {
            const product = products[currentProductIndex];
            if (currentImageIndex < product.images.length - 1) {
                currentImageIndex++;
                document.getElementById('productViewImage').src = product.images[currentImageIndex];
            }
            // Update button visibility
            document.getElementById('prevProductBtn').style.visibility = currentImageIndex > 0 ? 'visible' : 'hidden';
            document.getElementById('nextProductBtn').style.visibility = currentImageIndex < products[currentProductIndex].images.length - 1 ? 'visible' : 'hidden';
        });

        // Event listener for the "Add to Cart" button inside the modal
        document.getElementById('addToCartBtn').addEventListener('click', addToCart);
        
        // NEW: Event listener for the "Buy Now" button inside the modal
        document.getElementById('buyNowBtn').addEventListener('click', () => {
            // Get the product from the current product index
            const product = products[currentProductIndex];
            // Render the checkout page with the single product
            renderCheckoutPage([{...product, quantity: 1}]);
            // Close the product view modal after rendering the checkout page
            productViewModal.classList.add('hidden');
            productViewModal.classList.remove('flex');
        });
        
        // NEW: Event listener for the cart icon in the header
        cartIconContainer.addEventListener('click', renderCartPage);

        // Event listener for navigation links
        navAdminLink.addEventListener('click', function(e) {
            e.preventDefault();
            if (isLoggedIn) {
                renderAdminDashboard();
            } else {
                adminLoginModal.classList.remove('hidden');
                adminLoginModal.classList.add('flex');
                loginError.classList.add('hidden');
            }
        });

        navCatalogLink.addEventListener('click', function(e) {
            e.preventDefault();
            renderCatalogPage();
        });

        adminLoginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('adminEmail').value;
            const password = document.getElementById('adminPassword').value;

            // Simple hardcoded login for demonstration
            if (email === loggedInUserEmail && password === "123456") {
                isLoggedIn = true;
                adminLoginModal.classList.add('hidden');
                adminLoginModal.classList.remove('flex');
                renderAdminDashboard();
            } else {
                loginError.textContent = "Invalid email or password.";
                loginError.classList.remove('hidden');
            }
        });

        // Initialize the page with the catalog view and cart count
        window.onload = () => {
            renderCatalogPage();
            updateCartCount();
        };
    </script>
</body>
</html>
