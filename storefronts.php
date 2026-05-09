<?php
$page_title = 'Storefronts';
include 'layout.php';
?>

<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <div class="bg-primary text-white rounded p-3 me-3">
                <i class="bi bi-shop fs-2"></i>
            </div>
            <div>
                <h4 class="mb-1">Main Storefront</h4>
                <p class="text-muted mb-0">https://yourstore.manus.com</p>
            </div>
            <div class="ms-auto">
                <button class="btn btn-outline-primary">View Store</button>
                <button class="btn btn-primary ms-2">Customize</button>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Storefront Analytics</h5>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col-md-4 border-end">
                <h3 class="fw-bold">1,240</h3>
                <p class="text-muted mb-0">Visits</p>
            </div>
            <div class="col-md-4 border-end">
                <h3 class="fw-bold">85</h3>
                <p class="text-muted mb-0">Conversions</p>
            </div>
            <div class="col-md-4">
                <h3 class="fw-bold">6.8%</h3>
                <p class="text-muted mb-0">Conversion Rate</p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
