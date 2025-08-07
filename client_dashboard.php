<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in as client
if (!isset($_SESSION['client_logged_in']) || $_SESSION['client_logged_in'] !== true) {
    header("Location: client_portal.php");
    exit();
}

$client_id = $_SESSION['client_id'];
$client_name = $_SESSION['client_name'];

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: client_portal.php");
    exit();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - Metropolitan Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f8f8; color: #333333; }
        .header-bg { background-color: #242424; }
        .logo-text { font-family: 'Playfair Display', serif; color: #f09359; font-size: 2.25rem; }
        .nav-link.active { color: #d17855; position: relative; }
        .nav-link.active::after { content: ''; position: absolute; left: 0; right: 0; bottom: -8px; height: 2px; background-color: #d17855; border-radius: 9999px; }
        .manage-title { font-family: 'Playfair Display', serif; }
        .project-card { background-color: #ffffff; border-radius: 0.75rem; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); padding: 1.5rem; }
        .quotation-card { background-color: #ffffff; border-radius: 0.75rem; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); padding: 1.5rem; }
        .pagination a, .pagination span { padding: 0.5rem 1rem; border-radius: 0.5rem; margin: 0 0.25rem; }
        .pagination a:hover { background-color: #f09359; color: white; }
        .pagination .active { background-color: #d17855; color: white; }
        .pagination .disabled { color: #9ca3af; cursor: not-allowed; }
    </style>
</head>
<body>
    <header class="header-bg text-white shadow-md">
        <div class="container mx-auto px-4 py-8 relative">
            <div class="flex justify-between items-center mb-6">
                <div class="flex-grow"></div>
                <div class="flex-shrink-0"><h1 class="logo-text text-center">Metropolitan Studio<sup class="text-sm align-super">&reg;</sup></h1></div>
                <div class="flex-grow flex justify-end items-center space-x-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
            </div>
            <nav class="flex justify-center items-center text-sm font-medium pt-4 border-t border-gray-700">
                <a href="index.html" class="nav-link px-6">PROCUREMENT CATALOG</a>
                <a href="admin_portal.php" class="nav-link px-6">ADMIN PORTAL</a>
                <a href="blog.php" class="nav-link px-6">BLOG</a>
                <a href="employee_portal.php" class="nav-link px-6">EMPLOYEE LOGIN</a>
                <a href="client_portal.php" class="nav-link active px-6">CLIENT LOGIN</a>
            </nav>
        </div>
    </header>

    <main class="bg-gray-100 py-16 min-h-screen">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="manage-title text-2xl font-bold text-gray-900">Welcome, <?php echo htmlspecialchars($client_name); ?>!</h1>
                    <p class="text-gray-600 text-sm">View your project statuses and quotation details.</p>
                </div>
                <a href="client_dashboard.php?logout=true" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded-full shadow-lg">Logout</a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Projects Section -->
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h2 class="manage-title text-xl font-bold text-gray-800 mb-4">Your Projects</h2>
                    <div id="project-list" class="space-y-4"></div>
                    <div id="noProjectsMessage" class="text-center py-8 text-gray-500 hidden"><p>No projects found for your account.</p></div>
                    <div id="project-pagination" class="flex justify-center items-center mt-6 pagination"></div>
                </div>

                <!-- Quotations Section -->
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h2 class="manage-title text-xl font-bold text-gray-800 mb-4">Your Quotations</h2>
                    <div id="quotation-list" class="space-y-4"></div>
                    <div id="noQuotationsMessage" class="text-center py-8 text-gray-500 hidden"><p>No quotation requests found for your account.</p></div>
                    <div id="quotation-pagination" class="flex justify-center items-center mt-6 pagination"></div>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const projectId = <?php echo json_encode($client_id); ?>;
            const projectList = document.getElementById('project-list');
            const noProjectsMessage = document.getElementById('noProjectsMessage');
            const projectPagination = document.getElementById('project-pagination');
            let currentProjectPage = 1;

            const quotationList = document.getElementById('quotation-list');
            const noQuotationsMessage = document.getElementById('noQuotationsMessage');
            const quotationPagination = document.getElementById('quotation-pagination');
            let currentQuotationPage = 1;
            const clientEmail = <?php echo json_encode($_SESSION['client_email'] ?? ''); ?>;

            async function fetchProjects(page = 1) {
                currentProjectPage = page;
                const response = await fetch(`api.php?action=getClientProjects&client_id=${projectId}&page=${page}`);
                const data = await response.json();
                if (data.success && data.projects.length > 0) {
                    renderProjects(data.projects, data.pagination);
                    noProjectsMessage.classList.add('hidden');
                } else {
                    projectList.innerHTML = '';
                    projectPagination.innerHTML = '';
                    noProjectsMessage.classList.remove('hidden');
                }
            }

            function renderProjects(projects, pagination) {
                projectList.innerHTML = projects.map(p => `
                    <div class="project-card p-4 border border-gray-200 rounded-lg">
                        <h3 class="font-bold text-lg mb-2">${p.project_name}</h3>
                        <p class="text-gray-600 text-sm mb-2">Assigned Employee: ${p.employee_name || 'N/A'}</p>
                        <p class="text-gray-700 mb-2">Status: <span class="font-semibold">${p.status}</span></p>
                        <div class="w-full bg-gray-200 rounded-full h-2.5 mb-2">
                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: ${p.progress}%"></div>
                        </div>
                        <p class="text-sm text-gray-600">Progress: ${p.progress}%</p>
                        <p class="text-sm text-gray-500 mt-2">Start Date: ${p.start_date || 'N/A'} | End Date: ${p.end_date || 'N/A'}</p>
                    </div>
                `).join('');
                renderPagination(projectPagination, pagination, fetchProjects);
            }

            async function fetchQuotations(page = 1) {
                currentQuotationPage = page;
                const response = await fetch(`api.php?action=getClientQuotations&client_email=${clientEmail}&page=${page}`);
                const data = await response.json();
                if (data.success && data.quotations.length > 0) {
                    renderQuotations(data.quotations, data.pagination);
                    noQuotationsMessage.classList.add('hidden');
                } else {
                    quotationList.innerHTML = '';
                    quotationPagination.innerHTML = '';
                    noQuotationsMessage.classList.remove('hidden');
                }
            }

            function renderQuotations(quotations, pagination) {
                quotationList.innerHTML = quotations.map(q => `
                    <div class="quotation-card p-4 border border-gray-200 rounded-lg">
                        <h3 class="font-bold text-lg mb-2">Quotation for: ${q.product_name}</h3>
                        <p class="text-gray-700 mb-2">Product ID: ${q.product_id}</p>
                        <p class="text-gray-700 mb-2">Price: $${parseFloat(q.product_price).toFixed(2)}</p>
                        <p class="text-sm text-gray-600">Status: <span class="font-semibold text-blue-500">${q.status}</span></p>
                        <p class="text-sm text-gray-500 mt-2">Requested on: ${new Date(q.created_at).toLocaleDateString()}</p>
                    </div>
                `).join('');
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

            fetchProjects();
            fetchQuotations();
        });
    </script>
</body>
</html>