<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_portal.php");
    exit();
}

$loggedInUserEmail = $_SESSION['admin_email'];

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metropolitan Studio - Manage Employees</title>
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

        .manage-title {
            font-family: 'Playfair Display', serif;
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

        .action-button.secondary {
            background-color: transparent;
            color: #f09359;
            border: 1px solid #f09359;
        }

        .action-button.secondary:hover {
            background-color: #fce7d8;
            color: #d17855;
        }

        .modal-bg {
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            border-radius: 1rem;
            padding: 2rem;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
        }

        .modal-close-button {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6b7280;
            transition: color 0.2s;
        }
        .modal-close-button:hover {
            color: #333333;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }

        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background-color: #f3f4f6;
            font-weight: 600;
            color: #4b5563;
            text-transform: uppercase;
            font-size: 0.875rem;
        }

        tr:hover {
            background-color: #f9fafb;
        }

        .table-action-button {
            padding: 0.4rem 0.8rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background-color 0.2s;
        }

        .table-action-button.edit {
            background-color: #f09359;
            color: white;
        }
        .table-action-button.edit:hover {
            background-color: #d17855;
        }

        .table-action-button.delete {
            background-color: #ef4444;
            color: white;
        }
        .table-action-button.delete:hover {
            background-color: #dc2626;
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <header class="header-bg text-white shadow-md">
        <div class="container mx-auto px-4 py-8 relative">
            <!-- Logo and shopping cart (non-functional on admin portal) -->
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
                <a href="index.html" class="nav-link px-6 text-sm font-medium transition-colors">PROCUREMENT CATALOG</a>
                <a href="admin_portal.php" class="nav-link active px-6 text-sm font-medium transition-colors">ADMIN PORTAL</a>
                <a href="blog.php" class="nav-link px-6 text-sm font-medium transition-colors">BLOG</a>
                <a href="employee_portal.php" class="nav-link px-6 text-sm font-medium transition-colors">EMPLOYEE LOGIN</a>
                <a href="client_portal.php" class="nav-link px-6 text-sm font-medium transition-colors">CLIENT LOGIN</a>
            </nav>
        </div>
    </header>

    <!-- Main Content Section - Manage Employees -->
    <main class="bg-gray-100 py-16 min-h-screen">
        <div class="container mx-auto px-4">
            <!-- Header for Manage Employees -->
            <div class="flex justify-between items-center mb-8">
                <!-- Left side: Back button and title -->
                <div class="flex items-center space-x-4">
                    <a href="admin_portal.php" class="text-gray-500 hover:text-gray-900 focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <div>
                        <h1 class="manage-title text-2xl font-bold text-gray-900">Manage Employees</h1>
                        <p class="text-gray-600 text-sm">Add, edit, or terminate employee accounts.</p>
                    </div>
                </div>
                <!-- Right side: Add Employee button -->
                <div class="flex items-center space-x-4">
                    <button id="addEmployeeBtn" class="bg-[#f09359] hover:bg-[#d17855] text-white font-bold py-2 px-6 rounded-full shadow-lg transition-colors">
                        + Add Employee
                    </button>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h2 class="manage-title text-xl font-bold text-gray-800 mb-2">Current Employees</h2>
                <p class="text-gray-600 text-sm mb-6">A list of all registered employees.</p>
                <!-- Employee Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Hire Date</th>
                                <th>Termination Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="employee-list">
                            <!-- Employee rows will be loaded here via JavaScript -->
                            <tr><td colspan="8" class="text-center py-4 text-gray-500">Loading employees...</td></tr>
                        </tbody>
                        <tfoot id="employee-list-footer" class="bg-gray-50">
                            <!-- Total row will be inserted here -->
                        </tfoot>
                    </table>
                </div>
                <div id="pagination-container" class="flex justify-center items-center mt-6 pagination"></div>
                <div id="noEmployeesMessage" class="text-center py-8 text-gray-500 hidden">
                    <p>No employees registered yet.</p>
                </div>
            </div>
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

    <!-- Add Employee Modal -->
    <div id="addEmployeeModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50">
        <div class="modal-content bg-white p-8 rounded-xl shadow-xl w-full max-w-lg">
            <button id="addEmployeeModalCloseBtn" class="modal-close-button">&times;</button>
            <h3 class="manage-title text-2xl font-bold text-gray-900 mb-2">Add New Employee</h3>
            <p class="text-gray-600 mb-6">Enter the details for the new employee.</p>
            <form id="addEmployeeForm" class="space-y-4">
                <div>
                    <label for="addEmployeeName" class="form-label">Name</label>
                    <input type="text" id="addEmployeeName" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="addEmployeePhone" class="form-label">Phone Number</label>
                    <input type="tel" id="addEmployeePhone" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="addEmployeeEmail" class="form-label">Email</label>
                    <input type="email" id="addEmployeeEmail" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="addEmployeeGmailPassword" class="form-label">Gmail Password</label>
                    <input type="password" id="addEmployeeGmailPassword" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="addEmployeeHireDate" class="form-label">Hire Date</label>
                    <input type="date" id="addEmployeeHireDate" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="addEmployeeTerminateDate" class="form-label">Terminate Date (Optional)</label>
                    <input type="date" id="addEmployeeTerminateDate" class="w-full rounded-lg border-gray-300 shadow-sm">
                </div>
                <div>
                    <label for="addEmployeeAddress1" class="form-label">Address 1</label>
                    <input type="text" id="addEmployeeAddress1" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="addEmployeeAddress2" class="form-label">Address 2 (Optional)</label>
                    <input type="text" id="addEmployeeAddress2" class="w-full rounded-lg border-gray-300 shadow-sm">
                </div>
                <div>
                    <label for="addEmployeeState" class="form-label">State</label>
                    <input type="text" id="addEmployeeState" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="addEmployeePincode" class="form-label">Pincode</label>
                    <input type="text" id="addEmployeePincode" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" id="cancelAddEmployee" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-full transition-colors">Cancel</button>
                    <button type="submit" class="bg-[#d17855] hover:bg-[#f09359] text-white font-bold py-2 px-4 rounded-full transition-colors">Add Employee</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Employee Modal -->
    <div id="editEmployeeModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50">
        <div class="modal-content bg-white p-8 rounded-xl shadow-xl w-full max-w-lg">
            <button id="editEmployeeModalCloseBtn" class="modal-close-button">&times;</button>
            <h3 class="manage-title text-2xl font-bold text-gray-900 mb-2">Edit Employee</h3>
            <p class="text-gray-600 mb-6">Modify the employee's details.</p>
            <form id="editEmployeeForm" class="space-y-4">
                <input type="hidden" id="editEmployeeId">
                <div>
                    <label for="editEmployeeName" class="form-label">Name</label>
                    <input type="text" id="editEmployeeName" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="editEmployeePhone" class="form-label">Phone Number</label>
                    <input type="tel" id="editEmployeePhone" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="editEmployeeEmail" class="form-label">Email</label>
                    <input type="email" id="editEmployeeEmail" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="editEmployeeGmailPassword" class="form-label">New Gmail Password (leave blank to keep current)</label>
                    <input type="password" id="editEmployeeGmailPassword" class="w-full rounded-lg border-gray-300 shadow-sm">
                </div>
                <div>
                    <label for="editEmployeeHireDate" class="form-label">Hire Date</label>
                    <input type="date" id="editEmployeeHireDate" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="editEmployeeTerminateDate" class="form-label">Terminate Date (Optional)</label>
                    <input type="date" id="editEmployeeTerminateDate" class="w-full rounded-lg border-gray-300 shadow-sm">
                </div>
                <div>
                    <label for="editEmployeeAddress1" class="form-label">Address 1</label>
                    <input type="text" id="editEmployeeAddress1" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="editEmployeeAddress2" class="form-label">Address 2 (Optional)</label>
                    <input type="text" id="editEmployeeAddress2" class="w-full rounded-lg border-gray-300 shadow-sm">
                </div>
                <div>
                    <label for="editEmployeeState" class="form-label">State</label>
                    <input type="text" id="editEmployeeState" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="editEmployeePincode" class="form-label">Pincode</label>
                    <input type="text" id="editEmployeePincode" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" id="cancelEditEmployee" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-full transition-colors">Cancel</button>
                    <button type="submit" class="bg-[#d17855] hover:bg-[#f09359] text-white font-bold py-2 px-4 rounded-full transition-colors">Update Employee</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Employee Confirmation Modal -->
    <div id="deleteEmployeeModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-sm">
            <h3 class="text-xl font-bold mb-4">Confirm Termination</h3>
            <p class="text-gray-700 mb-6">Are you sure you want to terminate this employee? This action cannot be undone.</p>
            <div class="flex justify-end space-x-4">
                <button type="button" id="cancelTerminateEmployee" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-full transition-colors">Cancel</button>
                <button type="button" id="confirmTerminateEmployee" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-full transition-colors">Terminate</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const employeeList = document.getElementById('employee-list');
            const employeeListFooter = document.getElementById('employee-list-footer');
            const noEmployeesMessage = document.getElementById('noEmployeesMessage');
            const addEmployeeBtn = document.getElementById('addEmployeeBtn');
            const paginationContainer = document.getElementById('pagination-container');

            const addEmployeeModal = document.getElementById('addEmployeeModal');
            const addEmployeeModalCloseBtn = document.getElementById('addEmployeeModalCloseBtn');
            const addEmployeeForm = document.getElementById('addEmployeeForm');
            const cancelAddEmployee = document.getElementById('cancelAddEmployee');

            const editEmployeeModal = document.getElementById('editEmployeeModal');
            const editEmployeeModalCloseBtn = document.getElementById('editEmployeeModalCloseBtn');
            const editEmployeeForm = document.getElementById('editEmployeeForm');
            const cancelEditEmployee = document.getElementById('cancelEditEmployee');

            const deleteEmployeeModal = document.getElementById('deleteEmployeeModal');
            const cancelTerminateEmployee = document.getElementById('cancelTerminateEmployee');
            const confirmTerminateEmployee = document.getElementById('confirmTerminateEmployee');

            let employeeIdToDelete = null;
            let currentPage = 1;

            // --- Employee Management Functions (AJAX calls to api.php) ---

            async function fetchEmployees(page = 1) {
                currentPage = page;
                let responseText = '';
                try {
                    const response = await fetch(`api.php?action=getEmployees&page=${page}`);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    responseText = await response.text();
                    const data = JSON.parse(responseText);

                    if (data.success && data.employees.length > 0) {
                        renderEmployees(data.employees, data.pagination);
                        noEmployeesMessage.classList.add('hidden');
                    } else {
                        employeeList.innerHTML = ''; // Clear existing table content
                        employeeListFooter.innerHTML = '';
                        paginationContainer.innerHTML = '';
                        noEmployeesMessage.classList.remove('hidden');
                    }
                } catch (error) {
                    console.error('Error fetching employees:', error);
                    if (error instanceof SyntaxError) {
                        console.error('Raw response text that caused SyntaxError:', responseText);
                        employeeList.innerHTML = `<tr><td colspan="8" class="text-red-500 text-center py-4">Error loading employees. Server returned invalid data.</td></tr>`;
                    } else {
                        employeeList.innerHTML = `<tr><td colspan="8" class="text-red-500 text-center py-4">Error loading employees. Please try again later.</td></tr>`;
                    }
                    noEmployeesMessage.classList.add('hidden');
                }
            }

            function renderEmployees(employees, pagination) {
                const startSrNo = (pagination.page - 1) * 10 + 1;
                employeeList.innerHTML = employees.map((employee, index) => `
                    <tr>
                        <td>${startSrNo + index}</td>
                        <td>${employee.name}</td>
                        <td>${employee.email}</td>
                        <td>${employee.phone}</td>
                        <td>${employee.address1}, ${employee.address2 ? employee.address2 + ', ' : ''}${employee.state} - ${employee.pincode}</td>
                        <td>${employee.hire_date}</td>
                        <td>${employee.terminate_date || 'N/A'}</td>
                        <td class="flex space-x-2">
                            <button class="table-action-button edit" data-id="${employee.id}">Edit</button>
                            <button class="table-action-button delete" data-id="${employee.id}">Terminate</button>
                        </td>
                    </tr>
                `).join('');

                employeeListFooter.innerHTML = `
                    <tr>
                        <td colspan="8" class="text-right font-semibold">Total Employees: ${pagination.total_employees}</td>
                    </tr>
                `;

                renderPagination(pagination);

                // Add event listeners to newly rendered buttons
                document.querySelectorAll('.table-action-button.edit').forEach(button => {
                    button.addEventListener('click', (e) => openEditEmployeeModal(e.target.dataset.id));
                });
                document.querySelectorAll('.table-action-button.delete').forEach(button => {
                    button.addEventListener('click', (e) => confirmDeleteEmployee(e.target.dataset.id));
                });
            }

            function renderPagination(pagination) {
                let paginationHTML = '';
                if (pagination.total_pages > 1) {
                    paginationHTML += `<a href="#" class="pagination-link ${pagination.page === 1 ? 'disabled' : ''}" data-page="${pagination.page - 1}">&laquo; Previous</a>`;
                    for (let i = 1; i <= pagination.total_pages; i++) {
                        paginationHTML += `<a href="#" class="pagination-link ${i === pagination.page ? 'active' : ''}" data-page="${i}">${i}</a>`;
                    }
                    paginationHTML += `<a href="#" class="pagination-link ${pagination.page === pagination.total_pages ? 'disabled' : ''}" data-page="${pagination.page + 1}">Next &raquo;</a>`;
                }
                paginationContainer.innerHTML = paginationHTML;

                document.querySelectorAll('.pagination-link').forEach(link => {
                    link.addEventListener('click', (e) => {
                        e.preventDefault();
                        const page = parseInt(e.target.dataset.page);
                        if (!isNaN(page) && !e.target.classList.contains('disabled')) {
                            fetchEmployees(page);
                        }
                    });
                });
            }

            async function addEmployee(employeeData) {
                let responseText = '';
                try {
                    const formData = new FormData();
                    for (const key in employeeData) {
                        formData.append(key, employeeData[key]);
                    }
                    formData.append('action', 'addEmployee');

                    const response = await fetch('api.php', {
                        method: 'POST',
                        body: formData
                    });
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    responseText = await response.text();
                    const data = JSON.parse(responseText);

                    if (data.success) {
                        addEmployeeModal.classList.add('hidden');
                        addEmployeeModal.classList.remove('flex');
                        addEmployeeForm.reset();
                        fetchEmployees();
                    } else {
                        console.error('Failed to add employee:', data.message);
                        alert('Error adding employee: ' + data.message);
                    }
                } catch (error) {
                    console.error('Error adding employee:', error);
                    if (error instanceof SyntaxError) {
                        console.error('Raw response text that caused SyntaxError:', responseText);
                        alert('An unexpected error occurred while adding the employee. Server returned invalid data.');
                    } else {
                        alert('An unexpected error occurred while adding the employee. Please check console for details.');
                    }
                }
            }

            async function updateEmployee(employeeData) {
                let responseText = '';
                try {
                    const formData = new FormData();
                    for (const key in employeeData) {
                        formData.append(key, employeeData[key]);
                    }
                    formData.append('action', 'updateEmployee');

                    const response = await fetch('api.php', {
                        method: 'POST',
                        body: formData
                    });
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    responseText = await response.text();
                    const data = JSON.parse(responseText);

                    if (data.success) {
                        editEmployeeModal.classList.add('hidden');
                        editEmployeeModal.classList.remove('flex');
                        fetchEmployees();
                    } else {
                        console.error('Failed to update employee:', data.message);
                        alert('Error updating employee: ' + data.message);
                    }
                } catch (error) {
                    console.error('Error updating employee:', error);
                    if (error instanceof SyntaxError) {
                        console.error('Raw response text that caused SyntaxError:', responseText);
                        alert('An unexpected error occurred while updating the employee. Server returned invalid data.');
                    } else {
                        alert('An unexpected error occurred while updating the employee. Please check console for details.');
                    }
                }
            }

            async function deleteEmployee(employeeId) {
                let responseText = '';
                try {
                    const response = await fetch('api.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `action=deleteEmployee&id=${employeeId}`
                    });
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    responseText = await response.text();
                    const data = JSON.parse(responseText);

                    if (data.success) {
                        deleteEmployeeModal.classList.add('hidden');
                        deleteEmployeeModal.classList.remove('flex');
                        fetchEmployees();
                    } else {
                        console.error('Failed to delete employee:', data.message);
                        alert('Error terminating employee: ' + data.message);
                    }
                } catch (error) {
                    console.error('Error deleting employee:', error);
                    if (error instanceof SyntaxError) {
                        console.error('Raw response text that caused SyntaxError:', responseText);
                        alert('An unexpected error occurred while terminating the employee. Server returned invalid data.');
                    } else {
                        alert('An unexpected error occurred while terminating the employee. Please check console for details.');
                    }
                }
            }

            // --- Modal Handling ---

            function openAddEmployeeModal() {
                addEmployeeForm.reset();
                addEmployeeModal.classList.remove('hidden');
                addEmployeeModal.classList.add('flex');
            }

            async function openEditEmployeeModal(id) {
                let responseText = '';
                try {
                    const response = await fetch(`api.php?action=getEmployeeById&id=${id}`);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    responseText = await response.text();
                    const data = JSON.parse(responseText);

                    if (data.success && data.employee) {
                        const employee = data.employee;
                        document.getElementById('editEmployeeId').value = employee.id;
                        document.getElementById('editEmployeeName').value = employee.name;
                        document.getElementById('editEmployeePhone').value = employee.phone;
                        document.getElementById('editEmployeeEmail').value = employee.email;
                        document.getElementById('editEmployeeGmailPassword').value = ''; // Don't pre-fill password
                        document.getElementById('editEmployeeHireDate').value = employee.hire_date;
                        document.getElementById('editEmployeeTerminateDate').value = employee.terminate_date;
                        document.getElementById('editEmployeeAddress1').value = employee.address1;
                        document.getElementById('editEmployeeAddress2').value = employee.address2;
                        document.getElementById('editEmployeeState').value = employee.state;
                        document.getElementById('editEmployeePincode').value = employee.pincode;

                        editEmployeeModal.classList.remove('hidden');
                        editEmployeeModal.classList.add('flex');
                    } else {
                        console.error('Failed to fetch employee details:', data.message);
                        alert('Error loading employee details: ' + data.message);
                    }
                } catch (error) {
                    console.error('Error fetching employee details:', error);
                    if (error instanceof SyntaxError) {
                        console.error('Raw response text that caused SyntaxError:', responseText);
                        alert('An unexpected error occurred while loading employee details. Server returned invalid data.');
                    } else {
                        alert('An unexpected error occurred while loading employee details. Please check console for details.');
                    }
                }
            }

            function confirmDeleteEmployee(id) {
                employeeIdToDelete = id;
                deleteEmployeeModal.classList.remove('hidden');
                deleteEmployeeModal.classList.add('flex');
            }

            // --- Event Listeners ---
            addEmployeeBtn.addEventListener('click', openAddEmployeeModal);
            addEmployeeModalCloseBtn.addEventListener('click', () => addEmployeeModal.classList.add('hidden', 'flex'));
            cancelAddEmployee.addEventListener('click', () => addEmployeeModal.classList.add('hidden', 'flex'));

            editEmployeeModalCloseBtn.addEventListener('click', () => editEmployeeModal.classList.add('hidden', 'flex'));
            cancelEditEmployee.addEventListener('click', () => editEmployeeModal.classList.add('hidden', 'flex'));

            cancelTerminateEmployee.addEventListener('click', () => {
                deleteEmployeeModal.classList.add('hidden', 'flex');
                employeeIdToDelete = null;
            });
            confirmTerminateEmployee.addEventListener('click', () => {
                if (employeeIdToDelete) {
                    deleteEmployee(employeeIdToDelete);
                }
            });

            addEmployeeForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const employeeData = {
                    name: document.getElementById('addEmployeeName').value.trim(),
                    phone: document.getElementById('addEmployeePhone').value.trim(),
                    email: document.getElementById('addEmployeeEmail').value.trim(),
                    gmail_password: document.getElementById('addEmployeeGmailPassword').value,
                    hire_date: document.getElementById('addEmployeeHireDate').value,
                    terminate_date: document.getElementById('addEmployeeTerminateDate').value,
                    address1: document.getElementById('addEmployeeAddress1').value.trim(),
                    address2: document.getElementById('addEmployeeAddress2').value.trim(),
                    state: document.getElementById('addEmployeeState').value.trim(),
                    pincode: document.getElementById('addEmployeePincode').value.trim()
                };

                // Basic validation
                if (!employeeData.name || !employeeData.phone || !employeeData.email || !employeeData.address1 || !employeeData.state || !employeeData.pincode || !employeeData.gmail_password || !employeeData.hire_date) {
                    alert('Please fill in all required fields (Name, Phone, Email, Gmail Password, Hire Date, Address 1, State, Pincode).');
                    return;
                }
                addEmployee(employeeData);
            });

            editEmployeeForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const employeeData = {
                    id: document.getElementById('editEmployeeId').value,
                    name: document.getElementById('editEmployeeName').value.trim(),
                    phone: document.getElementById('editEmployeePhone').value.trim(),
                    email: document.getElementById('editEmployeeEmail').value.trim(),
                    gmail_password: document.getElementById('editEmployeeGmailPassword').value,
                    hire_date: document.getElementById('editEmployeeHireDate').value,
                    terminate_date: document.getElementById('editEmployeeTerminateDate').value,
                    address1: document.getElementById('editEmployeeAddress1').value.trim(),
                    address2: document.getElementById('editEmployeeAddress2').value.trim(),
                    state: document.getElementById('editEmployeeState').value.trim(),
                    pincode: document.getElementById('editEmployeePincode').value.trim()
                };

                // Basic validation
                if (!employeeData.name || !employeeData.phone || !employeeData.email || !employeeData.address1 || !employeeData.state || !employeeData.pincode || !employeeData.hire_date) {
                    alert('Please fill in all required fields (Name, Phone, Email, Hire Date, Address 1, State, Pincode).');
                    return;
                }
                updateEmployee(employeeData);
            });

            // Initial fetch of employees when the page loads
            fetchEmployees();
        });
    </script>
</body>
</html>