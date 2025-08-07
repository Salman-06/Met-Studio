<?php
session_start();
include 'db_connect.php';

// Redirect if not logged in as employee
if (!isset($_SESSION['employee_logged_in']) || $_SESSION['employee_logged_in'] !== true) {
    header("Location: employee_portal.php");
    exit();
}

$employee_id = $_SESSION['employee_id'];
$employee_name = $_SESSION['employee_name'];

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: employee_portal.php");
    exit();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - Metropolitan Studio</title>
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
        table { width: 100%; border-collapse: collapse; margin-top: 1.5rem; }
        th, td { padding: 0.75rem; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background-color: #f3f4f6; font-weight: 600; color: #4b5563; text-transform: uppercase; font-size: 0.875rem; }
        tr:hover { background-color: #f9fafb; }
        .action-button { padding: 0.4rem 0.8rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 500; }
        .action-button.primary { background-color: #f09359; color: white; }
        .action-button.primary:hover { background-color: #d17855; }
        .modal-bg { background-color: rgba(0, 0, 0, 0.5); }
        .modal-content { border-radius: 1rem; padding: 2rem; max-width: 600px; max-height: 90vh; overflow-y: auto; position: relative; }
        .modal-close-button { position: absolute; top: 1rem; right: 1rem; background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #6b7280; }
        .form-label { font-weight: 600; margin-bottom: 0.5rem; display: block; }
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
                <a href="employee_portal.php" class="nav-link active px-6">EMPLOYEE LOGIN</a>
                <a href="client_portal.php" class="nav-link px-6">CLIENT LOGIN</a>
            </nav>
        </div>
    </header>

    <main class="bg-gray-100 py-16 min-h-screen">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="manage-title text-2xl font-bold text-gray-900">Welcome, <?php echo htmlspecialchars($employee_name); ?>!</h1>
                    <p class="text-gray-600 text-sm">Manage your assigned projects.</p>
                </div>
                <a href="employee_dashboard.php?logout=true" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded-full shadow-lg">Logout</a>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h2 class="manage-title text-xl font-bold text-gray-800 mb-2">My Assigned Projects</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Project Name</th>
                                <th>Client</th>
                                <th>Status</th>
                                <th>Progress</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="project-list"></tbody>
                        <tfoot id="project-list-footer"></tfoot>
                    </table>
                </div>
                <div id="pagination-container" class="flex justify-center items-center mt-6 pagination"></div>
                <div id="noProjectsMessage" class="text-center py-8 text-gray-500 hidden"><p>No projects assigned to you.</p></div>
            </div>
        </div>
    </main>

    <!-- Edit Project Modal -->
    <div id="editProjectModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50">
        <div class="modal-content bg-white p-8 rounded-xl shadow-xl w-full">
            <button id="editProjectModalCloseBtn" class="modal-close-button">&times;</button>
            <h3 class="manage-title text-2xl font-bold text-gray-900 mb-6">Update Project</h3>
            <form id="editProjectForm" class="space-y-4">
                <input type="hidden" id="projectId" name="id">
                <div><label for="projectName" class="form-label">Project Name</label><input type="text" id="projectName" name="project_name" class="w-full rounded-lg border-gray-300" readonly></div>
                <div><label for="clientName" class="form-label">Client</label><input type="text" id="clientName" class="w-full rounded-lg border-gray-300" readonly></div>
                <div><label for="status" class="form-label">Status</label><select id="status" name="status" class="w-full rounded-lg border-gray-300"><option>Not Started</option><option>In Progress</option><option>Completed</option></select></div>
                <div><label for="progress" class="form-label">Progress (%)</label><input type="range" id="progress" name="progress" min="0" max="100" class="w-full" oninput="this.nextElementSibling.value = this.value"><output>0</output></div>
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" id="cancelEditProject" class="bg-gray-200 text-gray-800 font-bold py-2 px-4 rounded-full">Cancel</button>
                    <button type="submit" id="saveProjectBtn" class="bg-[#d17855] text-white font-bold py-2 px-4 rounded-full">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const projectList = document.getElementById('project-list');
            const projectListFooter = document.getElementById('project-list-footer');
            const noProjectsMessage = document.getElementById('noProjectsMessage');
            const paginationContainer = document.getElementById('pagination-container');
            let currentPage = 1;

            const editProjectModal = document.getElementById('editProjectModal');
            const editProjectModalCloseBtn = document.getElementById('editProjectModalCloseBtn');
            const editProjectForm = document.getElementById('editProjectForm');
            const cancelEditProject = document.getElementById('cancelEditProject');

            async function fetchProjects(page = 1) {
                currentPage = page;
                const response = await fetch(`api.php?action=getEmployeeProjects&employee_id=<?php echo $employee_id; ?>&page=${page}`);
                const data = await response.json();
                if (data.success && data.projects.length > 0) {
                    renderProjects(data.projects, data.pagination);
                    noProjectsMessage.classList.add('hidden');
                } else {
                    projectList.innerHTML = '';
                    projectListFooter.innerHTML = '';
                    paginationContainer.innerHTML = '';
                    noProjectsMessage.classList.remove('hidden');
                }
            }

            function renderProjects(projects, pagination) {
                const startSrNo = (pagination.page - 1) * 10 + 1;
                projectList.innerHTML = projects.map((p, index) => `
                    <tr>
                        <td>${startSrNo + index}</td>
                        <td>${p.project_name}</td>
                        <td>${p.client_name}</td>
                        <td>${p.status}</td>
                        <td><div class="w-full bg-gray-200 rounded-full"><div class="bg-green-500 text-xs font-medium text-blue-100 text-center p-0.5 leading-none rounded-full" style="width: ${p.progress}%">${p.progress}%</div></div></td>
                        <td class="flex space-x-2">
                            <button class="action-button primary edit-project-btn" data-id="${p.id}">Update</button>
                        </td>
                    </tr>`).join('');
                
                projectListFooter.innerHTML = `<tr><td colspan="6" class="text-right font-semibold">Total Projects: ${pagination.total_projects}</td></tr>`;
                renderPagination(pagination);

                document.querySelectorAll('.edit-project-btn').forEach(btn => btn.addEventListener('click', e => openEditProjectModal(e.target.dataset.id)));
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
                        if (!isNaN(page) && !e.target.classList.contains('disabled')) fetchProjects(page);
                    });
                });
            }

            async function openEditProjectModal(id) {
                editProjectForm.reset();
                const response = await fetch(`api.php?action=getProjectById&id=${id}`);
                const data = await response.json();
                if (data.success) {
                    document.getElementById('projectId').value = data.project.id;
                    document.getElementById('projectName').value = data.project.project_name;
                    document.getElementById('clientName').value = data.project.client_name;
                    document.getElementById('status').value = data.project.status;
                    document.getElementById('progress').value = data.project.progress;
                    document.getElementById('progress').nextElementSibling.value = data.project.progress;
                }
                editProjectModal.classList.remove('hidden');
                editProjectModal.classList.add('flex');
            }

            function closeEditProjectModal() {
                editProjectModal.classList.add('hidden');
                editProjectModal.classList.remove('flex');
            }

            editProjectModalCloseBtn.addEventListener('click', closeEditProjectModal);
            cancelEditProject.addEventListener('click', closeEditProjectModal);

            editProjectForm.addEventListener('submit', async e => {
                e.preventDefault();
                const formData = new FormData(editProjectForm);
                formData.append('action', 'updateProjectStatus');

                const response = await fetch('api.php', { method: 'POST', body: formData });
                const data = await response.json();
                if (data.success) {
                    fetchProjects(currentPage);
                    closeEditProjectModal();
                } else {
                    alert('Error: ' + data.message);
                }
            });

            fetchProjects();
        });
    </script>
</body>
</html>