<?php
session_start();
// If the user is not logged in as an admin, redirect to the admin portal login page
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_portal.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Quotations - Metropolitan Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; }
        .header-bg { background-color: #242424; }
        .logo-text { font-family: 'Playfair Display', serif; color: #f09359; font-size: 2.25rem; }
        .footer-bg { background-color: #d9e0d5; }
        .nav-link { color: white; }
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
        .manage-title { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header class="header-bg text-white shadow-md">
        <div class="container mx-auto px-4 py-8 relative">
            <div class="flex justify-between items-center mb-6">
                <div class="flex-grow"></div>
                <div class="flex-shrink-0">
                    <h1 class="logo-text text-center">Metropolitan Studio<sup class="text-sm align-super">&reg;</sup></h1>
                </div>
                <div class="flex-grow flex justify-end items-center space-x-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white cursor-pointer" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <div class="relative cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1 py-0 text-xs font-bold leading-none text-white transform translate-x-1/2 -translate-y-1/2 bg-red-500 rounded-full">0</span>
                    </div>
                </div>
            </div>
            <nav class="flex justify-center items-center text-sm font-medium pt-4 border-t border-gray-700">
                <a href="index.html" class="nav-link px-6 text-sm font-medium transition-colors">PROCUREMENT CATALOG</a>
                <a href="admin_portal.php" class="nav-link active px-6 text-sm font-medium transition-colors">ADMIN PORTAL</a>
                <a href="blog.php" class="nav-link px-6 text-sm font-medium transition-colors">BLOG</a>
                <a href="employee_portal.php" class="nav-link px-6 text-sm font-medium transition-colors">EMPLOYEE LOGIN</a>
                <a href="client_portal.php" class="nav-link px-6 text-sm font-medium transition-colors">CLIENT LOGIN</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="py-16 min-h-screen">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-8">
                <a href="admin_portal.php" class="flex items-center text-gray-600 hover:text-gray-900 focus:outline-none">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    <span class="ml-2">Back to Dashboard</span>
                </a>
                <a href="admin_portal.php?logout=true" class="flex items-center space-x-2 text-gray-600 hover:text-[#d17855] transition-colors">
                    <span>Logout</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-lg">
                <h1 class="manage-title text-3xl font-bold text-gray-900 mb-4">Manage Quotations</h1>
                <p class="text-gray-600 mb-4">View and manage all client quotation requests.</p>
                <div id="quotation-list" class="overflow-x-auto">
                    <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
                        <thead class="bg-gray-200 text-gray-700">
                            <tr>
                                <th class="py-3 px-4 text-left">Product Name</th>
                                <th class="py-3 px-4 text-left">Client</th>
                                <th class="py-3 px-4 text-left">Product ID</th>
                                <th class="py-3 px-4 text-left">Price</th>
                                <th class="py-3 px-4 text-left">Requested On</th>
                                <th class="py-3 px-4 text-left">Status</th>
                                <th class="py-3 px-4 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="quotation-table-body">
                            <!-- Quotation rows will be inserted here by JavaScript -->
                        </tbody>
                    </table>
                </div>
                <div id="noQuotationsMessage" class="text-center py-8 text-gray-500 hidden"><p>No quotation requests found.</p></div>
                <div id="quotation-pagination" class="flex justify-center items-center mt-6 pagination"></div>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <footer class="footer-bg py-16 text-gray-800">
        <div class="container mx-auto px-4">
            <div class="mt-12 pt-8 border-t border-gray-300 text-center text-sm text-gray-500">
                <p>&copy; 2025 Metropolitan Studio. All rights reserved.</p>
                <p class="mt-1">Architecture & Design Firm</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quotationTableBody = document.getElementById('quotation-table-body');
            const noQuotationsMessage = document.getElementById('noQuotationsMessage');
            const quotationPagination = document.getElementById('quotation-pagination');
            let currentQuotationPage = 1;

            async function fetchQuotations(page = 1) {
                currentQuotationPage = page;
                const response = await fetch(`api.php?action=getQuotations&page=${page}`);
                const data = await response.json();
                if (data.success && data.quotations.length > 0) {
                    renderQuotations(data.quotations, data.pagination);
                    noQuotationsMessage.classList.add('hidden');
                } else {
                    quotationTableBody.innerHTML = '';
                    quotationPagination.innerHTML = '';
                    noQuotationsMessage.classList.remove('hidden');
                }
            }

            async function updateQuotationStatus(quotationId, newStatus) {
                const formData = new FormData();
                formData.append('action', 'updateQuotationStatus');
                formData.append('id', quotationId);
                formData.append('status', newStatus);

                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    alert('Quotation status updated successfully!');
                    fetchQuotations(currentQuotationPage); // Refresh the list
                } else {
                    alert('Failed to update quotation status: ' + data.message);
                }
            }

            function renderQuotations(quotations, pagination) {
                quotationTableBody.innerHTML = quotations.map(q => `
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="py-3 px-4">${q.product_name}</td>
                        <td class="py-3 px-4">${q.name} (${q.email})</td>
                        <td class="py-3 px-4">${q.product_id}</td>
                        <td class="py-3 px-4">${parseFloat(q.product_price).toFixed(2)}</td>
                        <td class="py-3 px-4">${new Date(q.created_at).toLocaleDateString()}</td>
                        <td class="py-3 px-4">
                            <select class="status-select block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" data-quotation-id="${q.id}">
                                <option value="Pending" ${q.status === 'Pending' ? 'selected' : ''}>Pending</option>
                                <option value="Approved" ${q.status === 'Approved' ? 'selected' : ''}>Approved</option>
                                <option value="Rejected" ${q.status === 'Rejected' ? 'selected' : ''}>Rejected</option>
                            </select>
                        </td>
                        <td class="py-3 px-4">
                            <button onclick="alert('View details for quotation ID: ${q.id}')" class="text-blue-600 hover:text-blue-900 text-sm">View</button>
                        </td>
                    </tr>
                `).join('');

                // Attach event listeners to the dynamically created select elements
                quotationTableBody.querySelectorAll('.status-select').forEach(selectElement => {
                    selectElement.addEventListener('change', function() {
                        const quotationId = this.dataset.quotationId;
                        const newStatus = this.value;
                        updateQuotationStatus(quotationId, newStatus);
                    });
                });

                renderPagination(quotationPagination, pagination, fetchQuotations);
            }

            function renderPagination(container, pagination, fetchFunction) {
                let html = '';
                if (pagination.total_pages > 1) {
                    html += `<a href="#" class="pagination-link ${pagination.page === 1 ? 'disabled' : ''}" data-page="${pagination.page - 1}">&laquo; Prev</a>`;
                    for (let i = 1; i <= pagination.total_pages; i++) {
                        html += `<a href="#" class="pagination-link ${i === pagination.page ? 'active' : ''}" data-page="${i}">${i}</a>`;
                    }
                    html += `<a href="#" class="pagination-link ${pagination.page === pagination.total_pages ? 'disabled' : ''}" data-page="${pagination.page + 1}">Next &raquo;</a>`;
                }
                container.innerHTML = html;
                container.querySelectorAll('.pagination-link').forEach(link => {
                    link.addEventListener('click', e => {
                        e.preventDefault();
                        const page = parseInt(e.target.dataset.page);
                        if (!isNaN(page) && !e.target.classList.contains('disabled')) fetchFunction(page);
                    });
                });
            }

            fetchQuotations();
        });
    </script>