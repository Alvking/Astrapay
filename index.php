<?php
$page_title = 'Dashboard Overview';
include 'layout.php';
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card p-3 bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Total Revenue</h6>
                    <h3 class="mb-0 mt-2">$45,231.89</h3>
                </div>
                <i class="bi bi-currency-dollar fs-1 opacity-50"></i>
            </div>
            <div class="mt-3 small">
                <span class="badge bg-white text-primary">+12.5%</span> vs last month
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-success text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Active Customers</h6>
                    <h3 class="mb-0 mt-2">2,450</h3>
                </div>
                <i class="bi bi-people fs-1 opacity-50"></i>
            </div>
            <div class="mt-3 small">
                <span class="badge bg-white text-success">+5.2%</span> vs last month
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-info text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">New Orders</h6>
                    <h3 class="mb-0 mt-2">156</h3>
                </div>
                <i class="bi bi-cart-check fs-1 opacity-50"></i>
            </div>
            <div class="mt-3 small">
                <span class="badge bg-white text-info">+18.3%</span> vs last month
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 bg-warning text-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Pending Disputes</h6>
                    <h3 class="mb-0 mt-2">12</h3>
                </div>
                <i class="bi bi-exclamation-circle fs-1 opacity-50"></i>
            </div>
            <div class="mt-3 small">
                <span class="badge bg-white text-warning">-2.1%</span> vs last month
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Transactions</h5>
                <a href="transactions.php" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#TRX-9821</td>
                                <td>John Doe</td>
                                <td>$120.00</td>
                                <td><span class="badge bg-success">Success</span></td>
                                <td>May 06, 2026</td>
                            </tr>
                            <tr>
                                <td>#TRX-9820</td>
                                <td>Jane Smith</td>
                                <td>$45.50</td>
                                <td><span class="badge bg-success">Success</span></td>
                                <td>May 05, 2026</td>
                            </tr>
                            <tr>
                                <td>#TRX-9819</td>
                                <td>Robert Brown</td>
                                <td>$210.00</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>May 05, 2026</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>New Transaction</button>
                    <button class="btn btn-outline-secondary"><i class="bi bi-download me-2"></i>Export Report</button>
                    <button class="btn btn-outline-secondary"><i class="bi bi-envelope me-2"></i>Email Customers</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
