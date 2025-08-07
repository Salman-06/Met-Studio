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
    <title>Metropolitan Studio - Manage Blog</title>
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

        .modal-bg {
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            border-radius: 1rem;
            padding: 2rem;
            max-width: 800px;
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

    <!-- Main Content Section - Manage Blog -->
    <main class="bg-gray-100 py-16 min-h-screen">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center mb-8">
                <div class="flex items-center space-x-4">
                    <a href="admin_portal.php" class="text-gray-500 hover:text-gray-900 focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <div>
                        <h1 class="manage-title text-2xl font-bold text-gray-900">Manage Blog</h1>
                        <p class="text-gray-600 text-sm">Create, edit, and delete blog posts.</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button id="addPostBtn" class="bg-[#f09359] hover:bg-[#d17855] text-white font-bold py-2 px-6 rounded-full shadow-lg transition-colors">
                        + Add New Post
                    </button>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h2 class="manage-title text-xl font-bold text-gray-800 mb-2">Published Posts</h2>
                <p class="text-gray-600 text-sm mb-6">A list of all blog posts.</p>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Title</th>
                                <th>Author</th>
                                <th>Date Published</th>
                                <th>Photo</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="post-list">
                            <tr><td colspan="6" class="text-center py-4 text-gray-500">Loading posts...</td></tr>
                        </tbody>
                        <tfoot id="post-list-footer" class="bg-gray-50">
                            <!-- Total row will be inserted here -->
                        </tfoot>
                    </table>
                </div>
                <div id="pagination-container" class="flex justify-center items-center mt-6 pagination"></div>
                <div id="noPostsMessage" class="text-center py-8 text-gray-500 hidden">
                    <p>No blog posts have been created yet.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Add/Edit Post Modal -->
    <div id="postModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50">
        <div class="modal-content bg-white p-8 rounded-xl shadow-xl w-full">
            <button id="postModalCloseBtn" class="modal-close-button">&times;</button>
            <h3 id="modalTitle" class="manage-title text-2xl font-bold text-gray-900 mb-6">Add New Post</h3>
            <form id="postForm" class="space-y-4">
                <input type="hidden" id="postId" name="id">
                <div>
                    <label for="postTitle" class="form-label">Title</label>
                    <input type="text" id="postTitle" name="title" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="postAuthor" class="form-label">Author</label>
                    <input type="text" id="postAuthor" name="author" class="w-full rounded-lg border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="postImage" class="form-label">Featured Image</label>
                    <input type="file" id="postImage" name="postImage" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100">
                    <div id="imagePreview" class="mt-4"></div>
                </div>
                <div>
                    <label for="postContent" class="form-label">Content</label>
                    <textarea id="postContent" name="content" rows="10" class="w-full rounded-lg border-gray-300 shadow-sm"></textarea>
                </div>
                <div class="flex justify-end space-x-4 pt-4">
                    <button type="button" id="cancelPost" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-full transition-colors">Cancel</button>
                    <button type="submit" id="savePostBtn" class="bg-[#d17855] hover:bg-[#f09359] text-white font-bold py-2 px-4 rounded-full transition-colors">Save Post</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deletePostModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg shadow-xl w-full max-w-sm">
            <h3 class="text-xl font-bold mb-4">Confirm Deletion</h3>
            <p class="text-gray-700 mb-6">Are you sure you want to delete this post? This action cannot be undone.</p>
            <div class="flex justify-end space-x-4">
                <button type="button" id="cancelDeletePost" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-full transition-colors">Cancel</button>
                <button type="button" id="confirmDeletePost" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-full transition-colors">Delete</button>
            </div>
        </div>
    </div>

    <!-- Image Preview Modal -->
    <div id="imagePreviewModal" class="fixed inset-0 modal-bg hidden items-center justify-center z-50">
        <div class="modal-content bg-white p-4 rounded-xl shadow-xl w-full max-w-3xl relative">
            <button id="imagePreviewModalCloseBtn" class="absolute top-2 right-2 text-2xl font-bold text-gray-600 hover:text-gray-900">&times;</button>
            <img id="modalImage" src="" alt="Blog Post Image" class="w-full h-auto object-contain rounded-lg">
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const postList = document.getElementById('post-list');
            const postListFooter = document.getElementById('post-list-footer');
            const noPostsMessage = document.getElementById('noPostsMessage');
            const addPostBtn = document.getElementById('addPostBtn');
            const paginationContainer = document.getElementById('pagination-container');

            const postModal = document.getElementById('postModal');
            const postModalCloseBtn = document.getElementById('postModalCloseBtn');
            const postForm = document.getElementById('postForm');
            const cancelPost = document.getElementById('cancelPost');
            const modalTitle = document.getElementById('modalTitle');
            const savePostBtn = document.getElementById('savePostBtn');

            const deletePostModal = document.getElementById('deletePostModal');
            const cancelDeletePost = document.getElementById('cancelDeletePost');
            const confirmDeletePost = document.getElementById('confirmDeletePost');

            const imagePreviewModal = document.getElementById('imagePreviewModal');
            const imagePreviewModalCloseBtn = document.getElementById('imagePreviewModalCloseBtn');
            const modalImage = document.getElementById('modalImage');

            let postIdToDelete = null;
            let currentPage = 1;

            async function fetchPosts(page = 1) {
                currentPage = page;
                try {
                    const response = await fetch(`api_blog.php?action=getPosts&page=${page}`);
                    const data = await response.json();
                    if (data.success && data.posts.length > 0) {
                        renderPosts(data.posts, data.pagination);
                        noPostsMessage.classList.add('hidden');
                    } else {
                        postList.innerHTML = '';
                        postListFooter.innerHTML = '';
                        paginationContainer.innerHTML = '';
                        noPostsMessage.classList.remove('hidden');
                    }
                } catch (error) {
                    console.error('Error fetching posts:', error);
                    postList.innerHTML = `<tr><td colspan="6" class="text-red-500 text-center py-4">Error loading posts.</td></tr>`;
                }
            }

            function renderPosts(posts, pagination) {
                const startSrNo = (pagination.page - 1) * 10 + 1;
                postList.innerHTML = posts.map((post, index) => `
                    <tr>
                        <td>${startSrNo + index}</td>
                        <td>${post.title}</td>
                        <td>${post.author}</td>
                        <td>${new Date(post.created_at).toLocaleDateString()}</td>
                        <td>
                            ${post.image_path ? `<button class="text-blue-500 hover:underline view-photo-btn" data-image="${post.image_path}">View Photo</button>` : 'No Image'}
                        </td>
                        <td class="flex space-x-2">
                            <button class="table-action-button edit" data-id="${post.id}">Edit</button>
                            <button class="table-action-button delete" data-id="${post.id}">Delete</button>
                        </td>
                    </tr>
                `).join('');

                postListFooter.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-right font-semibold">Total Posts: ${pagination.total_posts}</td>
                    </tr>
                `;

                renderPagination(pagination);

                document.querySelectorAll('.edit').forEach(button => button.addEventListener('click', (e) => openPostModal(e.target.dataset.id)));
                document.querySelectorAll('.delete').forEach(button => button.addEventListener('click', (e) => confirmDelete(e.target.dataset.id)));
                document.querySelectorAll('.view-photo-btn').forEach(button => button.addEventListener('click', (e) => openImagePreviewModal(e.target.dataset.image)));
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
                            fetchPosts(page);
                        }
                    });
                });
            }

            function openImagePreviewModal(imageSrc) {
                modalImage.src = imageSrc;
                imagePreviewModal.classList.remove('hidden');
                imagePreviewModal.classList.add('flex');
            }

            function closeImagePreviewModal() {
                imagePreviewModal.classList.add('hidden');
                imagePreviewModal.classList.remove('flex');
            }

            imagePreviewModalCloseBtn.addEventListener('click', closeImagePreviewModal);

            function openPostModal(id = null) {
                postForm.reset();
                document.getElementById('postId').value = '';
                document.getElementById('imagePreview').innerHTML = '';

                if (id) {
                    modalTitle.textContent = 'Edit Post';
                    savePostBtn.textContent = 'Update Post';
                    fetch(`api_blog.php?action=getPostById&id=${id}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                document.getElementById('postId').value = data.post.id;
                                document.getElementById('postTitle').value = data.post.title;
                                document.getElementById('postAuthor').value = data.post.author;
                                document.getElementById('postContent').value = data.post.content;
                                if (data.post.image_path) {
                                    document.getElementById('imagePreview').innerHTML = `<img src="${data.post.image_path}" class="w-full h-48 object-cover rounded-lg">`;
                                }
                            }
                        });
                } else {
                    modalTitle.textContent = 'Add New Post';
                    savePostBtn.textContent = 'Save Post';
                }
                postModal.classList.remove('hidden');
                postModal.classList.add('flex');
            }

            function closePostModal() {
                postModal.classList.add('hidden');
                postModal.classList.remove('flex');
            }

            function confirmDelete(id) {
                postIdToDelete = id;
                deletePostModal.classList.remove('hidden');
                deletePostModal.classList.add('flex');
            }

            addPostBtn.addEventListener('click', () => openPostModal());
            postModalCloseBtn.addEventListener('click', closePostModal);
            cancelPost.addEventListener('click', closePostModal);

            cancelDeletePost.addEventListener('click', () => {
                deletePostModal.classList.add('hidden');
                deletePostModal.classList.remove('flex');
                postIdToDelete = null;
            });

            confirmDeletePost.addEventListener('click', async () => {
                if (postIdToDelete) {
                    const formData = new FormData();
                    formData.append('action', 'deletePost');
                    formData.append('id', postIdToDelete);

                    const response = await fetch('api_blog.php', { method: 'POST', body: formData });
                    const data = await response.json();

                    if (data.success) {
                        fetchPosts();
                        deletePostModal.classList.add('hidden');
                        deletePostModal.classList.remove('flex');
                        postIdToDelete = null;
                    } else {
                        alert('Error deleting post: ' + data.message);
                    }
                }
            });

            postForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('postId').value;
                const action = id ? 'updatePost' : 'addPost';

                const formData = new FormData(postForm);
                formData.append('action', action);
                formData.append('content', document.getElementById('postContent').value);

                const response = await fetch('api_blog.php', { method: 'POST', body: formData });
                const data = await response.json();

                if (data.success) {
                    fetchPosts();
                    closePostModal();
                } else {
                    alert('Error saving post: ' + data.message);
                }
            });

            fetchPosts();
        });
    </script>
</body>
</html>
</body>
</html>
