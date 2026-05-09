<?php
$page_title = 'Payouts';
include 'layout.php';
?>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-center p-4">
            <h6 class="text-muted">Available for Payout</h6>
            <h2 class="fw-bold">$12,450.00</h2>
            <button class="btn btn-primary mt-2">Request Payout</button>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">Payout Settings</h5>
                <p class="text-muted">Your next scheduled payout is on <strong>May 15, 2026</strong>.</p>
                <div class="d-flex align-items-center p-3 bg-light rounded">
                    <i class="bi bi-bank fs-2 me-3 text-primary"></i>
                    <div>
                        <div class="fw-bold">Bank of America</div>
                        <div class="small text-muted">Ending in ****4567</div>
                    </div>
                    <button class="btn btn-sm btn-outline-secondary ms-auto">Edit</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Payout History</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#PAY-123</td>
                    <td>$5,000.00</td>
                    <td><span class="badge bg-success">Paid</span></td>
                    <td>April 30, 2026</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
