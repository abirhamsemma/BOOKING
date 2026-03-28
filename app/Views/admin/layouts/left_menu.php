<?php
// Get the current URL to determine which menu item should be active
$uri = current_url(true);
// Break the URL into segments (e.g., ['dashboard', 'index'])
$segments = $uri->getSegments();
// Get the index of the last segment
$last = count($segments) - 1;
// Get the last segment of the URL (current page)
$last_url_segment = $segments[$last] ?? '';
// Get user role from session
$user_role = session()->get('role'); // super_admin, company_admin, staff, customer
$company_id = session()->get('company_id');
?>

<!-- Main sidebar container with specific styling -->
<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <!-- Sidebar brand/logo section -->
        <div class="sidebar-brand">
            <a href="<?= site_url('dashboard') ?>">
                <!-- Company logo -->
                <img alt="image" src="<?= base_url('public/assets/website/images/logo.svg') ?>" style="height:60px"
                    class="header-logo" />
                <!-- System name -->
                <!-- <span class="logo-name">Bookify SaaS</span> -->
            </a>
        </div>

        <!-- Main navigation menu -->
        <ul class="sidebar-menu">

            <!-- ==================== DASHBOARD ==================== -->
            <li class="dropdown <?= ($last_url_segment == 'dashboard') ? 'active' : '' ?>">
                <a href="<?= site_url('dashboard') ?>" class="nav-link">
                    <i data-feather="monitor"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- ==================== SUPER ADMIN ONLY MENU ==================== -->
            <?php if ($user_role == 'super_admin'): ?>
                <li class="menu-header">SaaS Platform Management</li>

                <!-- TENANT MANAGEMENT -->
                <li
                    class="dropdown <?= (in_array($last_url_segment, ['tenants', 'companies', 'new-tenant'])) ? 'active' : '' ?>">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="briefcase"></i>
                        <span>Tenant Management</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="nav-link" href="<?= site_url('superadmin/tenants') ?>">All Tenants</a></li>
                        <li><a class="nav-link" href="<?= site_url('superadmin/tenants/create') ?>">Add New Tenant</a></li>
                        <li><a class="nav-link" href="<?= site_url('superadmin/tenants/pending') ?>">Pending Approvals</a>
                        </li>
                        <li><a class="nav-link" href="<?= site_url('superadmin/tenants/suspended') ?>">Suspended Tenants</a>
                        </li>
                    </ul>
                </li>

                <!-- SUBSCRIPTION PLANS -->
                <li class="dropdown <?= (in_array($last_url_segment, ['plans', 'subscriptions'])) ? 'active' : '' ?>">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="credit-card"></i>
                        <span>Subscription Plans</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="nav-link" href="<?= site_url('superadmin/plans') ?>">All Plans</a></li>
                        <li><a class="nav-link" href="<?= site_url('superadmin/plans/create') ?>">Create Plan</a></li>
                        <li><a class="nav-link" href="<?= site_url('superadmin/subscriptions') ?>">Subscriptions</a></li>
                        <li><a class="nav-link" href="<?= site_url('superadmin/payments') ?>">Payments</a></li>
                    </ul>
                </li>
                <li class="dropdown <?= (in_array($last_url_segment, ['system', 'logs', 'analytics'])) ? 'active' : '' ?>">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="activity"></i>
                        <span>System Monitoring</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="nav-link" href="<?= site_url('superadmin/system/overview') ?>">System Overview</a>
                        </li>
                        <li><a class="nav-link" href="<?= site_url('superadmin/system/logs') ?>">Audit Logs</a></li>
                        <li><a class="nav-link" href="<?= site_url('superadmin/system/analytics') ?>">Platform Analytics</a>
                        </li>
                        <li><a class="nav-link" href="<?= site_url('superadmin/system/health') ?>">System Health</a></li>
                    </ul>
                </li>

            <?php endif; ?>

            <!-- ==================== BOOKING CORE MODULES ==================== -->
            <li class="menu-header">Booking Management</li>

            <!-- BOOKINGS -->
            <li
                class="dropdown <?= (in_array($last_url_segment, ['bookings', 'calendar', 'new-booking'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="calendar"></i>
                    <span>Bookings</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('bookings/calendar') ?>">Calendar View</a></li>
                    <li><a class="nav-link" href="<?= site_url('bookings') ?>">All Bookings</a></li>
                    <li><a class="nav-link" href="<?= site_url('bookings/create') ?>">New Booking</a></li>
                    <li><a class="nav-link" href="<?= site_url('bookings/upcoming') ?>">Upcoming Bookings</a></li>
                    <li><a class="nav-link" href="<?= site_url('bookings/completed') ?>">Completed Bookings</a></li>
                    <li><a class="nav-link" href="<?= site_url('bookings/cancelled') ?>">Cancelled Bookings</a></li>
                </ul>
            </li>

            <!-- CUSTOMERS -->
            <li
                class="dropdown <?= (in_array($last_url_segment, ['customers', 'customer-profile'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="users"></i>
                    <span>Customers</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('customers') ?>">All Customers</a></li>
                    <li><a class="nav-link" href="<?= site_url('customers/create') ?>">Add Customer</a></li>
                    <li><a class="nav-link" href="<?= site_url('customers/import') ?>">Import Customers</a></li>
                    <li><a class="nav-link" href="<?= site_url('customers/loyalty') ?>">Loyalty Program</a></li>
                    <li><a class="nav-link" href="<?= site_url('customers/feedback') ?>">Customer Feedback</a></li>
                </ul>
            </li>
            <?php if ($user_role != 'staff' && $user_role != 'customer'): ?>
                <li
                    class="dropdown <?= (in_array($last_url_segment, ['staff', 'schedules', 'attendance'])) ? 'active' : '' ?>">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="user-check"></i>
                        <span>Staff Management</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="nav-link" href="<?= site_url('staff') ?>">All Staff</a></li>
                        <li><a class="nav-link" href="<?= site_url('staff/create') ?>">Add Staff</a></li>
                        <li><a class="nav-link" href="<?= site_url('staff/schedules') ?>">Staff Schedules</a></li>
                        <li><a class="nav-link" href="<?= site_url('staff/attendance') ?>">Attendance</a></li>
                        <li><a class="nav-link" href="<?= site_url('staff/commission') ?>">Commission</a></li>
                        <li><a class="nav-link" href="<?= site_url('staff/performance') ?>">Performance</a></li>
                    </ul>
                </li>
            <?php endif; ?>

            <!-- SERVICES -->
            <?php if ($user_role != 'customer'): ?>
                <li class="dropdown <?= (in_array($last_url_segment, ['services', 'categories'])) ? 'active' : '' ?>">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="gift"></i>
                        <span>Services</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="nav-link" href="<?= site_url('services') ?>">All Services</a></li>
                        <li><a class="nav-link" href="<?= site_url('services/create') ?>">Add Service</a></li>
                        <li><a class="nav-link" href="<?= site_url('services/categories') ?>">Categories</a></li>
                        <li><a class="nav-link" href="<?= site_url('services/packages') ?>">Service Packages</a></li>
                        <li><a class="nav-link" href="<?= site_url('services/pricing') ?>">Pricing Rules</a></li>
                    </ul>
                </li>
            <?php endif; ?>

            <!-- ==================== RESOURCES & FACILITIES ==================== -->
            <li class="menu-header">Resources & Facilities</li>

            <!-- RESOURCES -->
            <?php if ($user_role != 'customer'): ?>
                <li
                    class="dropdown <?= (in_array($last_url_segment, ['resources', 'rooms', 'equipment'])) ? 'active' : '' ?>">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="layers"></i>
                        <span>Resources</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="nav-link" href="<?= site_url('resources') ?>">All Resources</a></li>
                        <li><a class="nav-link" href="<?= site_url('resources/rooms') ?>">Rooms</a></li>
                        <li><a class="nav-link" href="<?= site_url('resources/equipment') ?>">Equipment</a></li>
                        <li><a class="nav-link" href="<?= site_url('resources/vehicles') ?>">Vehicles</a></li>
                        <li><a class="nav-link" href="<?= site_url('resources/maintenance') ?>">Maintenance</a></li>
                    </ul>
                </li>
            <?php endif; ?>
            <li
                class="dropdown <?= (in_array($last_url_segment, ['availability', 'holidays', 'time-off'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="clock"></i>
                    <span>Availability</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('availability/working-hours') ?>">Working Hours</a></li>
                    <li><a class="nav-link" href="<?= site_url('availability/holidays') ?>">Holidays</a></li>
                    <li><a class="nav-link" href="<?= site_url('availability/time-off') ?>">Time Off</a></li>
                    <li><a class="nav-link" href="<?= site_url('availability/blackout-dates') ?>">Blackout Dates</a>
                    </li>
                </ul>
            </li>

            <!-- ==================== FINANCIAL ==================== -->
            <li class="menu-header">Financial</li>

            <!-- PAYMENTS & INVOICES -->
            <li
                class="dropdown <?= (in_array($last_url_segment, ['payments', 'invoices', 'transactions'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="dollar-sign"></i>
                    <span>Payments & Invoices</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('payments') ?>">All Payments</a></li>
                    <li><a class="nav-link" href="<?= site_url('invoices') ?>">Invoices</a></li>
                    <li><a class="nav-link" href="<?= site_url('transactions') ?>">Transactions</a></li>
                    <li><a class="nav-link" href="<?= site_url('payments/settings') ?>">Payment Settings</a></li>
                    <li><a class="nav-link" href="<?= site_url('reports/revenue') ?>">Revenue Reports</a></li>
                </ul>
            </li>

            <!-- COUPONS & DISCOUNTS -->
            <?php if ($user_role != 'customer'): ?>
                <li
                    class="dropdown <?= (in_array($last_url_segment, ['coupons', 'discounts', 'promotions'])) ? 'active' : '' ?>">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="tag"></i>
                        <span>Coupons & Discounts</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="nav-link" href="<?= site_url('coupons') ?>">All Coupons</a></li>
                        <li><a class="nav-link" href="<?= site_url('coupons/create') ?>">Create Coupon</a></li>
                        <li><a class="nav-link" href="<?= site_url('promotions') ?>">Promotions</a></li>
                        <li><a class="nav-link" href="<?= site_url('discounts/rules') ?>">Discount Rules</a></li>
                    </ul>
                </li>
            <?php endif; ?>

            <!-- ==================== REPORTS & ANALYTICS ==================== -->
            <li class="menu-header">Reports & Analytics</li>
            <li
                class="dropdown <?= (in_array($last_url_segment, ['reports', 'analytics', 'export'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="bar-chart-2"></i>
                    <span>Reports</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('reports/booking') ?>">Booking Reports</a></li>
                    <li><a class="nav-link" href="<?= site_url('reports/revenue') ?>">Revenue Reports</a></li>
                    <li><a class="nav-link" href="<?= site_url('reports/staff') ?>">Staff Performance</a></li>
                    <li><a class="nav-link" href="<?= site_url('reports/customer') ?>">Customer Analytics</a></li>
                    <li><a class="nav-link" href="<?= site_url('reports/service') ?>">Service Popularity</a></li>
                    <li><a class="nav-link" href="<?= site_url('reports/export') ?>">Export Data</a></li>
                </ul>
            </li>

            <!-- ANALYTICS DASHBOARD -->
            <li class="dropdown <?= ($last_url_segment == 'analytics') ? 'active' : '' ?>">
                <a href="<?= site_url('analytics') ?>" class="nav-link">
                    <i data-feather="pie-chart"></i>
                    <span>Analytics Dashboard</span>
                </a>
            </li>

            <!-- ==================== COMMUNICATION ==================== -->
            <li class="menu-header">Communication</li>

            <!-- NOTIFICATIONS -->
            <li
                class="dropdown <?= (in_array($last_url_segment, ['notifications', 'email', 'sms'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="bell"></i>
                    <span>Notifications</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('notifications') ?>">All Notifications</a></li>
                    <li><a class="nav-link" href="<?= site_url('notifications/email') ?>">Email Templates</a></li>
                    <li><a class="nav-link" href="<?= site_url('notifications/sms') ?>">SMS Templates</a></li>
                    <li><a class="nav-link" href="<?= site_url('notifications/reminders') ?>">Reminders</a></li>
                </ul>
            </li>

            <!-- REVIEWS -->
            <li class="dropdown <?= (in_array($last_url_segment, ['reviews', 'ratings'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="star"></i>
                    <span>Reviews & Ratings</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('reviews') ?>">All Reviews</a></li>
                    <li><a class="nav-link" href="<?= site_url('reviews/pending') ?>">Pending Reviews</a></li>
                    <li><a class="nav-link" href="<?= site_url('reviews/analytics') ?>">Rating Analytics</a></li>
                </ul>
            </li>

            <!-- ==================== SETTINGS ==================== -->
            <li class="menu-header">Settings</li>
            <?php if ($user_role != 'customer'): ?>
                <li
                    class="dropdown <?= (in_array($last_url_segment, ['settings', 'business', 'profile'])) ? 'active' : '' ?>">
                    <a href="#" class="menu-toggle nav-link has-dropdown">
                        <i data-feather="settings"></i>
                        <span>Business Settings</span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="nav-link" href="<?= site_url('settings/general') ?>">General Settings</a></li>
                        <li><a class="nav-link" href="<?= site_url('settings/business') ?>">Business Information</a></li>
                        <li><a class="nav-link" href="<?= site_url('settings/branding') ?>">Branding</a></li>
                        <li><a class="nav-link" href="<?= site_url('settings/booking') ?>">Booking Rules</a></li>
                        <li><a class="nav-link" href="<?= site_url('settings/payment') ?>">Payment Settings</a></li>
                        <li><a class="nav-link" href="<?= site_url('settings/notifications') ?>">Notification Settings</a>
                        </li>
                    </ul>
                </li>
            <?php endif; ?>

            <!-- ACCOUNT SETTINGS -->
            <li
                class="dropdown <?= (in_array($last_url_segment, ['account', 'profile', 'security'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="user"></i>
                    <span>Account Settings</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('account/profile') ?>">My Profile</a></li>
                    <li><a class="nav-link" href="<?= site_url('account/security') ?>">Security</a></li>
                    <li><a class="nav-link" href="<?= site_url('account/preferences') ?>">Preferences</a></li>
                    <?php if ($user_role == 'company_admin'): ?>
                        <li><a class="nav-link" href="<?= site_url('account/subscription') ?>">Subscription</a></li>
                    <?php endif; ?>
                </ul>
            </li>

            <!-- SUPPORT -->
            <li class="dropdown <?= ($last_url_segment == 'support') ? 'active' : '' ?>">
                <a href="<?= site_url('support') ?>" class="nav-link">
                    <i data-feather="help-circle"></i>
                    <span>Help & Support</span>
                </a>
            </li>

        </ul>
    </aside>
</div>