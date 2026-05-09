<?php
$page_title = 'Products';
include 'layout.php';
?>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card h-100">
            <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Product">
            <div class="card-body">
                <h5 class="card-title">Digital Course</h5>
                <p class="card-text text-muted small">Full access to the web development course.</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="fw-bold">$99.00</span>
                    <span class="badge bg-success">In Stock</span>
                </div>
            </div>
            <div class="card-footer bg-white border-top-0">
                <button class="btn btn-sm btn-outline-primary w-100">Edit Product</button>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card h-100 d-flex align-items-center justify-content-center border-dashed" style="border: 2px dashed #dee2e6;">
            <div class="text-center p-4">
                <i class="bi bi-plus-circle fs-1 text-muted"></i>
                <h6 class="mt-2">Add New Product</h6>
                <button class="btn btn-sm btn-primary mt-2">Create</button>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
