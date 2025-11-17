<?php  

require_once '../config/database.php'; 
include 'includes/header.php';  
include 'includes/sidebar.php';  

$message = ''; 
$message_type = ''; 


if (isset($_POST['add_category'])) { 
    $name = trim($_POST['name']); 
    $description = trim($_POST['description']); 

    if (empty($name)) { 
        $message = "Category name is required!"; 
        $message_type = "danger"; 
    } else { 
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)"); 
        $stmt->execute([$name, $description]); 
        $message = "Category added successfully!"; 
        $message_type = "success"; 
    } 
} 

if (isset($_GET['del_id'])) { 
    $del_id = $_GET['del_id']; 
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?"); 
    $stmt->execute([$del_id]); 
    echo "<script>window.location.href='categories.php';</script>"; 
    exit(); 
} 


if (isset($_GET['edit_id'])) { 
    $edit_id = $_GET['edit_id']; 
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?"); 
    $stmt->execute([$edit_id]); 
    $category = $stmt->fetch(PDO::FETCH_ASSOC); 
} 

if (isset($_POST['update_category'])) { 
    $name = trim($_POST['name']); 
    $description = trim($_POST['description']); 
    $edit_id = $_GET['edit_id']; 

    if (empty($name)) { 
        $message = "Category name is required!"; 
        $message_type = "danger"; 
    } else { 
        $stmt = $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?"); 
        $stmt->execute([$name, $description, $edit_id]); 
        echo "<script>window.location.href='categories.php';</script>"; 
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

      
        <div class="card mb-4"> 
            <div class="card-header"> 
                <h5 class="card-title mb-0"> 
                    <?php echo isset($_GET['edit_id']) ? 'Edit Category' : 'Add New Category'; ?> 
                </h5> 
            </div> 
            <div class="card-body"> 
                <form method="POST" class="row g-3"> 
                    <div class="col-md-4"> 
                        <label class="form-label">Category Name *</label> 
                        <input type="text" class="form-control" name="name" 
                               value="<?php echo $category['name'] ?? ''; ?>"> 
                    </div> 

                    <div class="col-md-6"> 
                        <label class="form-label">Description</label> 
                        <input type="text" class="form-control" name="description" 
                               value="<?php echo $category['description'] ?? ''; ?>"> 
                    </div> 

                    <div class="col-md-2 d-flex align-items-end"> 
                        <?php if (isset($_GET['edit_id'])): ?> 
                            <button type="submit" name="update_category" class="btn btn-warning w-100"> 
                                <i class="bi bi-pencil-square"></i> Update 
                            </button> 
                        <?php else: ?> 
                            <button type="submit" name="add_category" class="btn btn-primary w-100"> 
                                <i class="bi bi-plus-circle"></i> Add 
                            </button> 
                        <?php endif; ?> 
                    </div> 
                </form> 
            </div> 
        </div> 

       
        <div class="card"> 
            <div class="card-header"> 
                <h5 class="card-title mb-0">All Categories</h5> 
            </div> 
            <div class="card-body"> 
                <div class="table-responsive"> 
                    <table class="table table-striped table-hover"> 
                        <thead> 
                            <tr> 
                                <th>ID</th> 
                                <th>Name</th> 
                                <th>Description</th> 
                                <th>Created At</th> 
                                <th>Actions</th> 
                            </tr> 
                        </thead> 
                        <tbody> 
                        <?php 
                        $stmt = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC"); 
                        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC); 
                        foreach ($categories as $cat): ?> 
                            <tr> 
                                <td><?php echo $cat['id']; ?></td> 
                                <td><?php echo htmlspecialchars($cat['name']); ?></td> 
                                <td><?php echo htmlspecialchars($cat['description']); ?></td> 
                                <td><?php echo $cat['created_at']; ?></td> 
                                <td> 
                                    <a href="categories.php?edit_id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-primary"> 
                                        <i class="bi bi-pencil"></i> Edit 
                                    </a> 
                                    <a href="categories.php?del_id=<?php echo $cat['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Delete this category?')"> 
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

