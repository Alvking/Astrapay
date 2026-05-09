<?php
$page_title = 'Payment Pages';
include 'layout.php';
?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Your Payment Pages</h5>
        <button class="btn btn-sm btn-primary">Create New Page</button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Page Name</th>
                        <th>URL</th>
                        <th>Total Sales</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Summer Sale 2026</td>
                        <td><code>/pay/summer-2026</code></td>
                        <td>$4,500.00</td>
                        <td><span class="badge bg-success">Live</span></td>
                        <td>
                            <button class="btn btn-sm btn-light border"><i class="bi bi-link-45deg"></i></button>
                            <button class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
