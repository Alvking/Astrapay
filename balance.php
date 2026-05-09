<?php
$page_title = 'Balance';
include 'layout.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h6 class="text-muted">Current Balance</h6>
            <h1 class="display-5 fw-bold">$24,560.00</h1>
            <div class="mt-3">
                <button class="btn btn-primary">Withdraw Funds</button>
                <button class="btn btn-outline-secondary ms-2">Add Funds</button>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h6 class="text-muted">Pending Balance</h6>
            <h1 class="display-5 fw-bold text-muted">$3,120.50</h1>
            <p class="small mt-2">Available for withdrawal in 2-3 days.</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Balance History</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="badge bg-success">Credit</span></td>
                    <td>Sale - #TRX-9821</td>
                    <td>+$120.00</td>
                    <td>May 06, 2026</td>
                </tr>
                <tr>
                    <td><span class="badge bg-danger">Debit</span></td>
                    <td>Payout - #PAY-123</td>
                    <td>-$5,000.00</td>
                    <td>April 30, 2026</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
