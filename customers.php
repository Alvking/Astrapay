<?php
$page_title = 'Customers';
include 'layout.php';
?>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0">Customer Directory</h5>
        <button class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Customer</button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Total Spent</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $customers = [
                        ['name' => 'Alice Johnson', 'email' => 'alice@example.com', 'spent' => '$1,200.00', 'status' => 'Active'],
                        ['name' => 'Bob Smith', 'email' => 'bob@example.com', 'spent' => '$450.50', 'status' => 'Inactive'],
                        ['name' => 'Charlie Davis', 'email' => 'charlie@example.com', 'spent' => '$3,100.00', 'status' => 'Active'],
                    ];
                    foreach($customers as $c): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle p-2 me-2 text-primary fw-bold" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                    <?php echo substr($c['name'], 0, 1); ?>
                                </div>
                                <?php echo $c['name']; ?>
                            </div>
                        </td>
                        <td><?php echo $c['email']; ?></td>
                        <td><?php echo $c['spent']; ?></td>
                        <td><span class="badge <?php echo $c['status'] == 'Active' ? 'bg-success' : 'bg-secondary'; ?>"><?php echo $c['status']; ?></span></td>
                        <td>Jan 12, 2026</td>
                        <td>
                            <button class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-light border text-danger"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
