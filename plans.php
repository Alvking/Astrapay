<?php
$page_title = 'Subscription Plans';
include 'layout.php';
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100 border-primary">
            <div class="card-body text-center">
                <h5 class="card-title">Basic</h5>
                <h2 class="my-3">$19<small class="text-muted">/mo</small></h2>
                <ul class="list-unstyled mb-4">
                    <li>10 Projects</li>
                    <li>Basic Support</li>
                    <li>5GB Storage</li>
                </ul>
                <button class="btn btn-outline-primary w-100">Edit Plan</button>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 border-primary shadow-sm">
            <div class="card-body text-center">
                <div class="badge bg-primary mb-2">Most Popular</div>
                <h5 class="card-title">Pro</h5>
                <h2 class="my-3">$49<small class="text-muted">/mo</small></h2>
                <ul class="list-unstyled mb-4">
                    <li>Unlimited Projects</li>
                    <li>Priority Support</li>
                    <li>50GB Storage</li>
                </ul>
                <button class="btn btn-primary w-100">Edit Plan</button>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <i class="bi bi-plus-circle fs-1 text-muted mb-3"></i>
                <h5>Create New Plan</h5>
                <button class="btn btn-sm btn-outline-secondary mt-2">Get Started</button>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
