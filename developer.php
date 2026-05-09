<?php
$page_title = 'Developer Settings';
include 'layout.php';
?>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">API Keys</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label small text-muted">Public Key</label>
                    <div class="input-group">
                        <input type="text" class="form-control" value="pk_test_51Mz..." readonly>
                        <button class="btn btn-outline-secondary"><i class="bi bi-clipboard"></i></button>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small text-muted">Secret Key</label>
                    <div class="input-group">
                        <input type="password" class="form-control" value="sk_test_51Mz..." readonly>
                        <button class="btn btn-outline-secondary"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-outline-secondary"><i class="bi bi-clipboard"></i></button>
                    </div>
                </div>
                <button class="btn btn-sm btn-danger">Roll Keys</button>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">Webhooks</h5>
            </div>
            <div class="card-body">
                <p class="small text-muted">Configure endpoints to receive real-time event notifications.</p>
                <div class="list-group list-group-flush">
                    <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold">https://api.example.com/webhook</div>
                            <div class="small text-muted">Events: charge.succeeded, charge.failed</div>
                        </div>
                        <span class="badge bg-success">Active</span>
                    </div>
                </div>
                <button class="btn btn-sm btn-primary mt-3">Add Endpoint</button>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
