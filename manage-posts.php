<?php
// Start session
session_start();

// Include database connection
require_once '../includes/db.php';

// Check if admin is logged in
if (!isAdminLoggedIn()) {
    redirect('login.php');
}

// Handle form submissions
$errors = [];
$success = '';

// Add new post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_post') {
    $title = sanitizeInput($_POST['title']);
    $content = sanitizeInput($_POST['content']);
    $excerpt = sanitizeInput($_POST['excerpt']);
    $author = sanitizeInput($_POST['author']);
    $status = sanitizeInput($_POST['status']);
    
    // Generate slug
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    
    // Handle featured image upload
    $featured_image = '';
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../assets/images/blog/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_name = 'blog-' . time() . '.' . pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
        
        if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $upload_dir . $file_name)) {
            $featured_image = 'blog/' . $file_name;
        }
    }
    
    // Validation
    if (empty($title) || empty($content)) {
        $errors[] = "Title and content are required.";
    }
    
    if (empty($errors)) {
        $published_at = ($status === 'published') ? date('Y-m-d H:i:s') : null;
        $stmt = $conn->prepare("INSERT INTO blog_posts (title, slug, content, excerpt, featured_image, author, status, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $title, $slug, $content, $excerpt, $featured_image, $author, $status, $published_at);
        
        if ($stmt->execute()) {
            $success = "Post created successfully!";
        } else {
            $errors[] = "Failed to create post.";
        }
        $stmt->close();
    }
}

// Update post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_post') {
    $post_id = (int)$_POST['post_id'];
    $title = sanitizeInput($_POST['title']);
    $content = sanitizeInput($_POST['content']);
    $excerpt = sanitizeInput($_POST['excerpt']);
    $author = sanitizeInput($_POST['author']);
    $status = sanitizeInput($_POST['status']);
    
    // Generate slug
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    
    // Handle featured image upload
    $featured_image = '';
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../assets/images/blog/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_name = 'blog-' . time() . '.' . pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
        
        if (move_uploaded_file($_FILES['featured_image']['tmp_name'], $upload_dir . $file_name)) {
            $featured_image = 'blog/' . $file_name;
        }
    }
    
    // Validation
    if (empty($title) || empty($content)) {
        $errors[] = "Title and content are required.";
    }
    
    if (empty($errors)) {
        $published_at = ($status === 'published') ? date('Y-m-d H:i:s') : null;
        
        if ($featured_image) {
            $stmt = $conn->prepare("UPDATE blog_posts SET title = ?, slug = ?, content = ?, excerpt = ?, featured_image = ?, author = ?, status = ?, published_at = ? WHERE id = ?");
            $stmt->bind_param("ssssssssi", $title, $slug, $content, $excerpt, $featured_image, $author, $status, $published_at, $post_id);
        } else {
            $stmt = $conn->prepare("UPDATE blog_posts SET title = ?, slug = ?, content = ?, excerpt = ?, author = ?, status = ?, published_at = ? WHERE id = ?");
            $stmt->bind_param("sssssssi", $title, $slug, $content, $excerpt, $author, $status, $published_at, $post_id);
        }
        
        if ($stmt->execute()) {
            $success = "Post updated successfully!";
        } else {
            $errors[] = "Failed to update post.";
        }
        $stmt->close();
    }
}

// Delete post
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $post_id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM blog_posts WHERE id = ?");
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $stmt->close();
    $success = "Post deleted successfully!";
}

// Get all posts
$posts = [];
$result = $conn->query("SELECT * FROM blog_posts ORDER BY created_at DESC");
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $posts[] = $row;
    }
}

