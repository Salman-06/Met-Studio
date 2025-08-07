<?php
include 'db_connect.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'getPosts':
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $posts_per_page = 10;
        $offset = ($page - 1) * $posts_per_page;

        $total_posts_query = $conn->query("SELECT COUNT(*) as total FROM met_blog");
        $total_posts = $total_posts_query->fetch_assoc()['total'];
        $total_pages = ceil($total_posts / $posts_per_page);

        $stmt = $conn->prepare("SELECT id, title, author, created_at, image_path FROM met_blog ORDER BY created_at DESC LIMIT ? OFFSET ?");
        $stmt->bind_param("ii", $posts_per_page, $offset);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $posts = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $posts[] = $row;
            }
        }
        
        echo json_encode([
            'success' => true, 
            'posts' => $posts,
            'pagination' => [
                'page' => $page,
                'total_pages' => $total_pages,
                'total_posts' => (int)$total_posts
            ]
        ]);
        $stmt->close();
        break;

    case 'getPostById':
        $id = $_GET['id'] ?? '';
        if ($id) {
            $stmt = $conn->prepare("SELECT id, title, author, content, image_path FROM met_blog WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $post = $result->fetch_assoc();
            if ($post) {
                echo json_encode(['success' => true, 'post' => $post]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Post not found.']);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Post ID is required.']);
        }
        break;

    case 'addPost':
    case 'updatePost':
        $id = $_POST['id'] ?? null;
        $title = $_POST['title'] ?? '';
        $author = $_POST['author'] ?? '';
        $content = $_POST['content'] ?? '';
        $image_path = null;

        if (isset($_FILES['postImage']) && $_FILES['postImage']['error'] == UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $image_name = uniqid('blog_') . '_' . basename($_FILES['postImage']['name']);
            $target_file = $upload_dir . $image_name;
            if (move_uploaded_file($_FILES['postImage']['tmp_name'], $target_file)) {
                $image_path = $target_file;
            }
        }

        if ($action === 'addPost') {
            $stmt = $conn->prepare("INSERT INTO met_blog (title, author, content, image_path) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $title, $author, $content, $image_path);
        } else { // updatePost
            if ($image_path) {
                $stmt = $conn->prepare("UPDATE met_blog SET title = ?, author = ?, content = ?, image_path = ? WHERE id = ?");
                $stmt->bind_param("ssssi", $title, $author, $content, $image_path, $id);
            } else {
                $stmt = $conn->prepare("UPDATE met_blog SET title = ?, author = ?, content = ? WHERE id = ?");
                $stmt->bind_param("sssi", $title, $author, $content, $id);
            }
        }

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Post saved successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save post: ' . $stmt->error]);
        }
        $stmt->close();
        break;

    case 'deletePost':
        $id = $_POST['id'] ?? '';
        if ($id) {
            // Optional: Delete image file from server
            $stmt = $conn->prepare("SELECT image_path FROM met_blog WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                if (!empty($row['image_path']) && file_exists($row['image_path'])) {
                    unlink($row['image_path']);
                }
            }
            $stmt->close();

            $stmt = $conn->prepare("DELETE FROM met_blog WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Post deleted successfully.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete post: ' . $stmt->error]);
            }
            $stmt->close();
        } else {
            echo json_encode(['success' => false, 'message' => 'Post ID is required.']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
        break;
}

$conn->close();
?>