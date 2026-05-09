<?php
$page_title = 'Orders';
include 'layout.php';
?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Customer Orders</h5>
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                Filter Status
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">All</a></li>
                <li><a class="dropdown-item" href="#">Processing</a></li>
                <li><a class="dropdown-item" href="#">Shipped</a></li>
                <li><a class="dropdown-item" href="#">Delivered</a></li>
            </ul>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>#ORD-7721</td>
                    <td>Jane Smith</td>
                    <td>Digital Course</td>
                    <td>$99.00</td>
                    <td><span class="badge bg-info">Processing</span></td>
                    <td>
                        <button class="btn btn-sm btn-light border">Update</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
