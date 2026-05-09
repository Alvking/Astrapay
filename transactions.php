<?php
$page_title = 'Transactions';
include 'layout.php';
?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0">Transaction History</h5>
        <div class="d-flex gap-2">
            <input type="text" class="form-control form-control-sm" placeholder="Search transactions...">
            <button class="btn btn-sm btn-primary">Filter</button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Transaction ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for($i=1; $i<=5; $i++): ?>
                    <tr>
                        <td><span class="fw-bold text-primary">#TRX-100<?php echo $i; ?></span></td>
                        <td>Customer <?php echo $i; ?></td>
                        <td>$<?php echo rand(50, 500); ?>.00</td>
                        <td><i class="bi bi-credit-card me-1"></i> Visa</td>
                        <td><span class="badge bg-success">Completed</span></td>
                        <td>May <?php echo 06-$i; ?>, 2026</td>
                        <td>
                            <button class="btn btn-sm btn-light border"><i class="bi bi-eye"></i></button>
                        </td>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white py-3">
        <nav aria-label="Page navigation">
            <ul class="pagination pagination-sm mb-0 justify-content-center">
                <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">Next</a></li>
            </ul>
        </nav>
    </div>
</div>

<?php include 'footer.php'; ?>
