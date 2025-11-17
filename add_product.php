<?php
$current_page = basename($_SERVER['SCRIPT_NAME']);
?>
<aside class="sidebar">
   <a href="Dashboard.php" class="sidebar-logo-link">
       <div class="logo-text">
            <span>SAPLOT</span>
            <span>de MANILA</span>
       </div>
   </a>

    <nav class="sidebar-nav">
        <a href="Dashboard.php" class="nav-item <?php if ($current_page == 'Dashboard.php') echo 'active'; ?>">
            <i class="fas fa-tachometer-alt fa-fw"></i><span>Dashboard</span>
        </a>
        <a href="Sales.php" class="nav-item <?php if ($current_page == 'Sales.php') echo 'active'; ?>">
            <i class="fas fa-chart-line fa-fw"></i><span>Sales</span>
        </a>
        <a href="Orders.php" class="nav-item <?php if ($current_page == 'Orders.php') echo 'active'; ?>">
            <i class="fas fa-receipt fa-fw"></i><span>Orders</span>
        </a>
        <a href="admin_inquiries.php" class="nav-item <?php if ($current_page == 'admin_inquiries.php') echo 'active'; ?>">
            <i class="fas fa-envelope-open-text fa-fw"></i><span>Inquiries</span>
        </a>
        <a href="add_stock.php" class="nav-item <?php if ($current_page == 'add_stock.php') echo 'active'; ?>">
            <i class="fas fa-cubes fa-fw"></i><span>Manage Stock</span>
        </a>
        <a href="practiceaddproduct.php" class="nav-item <?php if ($current_page == 'practiceaddproduct.php') echo 'active'; ?>">
            <i class="fas fa-plus-square fa-fw"></i><span>Manage Products</span>
        </a>
        <a href="user_accounts.php" class="nav-item <?php if ($current_page == 'user_accounts.php') echo 'active'; ?>">
            <i class="fas fa-users-cog fa-fw"></i><span>User Accounts</span>
        </a>
        <a href="recently_deleted.php" class="nav-item <?php if ($current_page == 'recently_deleted.php') echo 'active'; ?>">
            <i class="fas fa-trash fa-fw"></i><span>Recycle Bin</span>
        </a>
    </nav>
</aside>