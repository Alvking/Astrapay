<?php
$page_title = 'Subscribers';
include 'layout.php';
?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Active Subscribers</h5>
        <div class="btn-group">
            <button class="btn btn-sm btn-outline-secondary">Export CSV</button>
            <button class="btn btn-sm btn-primary">Add Subscriber</button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Subscriber</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Next Billing</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="fw-bold">Mark Wilson</div>
                            <div class="small text-muted">mark@example.com</div>
                        </td>
                        <td><span class="badge bg-light text-dark border">Premium Monthly</span></td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>June 01, 2026</td>
                        <td>
                            <button class="btn btn-sm btn-light border">Manage</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
