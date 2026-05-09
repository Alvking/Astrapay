<?php

?>
<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 280px; min-height: 100vh;">
    <a href="index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-4 fw-bold">Astrapay Dashboard</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto overflow-auto">
        <li class="nav-item">
            <a href="index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="transactions.php" class="nav-link <?php echo $current_page == 'transactions.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-cash-stack me-2"></i> Transactions
            </a>
        </li>
        <li>
            <a href="customers.php" class="nav-link <?php echo $current_page == 'customers.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-people me-2"></i> Customers
            </a>
        </li>
        <li>
            <a href="refunds.php" class="nav-link <?php echo $current_page == 'refunds.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-arrow-counterclockwise me-2"></i> Refunds
            </a>
        </li>
        <li>
            <a href="payouts.php" class="nav-link <?php echo $current_page == 'payouts.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-wallet2 me-2"></i> Payouts
            </a>
        </li>
        <li>
            <a href="disputes.php" class="nav-link <?php echo $current_page == 'disputes.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-exclamation-triangle me-2"></i> Disputes
            </a>
        </li>
        <hr>
        <li>
            <a href="subscribers.php" class="nav-link <?php echo $current_page == 'subscribers.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-person-check me-2"></i> Subscribers
            </a>
        </li>
        <li>
            <a href="plans.php" class="nav-link <?php echo $current_page == 'plans.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-card-list me-2"></i> Plans
            </a>
        </li>
        <li>
            <a href="subscriptions.php" class="nav-link <?php echo $current_page == 'subscriptions.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-calendar-check me-2"></i> Subscriptions
            </a>
        </li>
        <hr>
        <li>
            <a href="transfers.php" class="nav-link <?php echo $current_page == 'transfers.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-arrow-left-right me-2"></i> Transfers
            </a>
        </li>
        <li>
            <a href="recipients.php" class="nav-link <?php echo $current_page == 'recipients.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-person-badge me-2"></i> Recipients
            </a>
        </li>
        <li>
            <a href="balance.php" class="nav-link <?php echo $current_page == 'balance.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-bank me-2"></i> Balance
            </a>
        </li>
        <hr>
        <li>
            <a href="payment_pages.php" class="nav-link <?php echo $current_page == 'payment_pages.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-file-earmark-text me-2"></i> Payment Pages
            </a>
        </li>
        <li>
            <a href="products.php" class="nav-link <?php echo $current_page == 'products.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-box-seam me-2"></i> Products
            </a>
        </li>
        <li>
            <a href="storefronts.php" class="nav-link <?php echo $current_page == 'storefronts.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-shop me-2"></i> Storefronts
            </a>
        </li>
        <li>
            <a href="orders.php" class="nav-link <?php echo $current_page == 'orders.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-cart3 me-2"></i> Orders
            </a>
        </li>
        <hr>
        <li>
            <a href="developer.php" class="nav-link <?php echo $current_page == 'developer.php' ? 'active' : 'text-white'; ?>">
                <i class="bi bi-code-slash me-2"></i> Developer
            </a>
        </li>
    </ul>
</div>
