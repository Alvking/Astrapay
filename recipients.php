<?php
$page_title = 'Recipients';
include 'layout.php';
?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Payout Recipients</h5>
        <button class="btn btn-sm btn-primary">Add Recipient</button>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Account Info</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Global Logistics Inc.</td>
                    <td>Business</td>
                    <td>Bank of America (****1234)</td>
                    <td><span class="badge bg-success">Verified</span></td>
                    <td>
                        <button class="btn btn-sm btn-light border">Edit</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