// Get post for editing
$edit_post = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $post_id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $edit_post = $result->fetch_assoc();
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Posts - Admin Dashboard</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Admin Header -->
    <div class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1><i class="fas fa-newspaper me-2"></i>Manage Posts</h1>
                    <p class="mb-0">Create and manage blog posts and updates</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="../index.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-eye me-2"></i>View Website
                    </a>
                    <a href="dashboard.php" class="btn btn-outline-light me-2">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a href="logout.php" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Success/Error Messages -->
        <?php if (!empty($success)): ?>
            <div class="alert alert-success alert-dismissible fade show mt-4" role="alert">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
                <?php foreach ($errors as $error): ?>
                    <?php echo $error; ?><br>
                <?php endforeach; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Add/Edit Post Form -->
            <div class="col-lg-6 mb-4">
                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-<?php echo $edit_post ? 'edit' : 'plus'; ?> me-2"></i>
                            <?php echo $edit_post ? 'Edit' : 'Create'; ?> Post
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="<?php echo $edit_post ? 'update_post' : 'add_post'; ?>">
                            <?php if ($edit_post): ?>
                                <input type="hidden" name="post_id" value="<?php echo $edit_post['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Post Title</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo $edit_post ? htmlspecialchars($edit_post['title']) : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="excerpt" class="form-label">Excerpt (Short Description)</label>
                                <textarea class="form-control" id="excerpt" name="excerpt" rows="3"><?php echo $edit_post ? htmlspecialchars($edit_post['excerpt']) : ''; ?></textarea>
                                <div class="form-text">Brief description shown in post listings</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="content" class="form-label">Content</label>
                                <textarea class="form-control" id="content" name="content" rows="10" required><?php echo $edit_post ? htmlspecialchars($edit_post['content']) : ''; ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="author" class="form-label">Author</label>
                                    <input type="text" class="form-control" id="author" name="author" 
                                           value="<?php echo $edit_post ? htmlspecialchars($edit_post['author']) : 'Ahmed Mahamud Ahmed'; ?>">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="draft" <?php echo ($edit_post && $edit_post['status'] === 'draft') ? 'selected' : ''; ?>>Draft</option>
                                        <option value="published" <?php echo ($edit_post && $edit_post['status'] === 'published') ? 'selected' : ''; ?>>Published</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="featured_image" class="form-label">Featured Image</label>
                                <input type="file" class="form-control" id="featured_image" name="featured_image" accept="image/*">
                                <?php if ($edit_post && $edit_post['featured_image']): ?>
                                    <div class="mt-2">
                                        <small class="text-muted">Current image:</small><br>
                                        <img src="../assets/images/<?php echo htmlspecialchars($edit_post['featured_image']); ?>" 
                                             alt="Featured" style="max-width: 200px; border-radius: 10px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-<?php echo $edit_post ? 'save' : 'plus-circle'; ?> me-2"></i>
                                    <?php echo $edit_post ? 'Update' : 'Create'; ?> Post
                                </button>
                                <?php if ($edit_post): ?>
                                    <a href="manage-posts.php" class="btn btn-secondary">
                                        <i class="fas fa-times me-2"></i>Cancel
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Posts List -->
            <div class="col-lg-6 mb-4">
                <div class="card admin-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Posts</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($posts)): ?>
                            <?php foreach ($posts as $post): ?>
                                <div class="mb-3 p-3 border rounded">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <?php echo htmlspecialchars($post['title']); ?>
                                                <?php if ($post['status'] === 'published'): ?>
                                                    <span class="badge bg-success ms-2">Published</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning ms-2">Draft</span>
                                                <?php endif; ?>
                                            </h6>
                                            <p class="mb-2 small text-muted">
                                                <?php echo $post['excerpt'] ? substr(htmlspecialchars($post['excerpt']), 0, 100) . '...' : substr(htmlspecialchars($post['content']), 0, 100) . '...'; ?>
                                            </p>
                                            <small class="text-muted">
                                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($post['author']); ?>
                                                <span class="ms-2"><i class="fas fa-calendar me-1"></i><?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                                                <?php if ($post['published_at']): ?>
                                                    <span class="ms-2"><i class="fas fa-clock me-1"></i>Published: <?php echo date('M d, Y', strtotime($post['published_at'])); ?></span>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                        <div class="ms-3">
                                            <a href="?edit=<?php echo $post['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="?delete=<?php echo $post['id']; ?>" class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Are you sure you want to delete this post?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-4">
                                <i class="fas fa-newspaper" style="font-size: 3rem; color: #dee2e6; margin-bottom: 1rem;"></i>
                                <p class="text-muted">No posts found. Create your first post to get started!</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>
