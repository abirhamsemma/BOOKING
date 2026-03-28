<?php
// Get the current URL to determine which menu item should be active
$uri = current_url(true);
// Break the URL into segments (e.g., ['dashboard', 'index'])
$segments = $uri->getSegments();
// Get the index of the last segment
$last = count($segments) - 1;
// Get the last segment of the URL (current page)
$last_url_segment = $segments[$last] ?? '';
?>

<!-- Main sidebar container with specific styling -->
<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <!-- Sidebar brand/logo section -->
        <div class="sidebar-brand">
            <a href="<?= site_url('dashboard') ?>">
                <!-- Company logo -->
                <img alt="image" src="<?= base_url('public/assets/website/images/logo.png') ?>" style="height:60px" class="header-logo" />
                <!-- ERP system name -->
                <span class="logo-name">Booking</span>
            </a>
        </div>
        
        <!-- Main navigation menu -->
        <ul class="sidebar-menu">
            
            <!-- ==================== DASHBOARD MENU ITEM ==================== -->
            <li class="dropdown <?= ($last_url_segment == 'dashboard') ? 'active' : '' ?>">
                <a href="<?= site_url('dashboard') ?>" class="nav-link">
                    <i data-feather="monitor"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- ==================== CORE BUSINESS OPERATIONS ==================== -->
            <li class="menu-header">Core Business Operations</li>

            <!-- SALES MANAGEMENT -->
            <li class="dropdown <?= (in_array($last_url_segment, ['sales', 'leads', 'quotations', 'orders', 'pricing'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="trending-up"></i>
                    <span>Sales Management</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('sales/dashboard') ?>">Sales Dashboard</a></li>
                    <li><a class="nav-link" href="<?= site_url('sales/leads') ?>">Leads & Opportunities</a></li>
                    <li><a class="nav-link" href="<?= site_url('sales/quotations') ?>">Quotations & Orders</a></li>
                    <li><a class="nav-link" href="<?= site_url('sales/pricing') ?>">Pricing & Catalog</a></li>
                    <li><a class="nav-link" href="<?= site_url('sales/analytics') ?>">Sales Analytics</a></li>
                </ul>
            </li>

            <!-- INVENTORY MANAGEMENT -->
            <li class="dropdown <?= (in_array($last_url_segment, ['inventory', 'inventory_item', 'inventory_history', 'inventory_type', 'products', 'warehouses', 'purchases'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="package"></i>
                    <span>Inventory Management</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- Inventory Dashboard - Stock overview -->
                    <li><a class="nav-link" href="<?= site_url('inventory') ?>">Inventory Dashboard</a></li>
                    <!-- Inventory History - Stock movement history -->
                    <li><a class="nav-link" href="<?= site_url('inventory_history') ?>">Inventory History</a></li>
                    <!-- Inventory Item - Individual item management -->
                    <li><a class="nav-link" href="<?= site_url('inventory_item') ?>">Inventory Item</a></li>
                    <!-- Inventory Measurement Type - Unit of measure -->
                    <li><a class="nav-link" href="<?= site_url('inventory_type') ?>">Inventory Measurement Type</a></li>
                    <!-- Products Catalog - Product information -->
                    <li><a class="nav-link" href="<?= site_url('inventory/products') ?>">Products Catalog</a></li>
                    <!-- Warehouses - Storage location management -->
                    <li><a class="nav-link" href="<?= site_url('inventory/warehouses') ?>">Warehouses</a></li>
                    <!-- Purchase Orders - Procurement orders -->
                    <li><a class="nav-link" href="<?= site_url('inventory/purchases') ?>">Purchase Orders</a></li>
                    <!-- Suppliers - Vendor management -->
                    <li><a class="nav-link" href="<?= site_url('inventory/suppliers') ?>">Suppliers</a></li>
                    <!-- Inventory Automation - Automated stock management -->
                    <li><a class="nav-link" href="<?= site_url('inventory/automation') ?>">Inventory Automation</a></li>
                    <!-- Stock Forecasting - Demand prediction -->
                    <li><a class="nav-link" href="<?= site_url('inventory/forecasting') ?>">Stock Forecasting</a></li>
                </ul>
            </li>

            <!-- FINANCE & ACCOUNTING -->
            <li class="dropdown <?= (in_array($last_url_segment, ['finance', 'chart-of-accounts', 'journal-entries', 'banking', 'tax', 'assets', 'budgets', 'cash-flow', 'balance-sheet'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="credit-card"></i>
                    <span>Finance & Accounting</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- Existing Finance Dashboard -->
                    <li class="<?= (in_array($last_url_segment, ['finance', 'order_info', 'order_invoice'])) ? 'active' : '' ?>">
                        <a href="<?= site_url('finance') ?>" class="nav-link">
                            <!-- <i data-feather="archive"></i> -->
                            <span>Finance Dashboard</span>
                        </a>
                    </li>
                    <!-- Chart of Accounts - Financial account structure -->
                    <li><a class="nav-link" href="<?= site_url('finance/chart-of-accounts') ?>">Chart of Accounts</a></li>
                    <!-- Journal Entries - Accounting transaction records -->
                    <li><a class="nav-link" href="<?= site_url('finance/journal-entries') ?>">Journal Entries</a></li>
                    <!-- Banking - Bank account management -->
                    <li><a class="nav-link" href="<?= site_url('finance/banking') ?>">Banking</a></li>
                    <!-- Tax Management - Tax calculation and filing -->
                    <li><a class="nav-link" href="<?= site_url('finance/tax') ?>">Tax Management</a></li>
                    <!-- Fixed Assets - Company asset tracking -->
                    <li><a class="nav-link" href="<?= site_url('finance/assets') ?>">Fixed Assets</a></li>
                    <!-- Budgets - Financial planning and budgeting -->
                    <li><a class="nav-link" href="<?= site_url('finance/budgets') ?>">Budgets</a></li>
                    <!-- Cash Flow Statement - Cash movement tracking -->
                    <li><a class="nav-link" href="<?= site_url('finance/cash-flow') ?>">Cash Flow Statement</a></li>
                    <!-- Balance Sheet - Financial position statement -->
                    <li><a class="nav-link" href="<?= site_url('finance/balance-sheet') ?>">Balance Sheet</a></li>
                    <!-- Advanced Reports - Custom financial reports -->
                    <li><a class="nav-link" href="<?= site_url('finance/advanced-reports') ?>">Advanced Reports</a></li>
                    <!-- Financial Forecasting - Future financial predictions -->
                    <li><a class="nav-link" href="<?= site_url('finance/forecasting') ?>">Financial Forecasting</a></li>
                </ul>
            </li>

            <!-- HR & PAYROLL -->
            <li class="dropdown <?= (in_array($last_url_segment, ['employee', 'new_employee', 'employee_attendance', 'employee_payrol', 'payroll', 'departments', 'recruitment'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="user-check"></i>
                    <span>HR & Payroll</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- Employee Management - Staff records -->
                    <li><a class="nav-link" href="<?= site_url('employee') ?>">Employee Management</a></li>
                    <!-- Attendance - Time and attendance tracking -->
                    <li><a class="nav-link" href="<?= site_url('employee_attendance') ?>">Attendance</a></li>
                    <!-- Payroll - Salary processing -->
                    <li><a class="nav-link" href="<?= site_url('employee_payroll') ?>">Payroll</a></li>
                    <!-- Departments - Organizational structure -->
                    <li><a class="nav-link" href="<?= site_url('hr/departments') ?>">Departments</a></li>
                    <!-- Leave Management - Vacation and leave tracking -->
                    <li><a class="nav-link" href="<?= site_url('hr/leave') ?>">Leave Management</a></li>
                    <!-- Recruitment - Hiring process management -->
                    <li><a class="nav-link" href="<?= site_url('hr/recruitment') ?>">Recruitment</a></li>
                    <!-- Performance - Employee performance reviews -->
                    <li><a class="nav-link" href="<?= site_url('hr/performance') ?>">Performance</a></li>
                    <!-- HR Analytics - Workforce analytics -->
                    <li><a class="nav-link" href="<?= site_url('hr/analytics') ?>">HR Analytics</a></li>
                    <!-- Employee Self-Service - Staff self-service portal -->
                    <li><a class="nav-link" href="<?= site_url('hr/self-service') ?>">Employee Self-Service</a></li>
                </ul>
            </li>

            <!-- ==================== SPECIALIZED MODULES ==================== -->
            <li class="menu-header">Specialized Modules</li>

            <!-- POS SYSTEM -->
          <!-- POS SYSTEM -->
