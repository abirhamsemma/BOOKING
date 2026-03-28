<?php
$uri = current_url(true);
$segments = $uri->getSegments();
$last = count($segments) - 1;
$last_url_segment = $segments[$last] ?? '';
?>

<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="<?= site_url('dashboard') ?>">
                <img alt="image" src="<?= base_url('public/assets/website/images/logo.png') ?>" style="height:60px" class="header-logo" />
                <span class="logo-name"></span>
            </a>
        </div>
        <ul class="sidebar-menu">
            <li class="dropdown <?= ($last_url_segment == 'dashboard') ? 'active' : '' ?>">
                <a href="<?= site_url('dashboard') ?>" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
            </li>
            <li class="dropdown <?= (in_array($last_url_segment, ['finance', 'order_info', 'order_invoice'])) ? 'active' : '' ?>">
                <a href="<?= site_url('finance') ?>" class="nav-link"><i data-feather="archive"></i><span>Finance</span></a>
            </li>
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="activity"></i><span>Order</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('product') ?>">Product</a></li>
                    <li><a class="nav-link" href="<?= site_url('service') ?>">Service</a></li>
                </ul>
            </li>
            <li class="dropdown <?= (in_array($last_url_segment, ['pos', 'pos_item'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="printer"></i><span>POS</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('pos') ?>">POS</a></li>
                    <li><a class="nav-link" href="#">Report</a></li>
                </ul>
            </li>
            <li class="dropdown <?= (in_array($last_url_segment, ['inventory', 'inventory_item', 'inventory_history', 'inventory_type'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="package"></i><span>Inventory</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('inventory') ?>">Inventory</a></li>
                    <li><a class="nav-link" href="<?= site_url('inventory_history') ?>">Inventory History</a></li>
                    <li><a class="nav-link" href="<?= site_url('inventory_item') ?>">Inventory Item</a></li>
                    <li><a class="nav-link" href="<?= site_url('inventory_type') ?>">Inventory Measurement Type</a></li>
                </ul>
            </li>
            <li class="dropdown <?= ($last_url_segment == 'purchase') ? 'active' : '' ?>">
                <a href="<?= site_url('purchase') ?>" class="nav-link"><i data-feather="shopping-cart"></i><span>Purchase</span></a>
            </li>
            <li class="dropdown <?= (in_array($last_url_segment, ['vehicle', 'customers', 'new_vehicle'])) ? 'active' : '' ?>">
                <a href="<?= site_url('customers') ?>" class="nav-link"><i data-feather="truck"></i><span>Customers</span></a>
            </li>

            <li class="dropdown <?= (in_array($last_url_segment, ['employee', 'new_employee', 'employee_attendance', 'employee_payrol'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="archive"></i><span>HR</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('employee') ?>">Employee</a></li>
                    <li><a class="nav-link" href="<?= site_url('employee_attendance') ?>">Attendance</a></li>
                    <li><a class="nav-link" href="<?= site_url('employee_payroll') ?>">Payroll</a></li>
                </ul>
            </li>
            <li class="dropdown <?= (in_array($last_url_segment, ['report', 'all_order_info', 'expiration_reminder'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown"><i data-feather="book"></i><span>Report</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('all_order_info') ?>">All Order Info</a></li>
                    <li><a class="nav-link" href="<?= site_url('expiration_reminder') ?>">Expiration Reminder</a></li>
                    <li><a class="nav-link" href="<?= site_url('check') ?>">Other Report</a></li>
                </ul>
            </li>
            <li class="dropdown <?= (in_array($last_url_segment, ['setting', 'inventory_type', 'general_setting', 'vehicle_brand', 'branch', 'service'])) ? 'active' : '' ?>">
                <a href="<?= site_url('setting') ?>" class="nav-link"><i data-feather="settings"></i><span>Settings</span></a>
            </li>
            <li class="dropdown <?= ($last_url_segment == 'users') ? 'active' : '' ?>">
                <a href="<?= site_url('users') ?>" class="nav-link"><i data-feather="users"></i><span>User</span></a>
            </li>
        </ul>
    </aside>
</div>