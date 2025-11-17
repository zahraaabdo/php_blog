<?php 
require_once '../config/database.php'; 
include 'includes/header.php'; 
include 'includes/sidebar.php'; 
?> 
 
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4"> 
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"> 
        <h1 class="h2"><i class="bi bi-speedometer2"></i> Dashboard Overview</h1> 
    </div> 
 
    <div class="row text-white"> 
        <div class="col-md-3 mb-3"> 
            <div class="card bg-secondary"> 
                <div class="card-body d-flex justify-content-between align-items-center"> 
                    <div> 
                        <h4>5</h4> 
                        <p class="mb-0">Total Categories</p> 
                    </div> 
                    <i class="bi bi-folder fs-1"></i> 
                </div> 
            </div> 
        </div> 
 
        <div class="col-md-3 mb-3"> 
            <div class="card bg-success"> 
                <div class="card-body d-flex justify-content-between align-items-center"> 
                    <div> 
                        <h4>10</h4> 
                        <p class="mb-0">Total Posts</p> 
                    </div> 
                    <i class="bi bi-file-earmark-text fs-1"></i> 
                </div> 
            </div> 
        </div> 
 
        <div class="col-md-3 mb-3"> 
            <div class="card bg-warning"> 
                <div class="card-body d-flex justify-content-between align-items-center"> 
                    <div> 
                        <h4>20</h4> 
                        <p class="mb-0">Pending Comments</p> 
                    </div> 
                    <i class="bi bi-chat-dots fs-1"></i> 
                </div> 
            </div> 
        </div> 
 
        <div class="col-md-3 mb-3"> 
            <div class="card bg-danger"> 
                <div class="card-body d-flex justify-content-between align-items-center"> 
                    <div> 
                        <h4>200</h4> 
                        <p class="mb-0">Total Views</p> 
                    </div> 
                    <i class="bi bi-eye fs-1"></i> 
                </div> 
            </div> 
        </div> 
    </div> 
 

    <div class="card mt-4"> 
        <div class="card-header"> 
            <h5 class="mb-0">Recent Posts</h5> 
        </div> 
        <div class="card-body"> 
            <table class="table table-striped"> 
                <thead> 
                    <tr> 
                        <th>#</th> 
                        <th>Title</th> 
                        <th>Category</th> 
                        <th>Status</th> 
                        <th>Date</th> 
                    </tr> 
                </thead> 
                <tbody> 
                    <tr> 
                        <td>1</td> 
                        <td>Sample Post</td> 
                        <td>Technology</td> 
                        <td><span class="badge bg-success">Published</span></td> 
                        <td>2025-03-15</td> 
                    </tr> 
                </tbody> 
            </table> 
        </div> 
    </div> 
</main> 
 
<?php include 'includes/footer.php'; ?> 
