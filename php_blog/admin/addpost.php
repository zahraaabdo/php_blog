<?php  
require_once '../config/database.php';  
include 'includes/header.php';  
include 'includes/sidebar.php';  

$message = '';  
$message_type = '';  
 
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");  
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);  

 
if (isset($_POST['add_post'])) {  
    $title = trim($_POST['title']);  
    $content = trim($_POST['content']);  
    $category_id = $_POST['category_id'];  
    $status = $_POST['status'];  
    $image = '';  

    
    if (!empty($_FILES['image']['name'])) {  
        $target_dir = "../uploads/";  
        $image = time() . '_' . basename($_FILES["image"]["name"]);  
        $target_file = $target_dir . $image;  
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);  
    }  

    if (empty($title) || empty($content)) {  
        $message = "Title and Content are required!";  
        $message_type = "danger";  
    } else {  
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, category_id, image, status) VALUES (?, ?, ?, ?, ?)");  
        $stmt->execute([$title, $content, $category_id, $image, $status]);  
        $message = "Post added successfully!";  
        $message_type = "success";  
    }  
}  

 
if (isset($_GET['edit_id'])) {  
    $edit_id = $_GET['edit_id'];  
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");  
    $stmt->execute([$edit_id]);  
    $post = $stmt->fetch(PDO::FETCH_ASSOC);  
}  

if (isset($_POST['update_post'])) {  
    $edit_id = $_GET['edit_id'];  
    $title = trim($_POST['title']);  
    $content = trim($_POST['content']);  
    $category_id = $_POST['category_id'];  
    $status = $_POST['status'];  

    $image = $post['image'];  
    if (!empty($_FILES['image']['name'])) {  
        $target_dir = "../uploads/";  
        $image = time() . '_' . basename($_FILES["image"]["name"]);  
        $target_file = $target_dir . $image;  
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);  
    }  

    if (empty($title) || empty($content)) {  
        $message = "Title and Content are required!";  
        $message_type = "danger";  
    } else {  
        $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ?, category_id = ?, image = ?, status = ? WHERE id = ?");  
        $stmt->execute([$title, $content, $category_id, $image, $status, $edit_id]);  
        echo "<script>window.location.href='posts.php';</script>";  
        exit();  
    }  
}  
?>  


<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">  
    <div class="py-4">  
 
        <?php if ($message): ?>  
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">  
                <?php echo $message; ?>  
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>  
            </div>  
        <?php endif; ?>  

        <div class="card">  
            <div class="card-header">  
                <h5 class="card-title mb-0">  
                    <?php echo isset($_GET['edit_id']) ? 'Edit Post' : 'Add New Post'; ?>  
                </h5>  
            </div>  
            <div class="card-body">  
                <form method="POST" enctype="multipart/form-data" class="row g-3">  
                    <div class="col-md-6">  
                        <label class="form-label">Title *</label>  
                        <input type="text" name="title" class="form-control"  
                               value="<?php echo $post['title'] ?? ''; ?>">  
                    </div>  

                    <div class="col-md-6">  
                        <label class="form-label">Category *</label>  
                        <select name="category_id" class="form-select" required>  
                            <option value="">-- Select Category --</option>  
                            <?php foreach ($categories as $cat): ?>  
                                <option value="<?php echo $cat['id']; ?>"  
                                    <?php if (($post['category_id'] ?? '') == $cat['id']) echo 'selected'; ?>>  
                                    <?php echo htmlspecialchars($cat['name']); ?>  
                                </option>  
                            <?php endforeach; ?>  
                        </select>  
                    </div>  

                    <div class="col-md-12">  
                        <label class="form-label">Content *</label>  
                        <textarea name="content" class="form-control" rows="6"><?php echo $post['content'] ?? ''; ?></textarea>  
                    </div>  

                    <div class="col-md-6">  
                        <label class="form-label">Image</label>  
                        <input type="file" name="image" class="form-control">  
                        <?php if (!empty($post['image'])): ?>  
                            <img src="../uploads/<?php echo $post['image']; ?>" width="150" class="mt-2 rounded">  
                        <?php endif; ?>  
                    </div>  

                    <div class="col-md-6">  
                        <label class="form-label">Status *</label>  
                        <select name="status" class="form-select" required>  
                            <option value="draft" <?php if (($post['status'] ?? '') == 'draft') echo 'selected'; ?>>Draft</option>  
                            <option value="published" <?php if (($post['status'] ?? '') == 'published') echo 'selected'; ?>>Published</option>  
                        </select>  
                    </div>  

                    <div class="col-md-12 d-flex justify-content-end">  
                        <?php if (isset($_GET['edit_id'])): ?>  
                            <button type="submit" name="update_post" class="btn btn-warning">  
                                <i class="bi bi-pencil-square"></i> Update  
                            </button>  
                        <?php else: ?>  
                            <button type="submit" name="add_post" class="btn btn-success">  
                                <i class="bi bi-plus-circle"></i> Add Post  
                            </button>  
                        <?php endif; ?>  
                    </div>  
                </form>  
            </div>  
        </div>  
    </div>  
</main>  

<?php include 'includes/footer.php'; ?>  
