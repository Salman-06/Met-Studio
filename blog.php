<?php
include 'db_connect.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$posts_per_page = 6;
$offset = ($page - 1) * $posts_per_page;

// Get total number of posts
$total_posts_query = $conn->query("SELECT COUNT(*) as total FROM met_blog");
$total_posts = $total_posts_query->fetch_assoc()['total'];
$total_pages = ceil($total_posts / $posts_per_page);

// Get posts for the current page
$sql = "SELECT id, title, author, content, image_path, created_at FROM met_blog ORDER BY created_at DESC LIMIT $posts_per_page OFFSET $offset";
$result = $conn->query($sql);
$posts = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metropolitan Studio - Blog</title>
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
        .footer-bg { background-color: #d9e0d5; }
        .nav-link.active { color: #d17855; position: relative; }
        .nav-link.active::after { content: ''; position: absolute; left: 0; right: 0; bottom: -8px; height: 2px; background-color: #d17855; border-radius: 9999px; }
        .blog-card {
            background-color: #ffffff;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .blog-card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); }
        .blog-card-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .pagination a, .pagination span {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            transition: background-color 0.2s, color 0.2s;
            margin: 0 0.25rem;
        }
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
                <a href="admin_portal.php" class="nav-link px-6 text-sm font-medium transition-colors">ADMIN PORTAL</a>
                <a href="blog.php" class="nav-link active px-6 text-sm font-medium transition-colors">BLOG</a>
                <a href="employee_portal.php" class="nav-link px-6 text-sm font-medium transition-colors">EMPLOYEE LOGIN</a>
                <a href="client_portal.php" class="nav-link px-6 text-sm font-medium transition-colors">CLIENT LOGIN</a>
            </nav>
        </div>
    </header>

    <main class="py-16">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl font-bold text-center mb-4 font-serif">From the Journal</h1>
            <p class="text-center text-gray-600 mb-12 max-w-2xl mx-auto">Insights, inspiration, and stories from the world of architecture and design.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php if (!empty($posts)): ?>
                    <?php foreach ($posts as $post): ?>
                        <div class="blog-card">
                            <a href="blog_post.php?id=<?php echo $post['id']; ?>">
                                <img src="<?php echo htmlspecialchars($post['image_path'] ?: 'https://placehold.co/600x400/d9e0d5/333333?text=Metropolitan'); ?>" alt="Blog post image" class="blog-card-image">
                                <div class="p-6">
                                    <h2 class="text-xl font-bold font-serif mb-2"><?php echo htmlspecialchars($post['title']); ?></h2>
                                    <p class="text-sm text-gray-500 mb-4">By <?php echo htmlspecialchars($post['author']); ?> on <?php echo date('F j, Y', strtotime($post['created_at'])); ?></p>
                                    <p class="text-gray-700 leading-relaxed"><?php echo htmlspecialchars(substr($post['content'], 0, 150)); ?>...</p>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center col-span-full text-gray-500">No blog posts found.</p>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <div class="flex justify-center items-center mt-12 pagination">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>" class="flex items-center">&laquo; Previous</a>
                <?php else: ?>
                    <span class="disabled flex items-center">&laquo; Previous</span>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>" class="<?php echo ($i == $page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>

                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo $page + 1; ?>" class="flex items-center">Next &raquo;</a>
                <?php else: ?>
                    <span class="disabled flex items-center">Next &raquo;</span>
                <?php endif; ?>
            </div>
        </div>
    </main>

</body>
</html>
