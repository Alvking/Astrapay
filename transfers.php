<?php
$page_title = 'Transfers';
include 'layout.php';
?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Internal Transfers</h5>
        <button class="btn btn-sm btn-primary">New Transfer</button>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Transfer ID</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#TRF-001</td>
                    <td>Main Balance</td>
                    <td>Vault</td>
                    <td>$1,000.00</td>
                    <td><span class="badge bg-success">Completed</span></td>
                    <td>May 04, 2026</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
