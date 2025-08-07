<?php
session_start();
include 'db_connect.php';

$loggedInUserEmail = "manager@metropolitan.studio"; // Default admin email for display

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin_portal.php"); // Redirect to login page after logout
    exit();
}

// Handle Login
$loginError = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login_submit'])) {
    $email = $_POST['adminEmail'];
    $password = $_POST['adminPassword'];

    // Prepare a select statement to fetch user by email
    $sql = "SELECT id, email, password FROM met_users WHERE email = ?";

    if ($stmt = $conn->prepare($sql)) {
        // Bind variables to the prepared statement as parameters
        $stmt->bind_param("s", $param_email);
        $param_email = $email;

        // Attempt to execute the prepared statement
        if ($stmt->execute()) {
            // Store result
            $stmt->store_result();

            // Check if email exists, if yes then verify password
            if ($stmt->num_rows == 1) {
                // Bind result variables
                $stmt->bind_result($id, $db_email, $db_password); // $db_password is the password from the database
                if ($stmt->fetch()) {
                    // IMPORTANT: In a real application, you MUST use password_verify($password, $db_password)
                    // if your database stores hashed passwords (which it should!).
                    // For this demo, we are comparing plain text passwords as per the current setup.
                    if ($password === $db_password) {
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['admin_email'] = $db_email;
                        header("Location: admin_portal.php"); // Redirect to dashboard
                        exit();
                    } else {
                        $loginError = "Invalid password.";
                    }
                }
            } else {
                $loginError = "No account found with that email.";
            }
        } else {
            $loginError = "Oops! Something went wrong. Please try again later.";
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
    <title>Metropolitan Studio - Admin Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
    </style>
</head>
<body>

    <!-- Header Section -->
    <header class="header-bg text-white shadow-md">
        <div class="container mx-auto px-4 py-8 relative">
            <!-- Logo and shopping cart (cart is not functional on admin portal) -->
            <div class="flex justify-between items-center mb-6">
                <div class="flex-grow"></div>
                <div class="flex-shrink-0">
                    <h1 class="logo-text text-center">Metropolitan Studio<sup class="text-sm align-super">&reg;</sup></h1>
                </div>
                <div class="flex-grow flex justify-end items-center space-x-6">
                    <!-- Search Icon (optional, based on image interpretation) -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white cursor-pointer" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>

                    <!-- Shopping Cart SVG Icon (non-functional on admin portal) -->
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
                <a href="index.html" class="nav-link px-6 text-sm font-medium transition-colors">PROCUREMENT CATALOG</a>
                <a href="admin_portal.php" class="nav-link active px-6 text-sm font-medium transition-colors">ADMIN PORTAL</a>
                <a href="blog.php" class="nav-link px-6 text-sm font-medium transition-colors">BLOG</a>
                <a href="employee_portal.php" class="nav-link px-6 text-sm font-medium transition-colors">EMPLOYEE LOGIN</a>
                <a href="client_portal.php" class="nav-link px-6 text-sm font-medium transition-colors">CLIENT LOGIN</a>
            </nav>
        </div>
    </header>

    <!-- Main Content Section -->
    <main id="main-content">
        <?php if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true): ?>
            <!-- Admin Login Form -->
            <div class="bg-gray-100 py-16 min-h-screen flex items-center justify-center">
                <div class="modal-content bg-white p-8 rounded-xl text-center">
                    <h2 class="manage-title text-2xl font-bold text-gray-900 mb-2">Admin Login</h2>
                    <p class="text-gray-600 text-sm mb-6">Enter your credentials to access the dashboard.</p>
                    <form id="adminLoginForm" method="POST" action="admin_portal.php" class="space-y-4">
                        <div class="text-left">
                            <label for="adminEmail" class="form-label text-gray-800">Email</label>
                            <input type="email" id="adminEmail" name="adminEmail" value="manager@metropolitan.studio" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"/>
                        </div>
                        <div class="text-left">
                            <label for="adminPassword" class="form-label text-gray-800">Password</label>
                            <input type="password" id="adminPassword" name="adminPassword" value="123456" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"/>
                        </div>
                        <?php if (!empty($loginError)): ?>
                            <p id="loginError" class="text-red-500 text-sm"><?php echo $loginError; ?></p>
                        <?php endif; ?>
                        <div class="flex justify-end pt-4">
                            <button type="submit" name="login_submit" class="bg-[#f09359] hover:bg-[#d17855] text-white font-bold py-2 px-4 rounded-full transition-colors">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <!-- Admin Dashboard -->
            <div id="admin-dashboard-view" class="bg-gray-100 py-16 min-h-screen">
                <div class="container mx-auto px-4">
                    <!-- Admin Dashboard Header -->
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <h1 class="manage-title text-4xl font-bold text-gray-900">Admin Portal</h1>
                            <p class="text-gray-600 mt-2">
                                Welcome, <span class="admin-email"><?php echo htmlspecialchars($_SESSION['admin_email']); ?></span>!
                            </p>
                        </div>
                        <a href="admin_portal.php?logout=true" id="logoutBtn" class="flex items-center space-x-2 text-gray-600 hover:text-[#d17855] transition-colors">
                            <span>Logout</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                    <p class="text-gray-600 max-w-2xl mb-8">
                        Oversee all aspects of Metropolitan Studio from this central hub.
                    </p>

                    <!-- Admin Dashboard Grid of Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Manage Procurement Card -->
                        <div id="manageProcurementCard" class="admin-card" data-section="procurement">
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

                        <!-- Manage Clients Card -->
                        <a href="manage_clients.php" class="admin-card" data-section="clients">
                            <div class="admin-card-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h2a2 2 0 002-2V7a2 2 0 00-2-2h-3V3H8v2H5a2 2 0 00-2 2v11a2 2 0 002 2h2m0 0l3-3m-3 3v-3m0 3h3m3-3h3m-3 0V9m0 0a2 2 0 012-2h2a2 2 0 012 2v2m-6 0h.01M12 12h.01" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="manage-title text-lg font-bold text-gray-900">Manage Clients</h2>
                                <p class="text-sm text-gray-500">Manage client accounts and details.</p>
                            </div>
                        </a>

                        <!-- Manage Projects Card -->
                        <a href="manage_projects.php" class="admin-card" data-section="projects">
                            <div class="admin-card-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="manage-title text-lg font-bold text-gray-900">Manage Projects</h2>
                                <p class="text-sm text-gray-500">Create, assign, and track client projects.</p>
                            </div>
                        </a>

                        <!-- Manage Blog Card -->
                        <a href="manage_blog.php" class="admin-card" data-section="blog">
                            <div class="admin-card-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13H9a2 2 0 00-2 2v-2m7-12h2m-6 4h6m-6 4h2" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="manage-title text-lg font-bold text-gray-900">Manage Blog</h2>
                                <p class="text-sm text-gray-500">Create, edit, and delete blog posts.</p>
                            </div>
                        </a>

                                                <!-- Manage Employees Card -->
                        <a href="manage_employees.php" class="admin-card">
                            <div class="admin-card-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="manage-title text-lg font-bold text-gray-900">Manage Employees</h2>
                                <p class="text-sm text-gray-500">Add or terminate employee accounts.</p>
                            </div>
                        </a>

                        <!-- Manage Quotations Card -->
                        <a href="manage_quotations.php" class="admin-card" data-section="quotations">
                            <div class="admin-card-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="manage-title text-lg font-bold text-gray-900">Manage Quotations</h2>
                                <p class="text-sm text-gray-500">View and manage client quotation requests.</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        <?php endif; ?>
    </main>

    <!-- Modal for deleting products -->
    <div id="deleteModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-sm">
            <h3 class="text-xl font-bold mb-4">Confirm Deletion</h3>
            <p class="text-gray-700 mb-6">Are you sure you want to delete this product? This action cannot be undone.</p>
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
                <!-- Product Description -->
                <div>
                    <label for="productDescription" class="form-label text-gray-800">Product Description</label>
                    <textarea id="productDescription" rows="3" placeholder="A brief description of the product..." class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                </div>
                <!-- Product Images -->
                <div>
                    <label for="productImages" class="form-label text-gray-800">Product Images (up to 3)</label>
                    <input type="file" id="productImages" accept="image/*" multiple required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100"/>
                    <div id="imagePreviewsContainer" class="mt-4 grid grid-cols-3 gap-4">
                        <!-- Image previews will be dynamically added here -->
                    </div>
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
                    <input type="text" id="editProductId" readonly class="w-full rounded-lg border-gray-300 shadow-sm bg-gray-100 cursor-not-allowed"/>
                </div>
                <!-- Product Description -->
                <div>
                    <label for="editProductDescription" class="form-label text-gray-800">Product Description</label>
                    <textarea id="editProductDescription" rows="3" placeholder="A brief description of the product..." class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                </div>
                <!-- Product Images -->
                <div>
                    <label class="form-label text-gray-800">Current Images</label>
                    <div id="currentImagesPreviewContainer" class="grid grid-cols-3 gap-4">
                        <!-- Current image previews will be dynamically added here -->
                    </div>
                    <label for="editProductImages" class="form-label text-gray-800 mt-4">Add/Replace Images (optional, up to 3)</label>
                    <input type="file" id="editProductImages" accept="image/*" multiple class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100"/>
                    <div id="newImagesPreviewContainer" class="mt-4 grid grid-cols-3 gap-4">
                        <!-- New image previews will be dynamically added here -->
                    </div>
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

            <!-- Manage Procurement Page (hidden by default, shown via JS) -->
            <div id="manage-procurement-view" class="bg-gray-100 py-16 min-h-screen hidden">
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
                        <!-- Right side: Add Image button -->
                        <div class="flex items-center space-x-4">
                            <button id="addProductBtn" class="bg-[#f09359] hover:bg-[#d17855] text-white font-bold py-2 px-6 rounded-full shadow-lg transition-colors">
                                + Add Product
                            </button>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-lg">
                        <h2 class="manage-title text-xl font-bold text-gray-800 mb-2">Catalog Products</h2>
                        <p class="text-gray-600 text-sm mb-6">A list of all products in the procurement catalog.</p>
                        <!-- Product Gallery Grid -->
                        <div id="product-gallery" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                            <!-- Products will be loaded here via JavaScript -->
                        </div>
                        <div id="noProductsMessage" class="col-span-full text-center py-8 text-gray-500 hidden">
                            <p>No products in the catalog yet.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Placeholder for other admin sections -->
            <div id="manage-clients-view" class="bg-gray-100 py-16 min-h-screen hidden">
                <div class="container mx-auto px-4">
                    <button id="backToAdminBtnClients" class="text-gray-500 hover:text-gray-900 focus:outline-none mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to Dashboard
                    </button>
                    <h1 class="manage-title text-4xl font-bold text-gray-900 mb-4">Manage Clients</h1>
                    <p class="text-gray-600">This section is under construction. Client management features will be added here.</p>
                </div>
            </div>

            <div id="manage-blog-view" class="bg-gray-100 py-16 min-h-screen hidden">
                <div class="container mx-auto px-4">
                    <button id="backToAdminBtnBlog" class="text-gray-500 hover:text-gray-900 focus:outline-none mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline-block mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to Dashboard
                    </button>
                    <h1 class="manage-title text-4xl font-bold text-gray-900 mb-4">Manage Blog</h1>
                    <p class="text-gray-600">This section is under construction. Blog management features will be added here.</p>
                </div>
            </div>

            <!-- Removed manage-employees-view content as it's now a separate page -->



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

    <script>
        // Global state variables for modals and current section
        let productIdToDelete = null;
        let productToEdit = null; // Stores the actual product object for editing
        let currentAdminSection = 'dashboard'; // 'dashboard', 'procurement', 'clients', 'blog', 'employees'

        // UI elements
        const mainContent = document.getElementById('main-content');
        const adminDashboardView = document.getElementById('admin-dashboard-view');
        const manageProcurementView = document.getElementById('manage-procurement-view');
        const manageClientsView = document.getElementById('manage-clients-view');
        const manageBlogView = document.getElementById('manage-blog-view');
        // Removed manageEmployeesView as it's now a separate page

        const productGallery = document.getElementById('product-gallery');
        const noProductsMessage = document.getElementById('noProductsMessage');
        const addProductModal = document.getElementById('addProductModal');
        const editProductModal = document.getElementById('editProductModal');
        const deleteModal = document.getElementById('deleteModal');

        // Function to show a specific admin section
        function showAdminSection(sectionId) {
            const sections = [
                adminDashboardView,
                manageProcurementView,
                manageClientsView,
                manageBlogView,
                // manageEmployeesView is now a separate page, no longer hidden/shown here
            ];
            sections.forEach(section => {
                if (section.id === sectionId) {
                    section.classList.remove('hidden');
                } else {
                    section.classList.add('hidden');
                }
            });
            currentAdminSection = sectionId.replace('manage-', '').replace('-view', ''); // Update current section state
            if (sectionId === 'manage-procurement-view') {
                fetchProducts(); // Fetch products when procurement section is shown
            }
        }

        // --- Product Management Functions (AJAX calls to api.php) ---

        // Function to fetch products from the backend
        async function fetchProducts() {
            let responseText = ''; // Declare outside try-catch to access in catch block
            try {
                const response = await fetch('api.php?action=getProducts');
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                responseText = await response.text(); // Get raw text to debug SyntaxError
                const data = JSON.parse(responseText); // Attempt to parse

                if (data.success) {
                    renderProducts(data.products);
                } else {
                    console.error('Failed to fetch products:', data.message);
                    productGallery.innerHTML = `<p class="text-red-500 text-center col-span-full">Error: ${data.message}</p>`;
                    noProductsMessage.classList.add('hidden');
                }
            } catch (error) {
                console.error('Error fetching products:', error);
                if (error instanceof SyntaxError) {
                    console.error('Raw response text that caused SyntaxError:', responseText);
                    productGallery.innerHTML = `<p class="text-red-500 text-center col-span-full">Error loading products. Server returned invalid data. Please check your server's PHP error logs.</p>`;
                } else {
                    productGallery.innerHTML = `<p class="text-red-500 text-center col-span-full">Error loading products. Please try again later.</p>`;
                }
                noProductsMessage.classList.add('hidden'); // Hide "no products" message as it's an error, not emptiness
            }
        }

        // Function to render products in the gallery
        function renderProducts(products) {
            if (products.length === 0) {
                productGallery.innerHTML = '';
                noProductsMessage.classList.remove('hidden');
                return;
            }
            noProductsMessage.classList.add('hidden');
            const productGalleryHtml = products.map(product => `
                <div class="image-container" data-product-id="${product.id}">
                    <img src="${product.image_paths[0] || 'https://placehold.co/400x400/f3f4f6/333333?text=No+Image'}" alt="${product.product_id}" class="w-full h-full object-cover"/>
                    <div class="button-overlay">
                        <button class="edit-button" data-product-id="${product.id}">Edit</button>
                        <button class="delete-button" data-product-id="${product.id}">Delete</button>
                    </div>
                </div>
            `).join('');
            productGallery.innerHTML = productGalleryHtml;

            // Attach event listeners for edit and delete buttons
            document.querySelectorAll('.edit-button').forEach(button => {
                button.addEventListener('click', (e) => {
                    e.stopPropagation(); // Prevent image-container click
                    const productId = e.target.dataset.productId;
                    const product = products.find(p => p.id == productId); // Use == for type coercion if needed
                    if (product) {
                        openEditModal(product);
                    }
                });
            });

            document.querySelectorAll('.delete-button').forEach(button => {
                button.addEventListener('click', (e) => {
                    e.stopPropagation(); // Prevent image-container click
                    productIdToDelete = e.target.dataset.productId;
                    deleteModal.classList.remove('hidden');
                    deleteModal.classList.add('flex');
                });
            });
             // Add event listener to each image container to navigate to product_detail.php
            document.querySelectorAll('.image-container').forEach(container => {
                container.addEventListener('click', (e) => {
                    // Check if the click target itself or any of its parents is an edit/delete button
                    if (e.target.closest('.edit-button') || e.target.closest('.delete-button')) {
                        return; // Do nothing if a button was clicked
                    }
                    const productId = container.dataset.productId;
                    if (productId) {
                        // This part is commented out as product_detail.php is no longer used
                        // window.location.href = `product_detail.php?id=${productId}`;
                    }
                });
            });
        }

        // Function to handle adding a product
        async function addProduct(productData) {
            let responseText = ''; // Declare outside try-catch to access in catch block
            try {
                const formData = new FormData();
                for (const key in productData) {
                    if (key === 'image_files') {
                        for (let i = 0; i < productData[key].length; i++) {
                            formData.append('image_files[]', productData[key][i]);
                        }
                    } else {
                        formData.append(key, productData[key]);
                    }
                }
                formData.append('action', 'addProduct');

                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData
                });
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                responseText = await response.text(); // Get raw text to debug SyntaxError
                const data = JSON.parse(responseText); // Attempt to parse

                if (data.success) {
                    addProductModal.classList.add('hidden');
                    addProductModal.classList.remove('flex');
                    document.getElementById('addProductForm').reset();
                    document.getElementById('imagePreviewsContainer').innerHTML = ''; // Clear previews
                    fetchProducts(); // Re-fetch and render products
                } else {
                    console.error('Failed to add product:', data.message);
                    alert('Error adding product: ' + data.message); // Show error to user
                }
            } catch (error) {
                console.error('Error adding product:', error);
                if (error instanceof SyntaxError) {
                    console.error('Raw response text that caused SyntaxError:', responseText);
                    alert('An unexpected error occurred while adding the product. Server returned invalid data. Please check your server\'s PHP error logs.');
                } else {
                    alert('An unexpected error occurred while adding the product. Please check console for details.');
                }
            }
        }

        // Function to handle updating a product
        async function updateProduct(productData) {
            let responseText = ''; // Declare outside try-catch to access in catch block
            try {
                const formData = new FormData();
                for (const key in productData) {
                    if (key === 'image_files') {
                        for (let i = 0; i < productData[key].length; i++) {
                            formData.append('image_files[]', productData[key][i]);
                        }
                    } else if (key === 'existing_image_paths') {
                        formData.append(key, JSON.stringify(productData[key])); // Stringify array for PHP
                    }
                    else {
                        formData.append(key, productData[key]);
                    }
                }
                formData.append('action', 'updateProduct');

                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData
                });
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                responseText = await response.text(); // Get raw text to debug SyntaxError
                const data = JSON.parse(responseText); // Attempt to parse

                if (data.success) {
                    editProductModal.classList.add('hidden');
                    editProductModal.classList.remove('flex');
                    fetchProducts(); // Re-fetch and render products
                } else {
                    console.error('Failed to update product:', data.message);
                    alert('Error updating product: ' + data.message); // Show error to user
                }
            } catch (error) {
                console.error('Error updating product:', error);
                if (error instanceof SyntaxError) {
                    console.error('Raw response text that caused SyntaxError:', responseText);
                    alert('An unexpected error occurred while updating the product. Server returned invalid data. Please check your server\'s PHP error logs.');
                } else {
                    alert('An unexpected error occurred while updating the product. Please check console for details.');
                }
            }
        }

        // Function to handle deleting a product
        async function deleteProduct(productId) {
            let responseText = ''; // Declare outside try-catch to access in catch block
            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=deleteProduct&id=${productId}`
                });
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                responseText = await response.text(); // Get raw text to debug SyntaxError
                const data = JSON.parse(responseText); // Attempt to parse

                if (data.success) {
                    deleteModal.classList.add('hidden');
                    deleteModal.classList.remove('flex');
                    fetchProducts(); // Re-fetch and render products
                } else {
                    console.error('Failed to delete product:', data.message);
                    alert('Error deleting product: ' + data.message); // Show error to user
                }
            } catch (error) {
                console.error('Error deleting product:', error);
                if (error instanceof SyntaxError) {
                    console.error('Raw response text that caused SyntaxError:', responseText);
                    alert('An unexpected error occurred while deleting the product. Server returned invalid data. Please check your server\'s PHP error logs.');
                } else {
                    alert('An unexpected error occurred while deleting the product. Please check console for details.');
                }
            }
        }

        // --- Modal and Form Handling ---

        // Function to open the edit product modal with data
        function openEditModal(product) {
            productToEdit = product;
            document.getElementById('editProductId').value = product.product_id;
            document.getElementById('editProductDescription').value = product.description || ''; // Populate description
            document.getElementById('editProductPrice').value = product.price;

            const currentImagesPreviewContainer = document.getElementById('currentImagesPreviewContainer');
            currentImagesPreviewContainer.innerHTML = '';
            if (product.image_paths && product.image_paths.length > 0) {
                product.image_paths.forEach(imagePath => {
                    currentImagesPreviewContainer.innerHTML += `
                        <div class="relative w-full h-24">
                            <img src="${imagePath}" alt="Product Image" class="w-full h-full object-cover rounded-lg"/>
                        </div>
                    `;
                });
            } else {
                 currentImagesPreviewContainer.innerHTML = `<div class="text-gray-500 text-sm col-span-3">No current images.</div>`;
            }
            document.getElementById('newImagesPreviewContainer').innerHTML = ''; // Clear new image previews
            document.getElementById('editProductImages').value = ''; // Clear file input field

            editProductModal.classList.remove('hidden');
            editProductModal.classList.add('flex');
        }

        // Event listener for "Add Product" button
        document.getElementById('addProductBtn').addEventListener('click', () => {
            addProductModal.classList.remove('hidden');
            addProductModal.classList.add('flex');
            // Clear form fields when opening
            document.getElementById('addProductForm').reset();
            document.getElementById('imagePreviewsContainer').innerHTML = '';
        });

        // Event listener for "Cancel Add Product" button
        document.getElementById('cancelAddProduct').addEventListener('click', () => {
            addProductModal.classList.add('hidden');
            addProductModal.classList.remove('flex');
            document.getElementById('addProductForm').reset();
            document.getElementById('imagePreviewsContainer').innerHTML = '';
        });

        // Event listener for "Cancel Edit Product" button
        document.getElementById('cancelEditProduct').addEventListener('click', () => {
            editProductModal.classList.add('hidden');
            editProductModal.classList.remove('flex');
            document.getElementById('editProductForm').reset();
            document.getElementById('currentImagesPreviewContainer').innerHTML = '';
            document.getElementById('newImagesPreviewContainer').innerHTML = '';
        });

        // Event listener for "Cancel Delete" button
        document.getElementById('cancelDelete').addEventListener('click', () => {
            deleteModal.classList.add('hidden');
            deleteModal.classList.remove('flex');
            productIdToDelete = null;
        });

        // Event listener for "Confirm Delete" button
        document.getElementById('confirmDelete').addEventListener('click', () => {
            if (productIdToDelete) {
                deleteProduct(productIdToDelete);
            }
        });

        // Event listener for image preview in Add Product Modal
        document.getElementById('productImages').addEventListener('change', function(event) {
            const previewContainer = document.getElementById('imagePreviewsContainer');
            previewContainer.innerHTML = ''; // Clear previous previews
            const files = event.target.files;
            if (files.length > 3) {
                alert('You can only upload up to 3 images.');
                this.value = ''; // Clear the input
                return;
            }
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.classList.add('w-full', 'h-24', 'object-cover', 'rounded-lg');
                        const div = document.createElement('div');
                        div.classList.add('relative', 'w-full', 'h-24');
                        div.appendChild(img);
                        previewContainer.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                } else {
                    alert('Only image files are allowed.');
                    this.value = '';
                    previewContainer.innerHTML = '';
                    return;
                }
            }
        });

        // Event listener for image preview in Edit Product Modal
        document.getElementById('editProductImages').addEventListener('change', function(event) {
            const previewContainer = document.getElementById('newImagesPreviewContainer');
            previewContainer.innerHTML = ''; // Clear previous previews
            const files = event.target.files;
            if (files.length > 3) {
                alert('You can only upload up to 3 images.');
                this.value = ''; // Clear the input
                return;
            }
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.classList.add('w-full', 'h-24', 'object-cover', 'rounded-lg');
                        const div = document.createElement('div');
                        div.classList.add('relative', 'w-full', 'h-24');
                        div.appendChild(img);
                        previewContainer.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                } else {
                    alert('Only image files are allowed.');
                    this.value = '';
                    previewContainer.innerHTML = '';
                    return;
                }
            }
        });


        // Event listener for "Add Product" form submission
        document.getElementById('addProductForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const productId = document.getElementById('productId').value.trim();
            const description = document.getElementById('productDescription').value.trim(); // Get description
            const price = parseFloat(document.getElementById('productPrice').value);
            const imageFiles = document.getElementById('productImages').files;

            if (!productId) {
                alert('Product ID cannot be empty.');
                return;
            }

            if (isNaN(price) || price <= 0) {
                alert('Please enter a valid price.');
                return;
            }

            if (imageFiles.length === 0) {
                alert('Please select at least one image for the product.');
                return;
            }
            if (imageFiles.length > 3) {
                alert('You can only upload up to 3 images.');
                return;
            }

            const productData = {
                product_id: productId,
                description: description, // Include description
                price: price,
                image_files: imageFiles // Pass file objects directly
            };
            addProduct(productData);
        });

        // Event listener for "Edit Product" form submission
        document.getElementById('editProductForm').addEventListener('submit', function(e) {
            e.preventDefault();
            if (!productToEdit) return;

            const description = document.getElementById('editProductDescription').value.trim(); // Get description
            const price = parseFloat(document.getElementById('editProductPrice').value);
            const newImageFiles = document.getElementById('editProductImages').files;

            if (isNaN(price) || price <= 0) {
                alert('Please enter a valid price.');
                return;
            }

            const productData = {
                id: productToEdit.id, // Use the database ID for update
                // product_id is read-only, not sent
                description: description, // Include description
                price: price,
            };

            if (newImageFiles.length > 0) {
                if (newImageFiles.length > 3) {
                    alert('You can only upload up to 3 images.');
                    return;
                }
                productData.image_files = newImageFiles;
            } else {
                // If no new images, send existing image paths as stringified JSON
                productData.existing_image_paths = productToEdit.image_paths;
            }

            updateProduct(productData);
        });


        // --- Navigation and Initial Load ---

        // Event listeners for admin dashboard cards
        document.querySelectorAll('.admin-card').forEach(card => {
            card.addEventListener('click', function() {
                const section = this.dataset.section;
                // For sections that are now separate pages, redirect directly
                if (section === 'employees' || section === 'clients' || section === 'projects' || section === 'blog' || section === 'quotations') {
                    window.location.href = this.href; // Use the href from the <a> tag
                } else {
                    showAdminSection(`manage-${section}-view`);
                }
            });
        });

        // Event listeners for "Back to Dashboard" buttons
        document.getElementById('backToAdminBtn').addEventListener('click', () => showAdminSection('admin-dashboard-view'));

        // Initial load: If logged in, show dashboard. Otherwise, login form is shown by PHP.
        window.onload = () => {
            // Check if PHP session indicates logged in, then show dashboard
            // This part is handled by PHP now, so we just need to make sure
            // the correct view is shown based on the PHP output.
            // If the admin_dashboard-view is not hidden, it means user is logged in.
            if (!adminDashboardView.classList.contains('hidden')) {
                showAdminSection('admin-dashboard-view');
            }
        };
    </script>
</body>
</html>
