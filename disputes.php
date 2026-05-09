<?php
$page_title = 'Disputes';
include 'layout.php';
?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Active Disputes</h5>
        <span class="badge bg-danger">2 Action Required</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Transaction</th>
                        <th>Amount</th>
                        <th>Reason</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>#DIS-001</td>
                        <td>#TRX-9821</td>
                        <td>$120.00</td>
                        <td>Product not received</td>
                        <td>May 10, 2026</td>
                        <td><span class="badge bg-danger">Needs Response</span></td>
                        <td>
                            <button class="btn btn-sm btn-primary">Respond</button>
                        </td>
                    </tr>
                    <tr>
                        <td>#DIS-002</td>
                        <td>#TRX-9750</td>
                        <td>$45.00</td>
                        <td>Fraudulent</td>
                        <td>May 15, 2026</td>
                        <td><span class="badge bg-info">Under Review</span></td>
                        <td>
                            <button class="btn btn-sm btn-light border">View Details</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