<li class="dropdown <?= (in_array($last_url_segment, ['pos', 'pos-transactions', 'pos-sessions'])) ? 'active' : '' ?>">
    <a href="#" class="menu-toggle nav-link has-dropdown">
        <i data-feather="shopping-cart"></i>
        <span>POS System</span>
    </a>
    <ul class="dropdown-menu">
        <!-- POS Terminal - Main point of sale interface -->
        <li><a class="nav-link" href="<?= site_url('pos') ?>">POS Terminal</a></li>
        
        <!-- POS Sessions - Sales session management -->
        <li><a class="nav-link" href="<?= site_url('pos/sessions') ?>">POS Sessions</a></li>
        
        <!-- POS Transactions - Sales transaction history -->
        <li><a class="nav-link" href="<?= site_url('pos/transactions') ?>">POS Transactions</a></li>
        
        <!-- EIMS Compliance - Ethiopian tax compliance -->
        <li><a class="nav-link" href="<?= site_url('pos/eims') ?>">EIMS Compliance</a></li>
    </ul>
</li>

            <!-- MANUFACTURING -->
            <li class="dropdown <?= (in_array($last_url_segment, ['manufacturing', 'production', 'bom', 'quality-control'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="settings"></i>
                    <span>Manufacturing</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- Production Dashboard - Manufacturing overview -->
                    <li><a class="nav-link" href="<?= site_url('manufacturing/dashboard') ?>">Production Dashboard</a></li>
                    <!-- Bill of Materials - Product component lists -->
                    <li><a class="nav-link" href="<?= site_url('manufacturing/bom') ?>">Bill of Materials</a></li>
                    <!-- Production Orders - Manufacturing job orders -->
                    <li><a class="nav-link" href="<?= site_url('manufacturing/production-orders') ?>">Production Orders</a></li>
                    <!-- Production Planning - Schedule and resource planning -->
                    <li><a class="nav-link" href="<?= site_url('manufacturing/planning') ?>">Production Planning</a></li>
                    <!-- Quality Control - Quality assurance processes -->
                    <li><a class="nav-link" href="<?= site_url('manufacturing/quality-control') ?>">Quality Control</a></li>
                    <!-- Equipment Maintenance - Machine maintenance scheduling -->
                    <li><a class="nav-link" href="<?= site_url('manufacturing/maintenance') ?>">Equipment Maintenance</a></li>
                    <!-- Production Costing - Cost calculation and analysis -->
                    <li><a class="nav-link" href="<?= site_url('manufacturing/costing') ?>">Production Costing</a></li>
                </ul>
            </li>

            <!-- CRM -->
            <li class="dropdown <?= (in_array($last_url_segment, ['vehicle', 'customers', 'new_vehicle', 'leads', 'opportunities'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="users"></i>
                    <span>Customers & CRM</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- Customers - Customer database -->
                    <li><a class="nav-link" href="<?= site_url('customers') ?>">Customers</a></li>
                    <!-- Vehicles - Company vehicle management -->
                    <li><a class="nav-link" href="<?= site_url('vehicle') ?>">Vehicles</a></li>
                    <!-- New Vehicle - Add new vehicles -->
                    <li><a class="nav-link" href="<?= site_url('new_vehicle') ?>">New Vehicle</a></li>
                    <!-- Leads Management - Sales lead tracking -->
                    <li><a class="nav-link" href="<?= site_url('crm/leads') ?>">Leads Management</a></li>
                    <!-- Sales Opportunities - Potential sales tracking -->
                    <li><a class="nav-link" href="<?= site_url('crm/opportunities') ?>">Sales Opportunities</a></li>
                    <!-- Customer Interactions - Communication history -->
                    <li><a class="nav-link" href="<?= site_url('crm/interactions') ?>">Customer Interactions</a></li>
                    <!-- CRM Analytics - Customer relationship insights -->
                    <li><a class="nav-link" href="<?= site_url('crm/analytics') ?>">CRM Analytics</a></li>
                    <!-- CRM Automation - Automated customer processes -->
                    <li><a class="nav-link" href="<?= site_url('crm/automation') ?>">CRM Automation</a></li>
                </ul>
            </li>

            <!-- FLEET MANAGEMENT -->
            <li class="dropdown <?= (in_array($last_url_segment, ['fleet', 'vehicles', 'drivers', 'maintenance'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="truck"></i>
                    <span>Fleet Management</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="<?= site_url('fleet/dashboard') ?>">Fleet Dashboard</a></li>
                    <li><a class="nav-link" href="<?= site_url('fleet/vehicles') ?>">Vehicle Management</a></li>
                    <li><a class="nav-link" href="<?= site_url('fleet/operations') ?>">Operations Monitoring</a></li>
                    <li><a class="nav-link" href="<?= site_url('fleet/analytics') ?>">Fleet Analytics</a></li>
                    <li><a class="nav-link" href="<?= site_url('fleet/maintenance') ?>">Maintenance Scheduling</a></li>
                </ul>
            </li>

            <!-- ==================== TECHNOLOGY & ADVANCED FEATURES ==================== -->
            <li class="menu-header">Technology & Advanced Features</li>

            <!-- WEBSITE & E-COMMERCE -->
            <li class="dropdown <?= (in_array($last_url_segment, ['website', 'ecommerce', 'online-store', 'cms'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="shopping-cart"></i>
                    <span>Website & E-commerce</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- Website Dashboard - Web presence overview -->
                    <li><a class="nav-link" href="<?= site_url('website/dashboard') ?>">Website Dashboard</a></li>
                    <!-- Website Builder - Drag-and-drop website creation -->
                    <li><a class="nav-link" href="<?= site_url('website/builder') ?>">Website Builder</a></li>
                    <!-- Online Products - E-commerce product catalog -->
                    <li><a class="nav-link" href="<?= site_url('ecommerce/products') ?>">Online Products</a></li>
                    <!-- Online Orders - E-commerce order management -->
                    <li><a class="nav-link" href="<?= site_url('ecommerce/orders') ?>">Online Orders</a></li>
                    <!-- Online Customers - E-commerce customer management -->
                    <li><a class="nav-link" href="<?= site_url('ecommerce/customers') ?>">Online Customers</a></li>
                    <!-- Payment Gateways - Payment processor integration -->
                    <li><a class="nav-link" href="<?= site_url('ecommerce/payments') ?>">Payment Gateways</a></li>
                    <!-- SEO & Analytics - Search optimization and tracking -->
                    <li><a class="nav-link" href="<?= site_url('website/seo') ?>">SEO & Analytics</a></li>
                </ul>
            </li>

            <!-- AI & ANALYTICS -->
            <li class="dropdown <?= (in_array($last_url_segment, ['ai', 'analytics', 'predictions', 'machine-learning'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="cpu"></i>
                    <span>AI & Analytics</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- AI Dashboard - Main overview page -->
                    <li><a class="nav-link" href="<?= site_url('ai/dashboard') ?>">AI Dashboard</a></li>
                    <!-- Predictive Analytics - Advanced data analysis -->
                    <li><a class="nav-link" href="<?= site_url('ai/predictive-analytics') ?>">Predictive Analytics</a></li>
                    <!-- Demand Forecasting - Sales and inventory predictions -->
                    <li><a class="nav-link" href="<?= site_url('ai/demand-forecasting') ?>">Demand Forecasting</a></li>
                    <!-- Document AI - Automated document processing -->
                    <li><a class="nav-link" href="<?= site_url('ai/document-processing') ?>">Document AI</a></li>
                    <!-- AI Chatbot - Customer service automation -->
                    <li><a class="nav-link" href="<?= site_url('ai/chatbot') ?>">AI Chatbot</a></li>
                    <!-- Smart Recommendations - Product/service suggestions -->
                    <li><a class="nav-link" href="<?= site_url('ai/recommendations') ?>">Smart Recommendations</a></li>
                    <!-- AI Insights - Generated reports and insights -->
                    <li><a class="nav-link" href="<?= site_url('ai/reports') ?>">AI Insights</a></li>
                </ul>
            </li>

            <!-- ==================== ADDITIONAL MODULES ==================== -->
            <li class="menu-header">Additional Modules</li>

            <!-- PROJECT MANAGEMENT -->
            <li class="dropdown <?= (in_array($last_url_segment, ['projects', 'tasks', 'timesheets', 'gantt'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="clipboard"></i>
                    <span>Project Management</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- Projects Dashboard - Project overview -->
                    <li><a class="nav-link" href="<?= site_url('projects/dashboard') ?>">Projects Dashboard</a></li>
                    <!-- All Projects - Complete project listing -->
                    <li><a class="nav-link" href="<?= site_url('projects/all') ?>">All Projects</a></li>
                    <!-- Task Management - Individual task tracking -->
                    <li><a class="nav-link" href="<?= site_url('projects/tasks') ?>">Task Management</a></li>
                    <!-- Timesheets - Employee time tracking -->
                    <li><a class="nav-link" href="<?= site_url('projects/timesheets') ?>">Timesheets</a></li>
                    <!-- Gantt Charts - Visual project timelines -->
                    <li><a class="nav-link" href="<?= site_url('projects/gantt') ?>">Gantt Charts</a></li>
                    <!-- Resource Allocation - Team member assignment -->
                    <li><a class="nav-link" href="<?= site_url('projects/resources') ?>">Resource Allocation</a></li>
                    <!-- Project Reports - Performance and progress reports -->
                    <li><a class="nav-link" href="<?= site_url('projects/reports') ?>">Project Reports</a></li>
                </ul>
            </li>

            <!-- DOCUMENT MANAGEMENT -->
            <li class="dropdown <?= (in_array($last_url_segment, ['documents', 'files', 'templates', 'workflow'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="folder"></i>
                    <span>Document Management</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- Document Center - Main document repository -->
                    <li><a class="nav-link" href="<?= site_url('documents/dashboard') ?>">Document Center</a></li>
                    <!-- File Management - Document upload/download -->
                    <li><a class="nav-link" href="<?= site_url('documents/files') ?>">File Management</a></li>
                    <!-- Document Templates - Pre-designed document formats -->
                    <li><a class="nav-link" href="<?= site_url('documents/templates') ?>">Document Templates</a></li>
                    <!-- Workflow Automation - Document approval processes -->
                    <li><a class="nav-link" href="<?= site_url('documents/workflow') ?>">Workflow Automation</a></li>
                    <!-- Version Control - Document revision history -->
                    <li><a class="nav-link" href="<?= site_url('documents/version-control') ?>">Version Control</a></li>
                    <!-- Document Sharing - Collaboration and sharing features -->
                    <li><a class="nav-link" href="<?= site_url('documents/sharing') ?>">Document Sharing</a></li>
                </ul>
            </li>

            <!-- E-LEARNING -->
            <li class="dropdown <?= (in_array($last_url_segment, ['elearning', 'courses', 'training', 'certifications'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="book-open"></i>
                    <span>E-Learning</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- Learning Dashboard - Training overview -->
                    <li><a class="nav-link" href="<?= site_url('elearning/dashboard') ?>">Learning Dashboard</a></li>
                    <!-- Course Management - Create and manage courses -->
                    <li><a class="nav-link" href="<?= site_url('elearning/courses') ?>">Course Management</a></li>
                    <!-- Student Management - Learner profiles and progress -->
                    <li><a class="nav-link" href="<?= site_url('elearning/students') ?>">Student Management</a></li>
                    <!-- Assessments & Quizzes - Tests and evaluations -->
                    <li><a class="nav-link" href="<?= site_url('elearning/assessments') ?>">Assessments & Quizzes</a></li>
                    <!-- Certifications - Certificate generation and tracking -->
                    <li><a class="nav-link" href="<?= site_url('elearning/certifications') ?>">Certifications</a></li>
                    <!-- Training Reports - Learning analytics and reports -->
                    <li><a class="nav-link" href="<?= site_url('elearning/reports') ?>">Training Reports</a></li>
                </ul>
            </li>

            <!-- MARKETING AUTOMATION -->
            <li class="dropdown <?= (in_array($last_url_segment, ['marketing', 'campaigns', 'email', 'automation'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="mail"></i>
                    <span>Marketing Automation</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- Marketing Dashboard - Campaign overview -->
                    <li><a class="nav-link" href="<?= site_url('marketing/dashboard') ?>">Marketing Dashboard</a></li>
                    <!-- Campaign Management - Marketing campaign creation -->
                    <li><a class="nav-link" href="<?= site_url('marketing/campaigns') ?>">Campaign Management</a></li>
                    <!-- Email Marketing - Bulk email campaigns -->
                    <li><a class="nav-link" href="<?= site_url('marketing/email') ?>">Email Marketing</a></li>
                    <!-- SMS Marketing - Text message campaigns -->
                    <li><a class="nav-link" href="<?= site_url('marketing/sms') ?>">SMS Marketing</a></li>
                    <!-- Audience Segmentation - Customer grouping -->
                    <li><a class="nav-link" href="<?= site_url('marketing/segmentation') ?>">Audience Segmentation</a></li>
                    <!-- Campaign Analytics - Performance measurement -->
                    <li><a class="nav-link" href="<?= site_url('marketing/analytics') ?>">Campaign Analytics</a></li>
                </ul>
            </li>

            <!-- ORDER MANAGEMENT -->
            <li class="dropdown <?= (in_array($last_url_segment, ['order', 'product', 'service', 'quotations'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="activity"></i>
                    <span>Order Management</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- Order Dashboard - Order overview -->
                    <li><a class="nav-link" href="<?= site_url('order/dashboard') ?>">Order Dashboard</a></li>
                    <!-- Product Management - Product catalog -->
                    <li><a class="nav-link" href="<?= site_url('product') ?>">Product Management</a></li>
                    <!-- Service Management - Service offerings -->
                    <li><a class="nav-link" href="<?= site_url('service') ?>">Service Management</a></li>
                    <!-- Quotations - Price quotes for customers -->
                    <li><a class="nav-link" href="<?= site_url('order/quotations') ?>">Quotations</a></li>
                    <!-- Invoicing - Bill generation -->
                    <li><a class="nav-link" href="<?= site_url('order/invoicing') ?>">Invoicing</a></li>
                    <!-- Order Automation - Automated order processing -->
                    <li><a class="nav-link" href="<?= site_url('order/automation') ?>">Order Automation</a></li>
                    <!-- Order Analytics - Sales order analysis -->
                    <li><a class="nav-link" href="<?= site_url('order/analytics') ?>">Order Analytics</a></li>
                </ul>
            </li>

            <!-- PURCHASE MANAGEMENT -->
            <li class="dropdown <?= (in_array($last_url_segment, ['purchase', 'procurement', 'suppliers', 'purchase-orders'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="shopping-cart"></i>
                    <span>Purchase Management</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- Purchase Dashboard - Procurement overview -->
                    <li><a class="nav-link" href="<?= site_url('purchase') ?>">Purchase Dashboard</a></li>
                    <!-- Purchase Orders - Buying order management -->
                    <li><a class="nav-link" href="<?= site_url('purchase/orders') ?>">Purchase Orders</a></li>
                    <!-- Supplier Management - Vendor relationships -->
                    <li><a class="nav-link" href="<?= site_url('purchase/suppliers') ?>">Supplier Management</a></li>
                    <!-- Purchase Requisitions - Internal purchase requests -->
                    <li><a class="nav-link" href="<?= site_url('purchase/requisitions') ?>">Purchase Requisitions</a></li>
                    <!-- Procurement Analytics - Buying pattern analysis -->
                    <li><a class="nav-link" href="<?= site_url('purchase/analytics') ?>">Procurement Analytics</a></li>
                    <!-- Automated Procurement - Automated purchasing -->
                    <li><a class="nav-link" href="<?= site_url('purchase/automation') ?>">Automated Procurement</a></li>
                </ul>
            </li>

            <!-- ==================== SYSTEM ADMINISTRATION ==================== -->
            <li class="menu-header">System Administration</li>

            <!-- REPORTS & ANALYTICS -->
            <li class="dropdown <?= (in_array($last_url_segment, ['report', 'all_order_info', 'expiration_reminder', 'financial', 'sales', 'inventory-reports'])) ? 'active' : '' ?>">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="bar-chart-2"></i>
                    <span>Reports & Analytics</span>
                </a>
                <ul class="dropdown-menu">
                    <!-- All Order Info - Complete order reports -->
                    <li><a class="nav-link" href="<?= site_url('all_order_info') ?>">All Order Info</a></li>
                    <!-- Expiration Reminder - Product expiry alerts -->
                    <li><a class="nav-link" href="<?= site_url('expiration_reminder') ?>">Expiration Reminder</a></li>
                    <!-- Other Report - Miscellaneous reports -->
                    <li><a class="nav-link" href="<?= site_url('check') ?>">Other Report</a></li>
                    <!-- Financial Reports - Accounting reports -->
                    <li><a class="nav-link" href="<?= site_url('reports/financial') ?>">Financial Reports</a></li>
                    <!-- Sales Analytics - Sales performance reports -->
                    <li><a class="nav-link" href="<?= site_url('reports/sales') ?>">Sales Analytics</a></li>
                    <!-- Inventory Reports - Stock level reports -->
                    <li><a class="nav-link" href="<?= site_url('reports/inventory') ?>">Inventory Reports</a></li>
                    <!-- HR Reports - Human resources reports -->
                    <li><a class="nav-link" href="<?= site_url('reports/hr') ?>">HR Reports</a></li>
                    <!-- Business Analytics - Overall business insights -->
                    <li><a class="nav-link" href="<?= site_url('analytics/dashboard') ?>">Business Analytics</a></li>
                    <!-- Custom Reports - User-defined reports -->
                    <li><a class="nav-link" href="<?= site_url('reports/custom') ?>">Custom Reports</a></li>
                    <!-- Real-time Dashboards - Live data visualization -->
                    <li><a class="nav-link" href="<?= site_url('reports/real-time') ?>">Real-time Dashboards</a></li>
                </ul>
            </li>

            <!-- SYSTEM SETTINGS -->
            <li class="dropdown <?= (in_array($last_url_segment, ['setting', 'inventory_type', 'general_setting', 'vehicle_brand', 'branch', 'service'])) ? 'active' : '' ?>">
                <a href="<?= site_url('setting') ?>" class="nav-link">
                    <i data-feather="settings"></i>
                    <span>System Settings</span>
                </a>
            </li>

        </ul>
    </aside>
</div>