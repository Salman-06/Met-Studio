<?php
include 'db_connect.php'; // Include your database connection

$product = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare a select statement
    // Removed 'description' from SELECT query
    $sql = "SELECT id, product_id, price, image_paths FROM met_products WHERE id = ?";

    if ($stmt = $conn->prepare($sql)) {
        // Bind variables to the prepared statement as parameters
        $stmt->bind_param("i", $id);

        // Attempt to execute the prepared statement
        if ($stmt->execute()) {
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $product = $result->fetch_assoc();
                // Decode image paths
                $product['image_paths'] = json_decode($product['image_paths'], true);
                if (!is_array($product['image_paths'])) {
                    $product['image_paths'] = [];
                }
            }
        }
        // Close statement
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $product ? htmlspecialchars($product['product_id']) : 'Product Not Found'; ?> - Metropolitan Studio
    </title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f8f8;
            color: #333333;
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
        .product-gallery-thumb {
            width: 100px; /* Fixed width for thumbnails */
            height: 100px; /* Fixed height for thumbnails */
            object-fit: cover;
            cursor: pointer;
            border: 2px solid transparent;
            transition: border-color 0.2s;
        }
        .product-gallery-thumb.active {
            border-color: #f09359;
        }
        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.625rem 1.25rem; /* py-2.5 px-5 */
            border-radius: 9999px; /* rounded-full */
            font-weight: 600; /* font-semibold */
            font-size: 0.875rem; /* text-sm */
            line-height: 1.25rem; /* leading-tight */
            transition: all 0.2s ease-in-out;
            cursor: pointer;
            text-decoration: none; /* remove underline for links */
        }
        .action-button.primary {
            background-color: #f09359;
            color: white;
            border: 1px solid #f09359;
        }
        .action-button.primary:hover {
            background-color: #d17855;
            border-color: #d17855;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <header class="header-bg text-white shadow-md">
        <div class="container mx-auto px-4 py-8 relative">
            <!-- Logo and shopping cart -->
            <div class="flex justify-between items-center mb-6">
                <div class="flex-grow"></div>
                <div class="flex-shrink-0">
                    <h1 class="logo-text text-center">Metropolitan Studio<sup class="text-sm align-super">&reg;</sup></h1>
                </div>
                <div class="flex-grow flex justify-end items-center space-x-6">
                    <!-- Search Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white cursor-pointer" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>

                    <!-- Shopping Cart SVG Icon -->
                    <div class="relative cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1 py-0 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-500 rounded-full">0</span>
                    </div>
                </div>
            </div>

            <!-- Navbar -->
            <nav class="flex justify-center items-center text-sm font-medium pt-4 border-t border-gray-700">
                <a href="index.html" class="nav-link active px-6 text-sm font-medium transition-colors">PROCUREMENT CATALOG</a>
                <a href="admin_portal.php" class="nav-link px-6 text-sm font-medium transition-colors">ADMIN PORTAL</a>
            </nav>
        </div>
    </header>

    <main class="py-16 bg-gray-100 min-h-screen">
        <div class="container mx-auto px-4">
            <?php if ($product): ?>
                <div class="bg-white p-8 rounded-xl shadow-lg flex flex-col lg:flex-row gap-8">
                    <!-- Product Image Gallery -->
                    <div class="lg:w-1/2">
                        <div class="mb-4 aspect-w-16 aspect-h-9">
                            <img id="main-product-image" src="<?php echo htmlspecialchars($product['image_paths'][0] ?? 'https://placehold.co/800x600/f3f4f6/333333?text=No+Image'); ?>" alt="<?php echo htmlspecialchars($product['product_id']); ?>" class="w-full h-full object-contain rounded-lg shadow-md">
                        </div>
                        <?php if (count($product['image_paths']) > 1): ?>
                            <div class="flex gap-2 mt-4 overflow-x-auto pb-2">
                                <?php foreach ($product['image_paths'] as $index => $image_path): ?>
                                    <img src="<?php echo htmlspecialchars($image_path); ?>" alt="Thumbnail <?php echo $index + 1; ?>" class="product-gallery-thumb rounded-md <?php echo $index === 0 ? 'active' : ''; ?>" data-image-index="<?php echo $index; ?>">
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Product Details -->
                    <div class="lg:w-1/2 flex flex-col justify-between">
                        <div>
                            <h1 class="text-4xl font-bold text-gray-900 mb-4"><?php echo htmlspecialchars($product['product_id']); ?></h1>
                            <!-- Removed Product Description display -->
                            <p class="text-3xl font-semibold text-[#d17855] mb-8">
                                $<?php echo number_format($product['price'], 2); ?>
                            </p>
                        </div>
                        <div class="flex gap-4">
                            <button class="action-button primary">Add to Cart</button>
                            <a href="#contact" class="action-button secondary">Inquire About This Product</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-white p-8 rounded-xl shadow-lg text-center">
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">Product Not Found</h1>
                    <p class="text-gray-700 mb-6">The product you are looking for does not exist or the ID is invalid.</p>
                    <a href="index.html" class="action-button primary">Back to Catalog</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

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
                                <path d="M12 2.163c3.204 0 3.584.013 4.858.071 1.171.056 1.84.246 2.502.505a4.34 4.34 0 012.39 2.39c.259.662.45 1.331.505 2.502.058 1.274.07 1.654.07 4.858s-.012 3.584-.07 4.858c-.055 1.171-.246 1.84-.505 2.502a4.34 4.34 0 01-2.39 2.39c-.662.259-1.331.45-2.502.505-1.274.058-1.654.07-4.858.07s-3.584-.012-4.858-.07c-1.171-.055-1.84-.246-2.502-.505a4.34 4.34 0 01-2.39-2.39c-.259-.662-.45-1.331-.505-2.502-.058-1.274-.07-1.654-.07-4.858s.012-3.584.07-4.858c.055-1.171.246-1.84.505-2.502a4.34 4.34 0 012.39-2.39c.662-.259 1.331-.45 2.502-.505 1.274-.058 1.654-.07 4.858-.07zm0-2.163c-3.267 0-3.682.013-4.957.071-1.206.058-2.022.25-2.73.522a6.438 6.438 0 00-3.714 3.714c-.272.708-.464 1.524-.522 2.73-.058 1.275-.07 1.69-.07 4.957s.012 3.682.07 4.957c.058 1.206.25 2.022.522 2.73a6.438 6.438 0 003.714 3.714c.708.272 1.524.464 2.73.522 1.275.058 1.69.07 4.957.07s3.682-.012 4.957-.07c1.206-.058 2.022-.25 2.73-.522a6.438 6.438 0 003.714-3.714c.272-.708.464-1.524.522-2.73-.058-1.275-.07-1.69-.07-4.957s-.012-3.682-.07-4.957c-.058-1.206-.25-2.022-.522-2.73a6.438 6.438 0 00-3.714-3.714c-.708-.272-1.524-.464-2.73-.522-1.275-.058-1.69-.07-4.957-.07zm0 4.148a4.57 4.57 0 100 9.14 4.57 4.57 0 000-9.14zm0 7.478a2.908 2.908 0 110-5.816 2.908 2.908 0 010 5.816zM18.42 5.58a1.08 1.08 0 100 2.16 1.08 1.08 0 000-2.16z"/>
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

    <?php if ($product): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mainProductImage = document.getElementById('main-product-image');
            const thumbnails = document.querySelectorAll('.product-gallery-thumb');

            thumbnails.forEach(thumb => {
                thumb.addEventListener('click', function() {
                    // Update main image
                    mainProductImage.src = this.src;

                    // Update active class for thumbnails
                    thumbnails.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        });
    </script>
    <?php endif; ?>
</body>
</html>
