<?php
session_start();
include 'db_connect.php';

$loginError = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login_submit'])) {
    $email = $_POST['clientEmail'];
    $password = $_POST['clientPassword'];

    $stmt = $conn->prepare("SELECT id, name, email, password FROM met_clients WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $client = $result->fetch_assoc();
        if (password_verify($password, $client['password'])) {
            $_SESSION['client_logged_in'] = true;
            $_SESSION['client_id'] = $client['id'];
            $_SESSION['client_name'] = $client['name'];
            $_SESSION['client_email'] = $client['email'];
            header("Location: client_dashboard.php");
            exit();
        } else {
            $loginError = "Invalid password.";
        }
    } else {
        $loginError = "No account found with that email.";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Portal - Metropolitan Studio</title>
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

        /* Styles specific to index.html that might not be needed here, but included for consistency */
        .product-card, .product-image-container, .product-image, .product-details, .product-title, .product-price, .action-button, .modal-bg, .product-modal .modal-content, .cart-modal .modal-content, .quotation-modal .modal-content, .modal-close-button, .product-gallery-thumb, .product-gallery-thumb.active, .cart-item, .cart-item:last-child, .cart-item-image, .cart-item-details, .cart-item-title, .cart-item-price, .cart-item-remove, .cart-summary, .form-label, .form-input, .form-textarea, .select2-container--default .select2-selection--single, .select2-container--default .select2-selection--single .select2-selection__rendered, .select2-container--default .select2-selection--single .select2-selection__arrow, .select2-container--default.select2-container--focus .select2-selection--single, .select2-dropdown, .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            /* These styles are from index.html and are included to maintain the exact style consistency. */
            /* They might not all be directly used in this file but are part of the shared design language. */
        }
    </style>
</head>
<body class="bg-gray-100">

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
                    <!-- Search Form (optional, can be removed if not needed on login pages) -->
                    <form id="searchForm" class="flex items-center">
                        <input type="search" id="searchInput" placeholder="Search by Product ID..." class="w-48 bg-gray-700 text-white rounded-full py-1 px-3 focus:outline-none focus:ring-2 focus:ring-f09359">
                        <button type="submit" class="ml-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white cursor-pointer" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Navbar -->
            <nav class="flex justify-center items-center text-sm font-medium pt-4 border-t border-gray-700">
                <a href="index.html" class="nav-link px-6 text-sm font-medium transition-colors">PROCUREMENT CATALOG</a>
                <a href="admin_portal.php" class="nav-link px-6 text-sm font-medium transition-colors">ADMIN PORTAL</a>
                <a href="blog.php" class="nav-link px-6 text-sm font-medium transition-colors">BLOG</a>
                <a href="employee_portal.php" class="nav-link px-6 text-sm font-medium transition-colors">EMPLOYEE LOGIN</a>
                <a href="client_portal.php" class="nav-link active px-6 text-sm font-medium transition-colors">CLIENT LOGIN</a>
            </nav>
        </div>
    </header>

    <main class="bg-gray-100 py-16 min-h-screen">
        <div class="container mx-auto px-4">
            <div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-lg">
                <h1 class="logo-text text-3xl text-center text-[#f09359] mb-6">Client Portal</h1>
            <form method="POST" action="client_portal.php" class="space-y-6">
                <div>
                    <label for="clientEmail" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="clientEmail" name="clientEmail" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
                <div>
                    <label for="clientPassword" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="clientPassword" name="clientPassword" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                </div>
                <?php if ($loginError): ?>
                    <p class="text-red-500 text-xs italic"><?php echo $loginError; ?></p>
                <?php endif; ?>
                <div>
                    <button type="submit" name="login_submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#f09359] hover:bg-[#d17855] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Sign in</button>
                </div>
                <div class="text-center">
                    <a href="client_register.php" class="text-sm text-blue-600 hover:underline">Create an account</a>
                </div>
            </form>
        </div>
        </div>
    </main>
</body>
</html>