<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in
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
    <title>Metropolitan Studio - Manage Clients</title>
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
        .header-bg { background-color: #242424; }
        .logo-text { font-family: 'Playfair Display', serif; color: #f09359; font-size: 2.25rem; }
        .nav-link.active { color: #d17855; position: relative; }
        .nav-link.active::after { content: ''; position: absolute; left: 0; right: 0; bottom: -8px; height: 2px; background-color: #d17855; border-radius: 9999px; }
        .manage-title { font-family: 'Playfair Display', serif; }
        .modal-bg { background-color: rgba(0, 0, 0, 0.5); }
        .modal-content { border-radius: 1rem; padding: 2rem; max-width: 600px; max-height: 90vh; overflow-y: auto; position: relative; }
        .modal-close-button { position: absolute; top: 1rem; right: 1rem; background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #6b7280; }
        .form-label { font-weight: 600; margin-bottom: 0.5rem; display: block; }
        table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
        th, td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background-color: #f3f4f6; font-weight: 600; color: #4b5563; text-transform: uppercase; font-size: 0.875rem; }
        tr:hover { background-color: #f9fafb; }
        .table-action-button { padding: 0.4rem 0.8rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 500; }
        .table-action-button.edit { background-color: #f09359; color: white; }
        .table-action-button.delete { background-color: #ef4444; color: white; }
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
                <a href="admin_portal.php" class="nav-link active px-6">ADMIN PORTAL</a>
                <a href="blog.php" class="nav-link px-6">BLOG</a>
                <a href="employee_portal.php" class="nav-link px-6">EMPLOYEE LOGIN</a>
                <a href="client_portal.php" class="nav-link px-6">CLIENT LOGIN</a>
            </nav>
        </div>
    </header>

    <main class="bg-gray-100 py-16 min-h-screen">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-8">
                <div class="flex items-center space-x-4">
                    <a href="admin_portal.php" class="text-gray-500 hover:text-gray-900"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg></a>
                    <div>
                        <h1 class="manage-title text-2xl font-bold text-gray-900">Manage Clients</h1>
                        <p class="text-gray-600 text-sm">Add, edit, or remove client accounts.</p>
                    </div>
                </div>
                <button id="addClientBtn" class="bg-[#f09359] hover:bg-[#d17855] text-white font-bold py-2 px-6 rounded-full shadow-lg transition-colors">+ Add Client</button>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h2 class="manage-title text-xl font-bold text-gray-800 mb-2">Current Clients</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Name</th>
                                <th>Company</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="client-list"></tbody>
                        <tfoot id="client-list-footer"></tfoot>
                    </table>
                </div>
                <div id="pagination-container" class="flex justify-center items-center mt-6 pagination"></div>
                <div id="noClientsMessage" class="text-center py-8 text-gray-500 hidden"><p>No clients found.</p></div>
            </div>
        </div>
    </main>

    <!-- Add/Edit Client Modal -->
    <div id="clientModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50">
        <div class="modal-content bg-white p-8 rounded-xl shadow-xl w-full">
            <button id="clientModalCloseBtn" class="modal-close-button">&times;</button>
            <h3 id="modalTitle" class="manage-title text-2xl font-bold text-gray-900 mb-6">Add New Client</h3>
            <form id="clientForm" class="space-y-4">
                <input type="hidden" id="clientId" name="id">
                <div><label for="clientName" class="form-label">Name</label><input type="text" id="clientName" name="name" class="w-full rounded-lg border-gray-300" required></div>
                <div><label for="clientCompany" class="form-label">Company</label><input type="text" id="clientCompany" name="company" class="w-full rounded-lg border-gray-300"></div>
                <div><label for="clientEmail" class="form-label">Email</label><input type="email" id="clientEmail" name="email" class="w-full rounded-lg border-gray-300" required></div>
                <div><label for="clientPhone" class="form-label">Phone</label><input type="tel" id="clientPhone" name="phone" class="w-full rounded-lg border-gray-300"></div>
                <div><label for="clientPassword" class="form-label">Password</label><input type="password" id="clientPassword" name="password" class="w-full rounded-lg border-gray-300"></div>
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" id="cancelClient" class="bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded-full">Cancel</button>
                    <button type="submit" id="saveClientBtn" class="bg-[#d17855] text-white font-bold py-2 px-4 rounded-full">Save Client</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const clientList = document.getElementById('client-list');
            const clientListFooter = document.getElementById('client-list-footer');
            const noClientsMessage = document.getElementById('noClientsMessage');
            const paginationContainer = document.getElementById('pagination-container');
            let currentPage = 1;

            async function fetchClients(page = 1) {
                currentPage = page;
                const response = await fetch(`api.php?action=getClients&page=${page}`);
                const data = await response.json();
                if (data.success && data.clients.length > 0) {
                    renderClients(data.clients, data.pagination);
                    noClientsMessage.classList.add('hidden');
                } else {
                    clientList.innerHTML = '';
                    noClientsMessage.classList.remove('hidden');
                }
            }

            function renderClients(clients, pagination) {
                const startSrNo = (pagination.page - 1) * 10 + 1;
                clientList.innerHTML = clients.map((client, index) => `
                    <tr>
                        <td>${startSrNo + index}</td>
                        <td>${client.name}</td>
                        <td>${client.company || 'N/A'}</td>
                        <td>${client.email}</td>
                        <td>${client.phone || 'N/A'}</td>
                        <td class="flex space-x-2">
                            <button class="table-action-button edit" data-id="${client.id}">Edit</button>
                            <button class="table-action-button delete" data-id="${client.id}">Delete</button>
                        </td>
                    </tr>`).join('');
                
                clientListFooter.innerHTML = `<tr><td colspan="6" class="text-right font-semibold">Total Clients: ${pagination.total_clients}</td></tr>`;
                renderPagination(pagination);

                document.querySelectorAll('.edit').forEach(btn => btn.addEventListener('click', e => openClientModal(e.target.dataset.id)));
                document.querySelectorAll('.delete').forEach(btn => btn.addEventListener('click', e => deleteClient(e.target.dataset.id)));
            }

            function renderPagination(pagination) {
                let html = '';
                if (pagination.total_pages > 1) {
                    html += `<a href="#" class="pagination-link ${pagination.page === 1 ? 'disabled' : ''}" data-page="${pagination.page - 1}">&laquo; Prev</a>`;
                    for (let i = 1; i <= pagination.total_pages; i++) {
                        html += `<a href="#" class="pagination-link ${i === pagination.page ? 'active' : ''}" data-page="${i}">${i}</a>`;
                    }
                    html += `<a href="#" class="pagination-link ${pagination.page === pagination.total_pages ? 'disabled' : ''}" data-page="${pagination.page + 1}">Next &raquo;</a>`;
                }
                paginationContainer.innerHTML = html;
                document.querySelectorAll('.pagination-link').forEach(link => {
                    link.addEventListener('click', e => {
                        e.preventDefault();
                        const page = parseInt(e.target.dataset.page);
                        if (!isNaN(page) && !e.target.classList.contains('disabled')) fetchClients(page);
                    });
                });
            }

            const clientModal = document.getElementById('clientModal');
            const clientForm = document.getElementById('clientForm');

            function openClientModal(id = null) {
                clientForm.reset();
                document.getElementById('clientId').value = '';
                document.getElementById('clientPassword').required = true;
                if (id) {
                    document.getElementById('modalTitle').innerText = 'Edit Client';
                    document.getElementById('clientPassword').required = false;
                    fetch(`api.php?action=getClientById&id=${id}`).then(res => res.json()).then(data => {
                        if(data.success) {
                            document.getElementById('clientId').value = data.client.id;
                            document.getElementById('clientName').value = data.client.name;
                            document.getElementById('clientCompany').value = data.client.company;
                            document.getElementById('clientEmail').value = data.client.email;
                            document.getElementById('clientPhone').value = data.client.phone;
                        }
                    });
                } else {
                    document.getElementById('modalTitle').innerText = 'Add New Client';
                }
                clientModal.classList.remove('hidden');
                clientModal.classList.add('flex');
            }

            function closeClientModal() {
                clientModal.classList.add('hidden');
                clientModal.classList.remove('flex');
            }

            document.getElementById('addClientBtn').addEventListener('click', () => openClientModal());
            document.getElementById('clientModalCloseBtn').addEventListener('click', closeClientModal);
            document.getElementById('cancelClient').addEventListener('click', closeClientModal);

            clientForm.addEventListener('submit', async e => {
                e.preventDefault();
                const id = document.getElementById('clientId').value;
                const action = id ? 'updateClient' : 'addClient';
                const formData = new FormData(clientForm);
                formData.append('action', action);

                const response = await fetch('api.php', { method: 'POST', body: formData });
                const data = await response.json();
                if (data.success) {
                    fetchClients(currentPage);
                    closeClientModal();
                } else {
                    alert('Error: ' + data.message);
                }
            });

            async function deleteClient(id) {
                if (confirm('Are you sure you want to delete this client?')) {
                    const formData = new FormData();
                    formData.append('action', 'deleteClient');
                    formData.append('id', id);
                    const response = await fetch('api.php', { method: 'POST', body: formData });
                    const data = await response.json();
                    if (data.success) {
                        fetchClients(currentPage);
                    } else {
                        alert('Error: ' + data.message);
                    }
                }
            }

            fetchClients();
        });
    </script>
</body>
</html>