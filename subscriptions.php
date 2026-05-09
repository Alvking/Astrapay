<?php
$page_title = 'Subscriptions';
include 'layout.php';
?>

<div class="card">
    <div class="card-header bg-white">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item"><a class="nav-link active" href="#">All</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Active</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Canceled</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Past Due</a></li>
        </ul>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Plan</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>sub_8271</td>
                        <td>John Doe</td>
                        <td>Pro Annual</td>
                        <td>$490.00</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>May 01, 2026</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
