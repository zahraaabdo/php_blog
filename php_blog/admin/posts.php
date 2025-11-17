<?php  
require_once '../config/database.php';  
include 'includes/header.php';  
include 'includes/sidebar.php';  

 
$message = '';  
$message_type = '';  
 
if (isset($_GET['del_id'])) {  
    $del_id = $_GET['del_id'];  
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");  
    $stmt->execute([$del_id]);  
    echo "<script>window.location.href='posts.php';</script>";  
    exit();  
}  
?>  


<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">  
    <div class="py-4">  

        <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">  
            <h1 class="h2"><i class="bi bi-file-earmark-text"></i> Manage Posts</h1>  
            <a href="addpost.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add New Post</a>  
        </div>  

        
        <div class="card">  
            <div class="card-header">  
                <h5 class="card-title mb-0">All Posts</h5>  
            </div>  
            <div class="card-body">  
                <div class="table-responsive">  
                    <table class="table table-striped table-hover align-middle">  
                        <thead>  
                            <tr>  
                                <th>ID</th>  
                                <th>Title</th>  
                                <th>Category</th>  
                                <th>Status</th>  
                                <th>Views</th>  
                                <th>Created At</th>  
                                <th>Actions</th>  
                            </tr>  
                        </thead>  
                        <tbody>  
                            <?php  
                            $stmt = $pdo->query("SELECT posts.*, categories.name AS category_name  
                                                 FROM posts  
                                                 JOIN categories ON posts.category_id = categories.id  
                                                 ORDER BY posts.created_at DESC");  
                            $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);  

                            foreach ($posts as $post): ?>  
                                <tr>  
                                    <td><?php echo $post['id']; ?></td>  
                                    <td><?php echo htmlspecialchars($post['title']); ?></td>  
                                    <td><?php echo htmlspecialchars($post['category_name']); ?></td>  
                                    <td>  
                                        <?php if ($post['status'] == 'published'): ?>  
                                            <span class="badge bg-success">Published</span>  
                                        <?php else: ?>  
                                            <span class="badge bg-secondary">Draft</span>  
                                        <?php endif; ?>  
                                    </td>  
                                    <td><?php echo $post['views']; ?></td>  
                                    <td><?php echo $post['created_at']; ?></td>  
                                    <td>  
                                        <a href="addpost.php?edit_id=<?php echo $post['id']; ?>" class="btn btn-sm btn-primary">  
                                            <i class="bi bi-pencil"></i> Edit  
                                        </a>  
                                        <a href="posts.php?del_id=<?php echo $post['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this post?')">  
                                            <i class="bi bi-trash"></i> Delete  
                                        </a>  
                                    </td>  
                                </tr>  
                            <?php endforeach; ?>  
                        </tbody>  
                    </table>  
                </div>  
            </div>  
        </div>  
    </div>  
</main>  

<?php include 'includes/footer.php'; ?>  
