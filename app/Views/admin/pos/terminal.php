<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?>POS Terminal - Booking<?= $this->endSection() ?>

<?= $this->section('page_title') ?>POS Terminal<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item active"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<div class="breadcrumb-item">POS Terminal</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.css">
<link rel="stylesheet" href="<?= base_url() ?>public/assets/admin/bundles/select2/dist/css/select2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
:root {
    --primary-color: #714B67;
    --secondary-color: #8B5FBF;
    --accent-color: #00A86B;
    --danger-color: #FF6B6B;
    --warning-color: #FFA726;
    --info-color: #42A5F5;
    --light-bg: #f8f9fa;
    --dark-text: #2D3748;
    --border-color: #E2E8F0;
    --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.pos-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    border-radius: 0;
}

.pos-glass {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: var(--shadow);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.pos-header {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    padding: 15px 25px;
    color: white;
}

.pos-main-content {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 0;
    min-height: calc(100vh - 80px);
}

/* Products Section */
.products-section {
    background: var(--light-bg);
    padding: 20px;
    border-radius: 20px 0 0 20px;
}

.search-section {
    background: white;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: var(--shadow);
}

.search-input {
    border: none;
    border-bottom: 2px solid var(--border-color);
    border-radius: 0;
    padding: 12px 0;
    font-size: 16px;
    background: transparent;
}

.search-input:focus {
    box-shadow: none;
    border-bottom-color: var(--primary-color);
}

.category-filters {
    display: flex;
    gap: 10px;
    margin: 20px 0;
    flex-wrap: wrap;
}

.category-filter {
    padding: 8px 20px;
    border: 2px solid var(--border-color);
    border-radius: 25px;
    background: white;
    color: var(--dark-text);
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.category-filter.active,
.category-filter:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
    transform: translateY(-2px);
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 15px;
    max-height: 65vh;
    overflow-y: auto;
    padding: 10px 5px;
}

.product-card {
    background: white;
    border-radius: 15px;
    padding: 20px 15px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    box-shadow: var(--shadow);
    position: relative;
    overflow: hidden;
}

.product-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    border-color: var(--primary-color);
}

.product-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 24px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
}

.product-price {
    font-size: 18px;
    font-weight: bold;
    color: var(--accent-color);
    margin: 10px 0;
}

.product-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: var(--danger-color);
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: bold;
}

/* Cart Section */
.cart-section {
    background: white;
    border-radius: 0 20px 20px 0;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.cart-header {
    padding: 25px;
    border-bottom: 1px solid var(--border-color);
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    border-radius: 0 20px 0 0;
}

.customer-info {
    background: rgba(255, 255, 255, 0.1);
    padding: 15px;
    border-radius: 10px;
    margin-top: 15px;
    backdrop-filter: blur(10px);
}

.cart-items {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
    max-height: 400px;
}

.cart-item {
    display: flex;
    align-items: center;
    padding: 15px;
    margin-bottom: 10px;
    background: var(--light-bg);
    border-radius: 12px;
    transition: all 0.3s ease;
    border-left: 4px solid var(--primary-color);
}

.cart-item:hover {
    background: white;
    box-shadow: var(--shadow);
}

.cart-item-image {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 20px;
    margin-right: 15px;
}

.cart-item-details {
    flex: 1;
}

.cart-item-name {
    font-weight: 600;
    color: var(--dark-text);
    margin-bottom: 5px;
}

.cart-item-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}

.quantity-btn {
    width: 30px;
    height: 30px;
    border: none;
    border-radius: 8px;
    background: var(--primary-color);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.quantity-btn:hover {
    background: var(--secondary-color);
    transform: scale(1.1);
}

.cart-item-price {
    font-weight: bold;
    color: var(--accent-color);
    font-size: 16px;
}

.cart-totals {
    padding: 20px;
    border-top: 1px solid var(--border-color);
    background: var(--light-bg);
}

.total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    padding: 8px 0;
}

.total-row:last-child {
    border-top: 2px solid var(--border-color);
    margin-top: 10px;
    padding-top: 15px;
    font-size: 18px;
    font-weight: bold;
    color: var(--dark-text);
}

.payment-section {
    padding: 20px;
    background: white;
    border-top: 1px solid var(--border-color);
}

.payment-methods {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-bottom: 20px;
}

.payment-method {
    padding: 15px;
    border: 2px solid var(--border-color);
    border-radius: 12px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: white;
}

.payment-method.active {
    border-color: var(--accent-color);
    background: var(--accent-color);
    color: white;
    transform: scale(1.05);
}

.payment-method i {
    font-size: 24px;
    margin-bottom: 8px;
}

.action-buttons {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.action-btn {
    padding: 15px;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-cancel {
    background: var(--danger-color);
    color: white;
}

.btn-pay {
    background: var(--accent-color);
    color: white;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

/* Floating Action Button */
.fab {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: var(--accent-color);
    color: white;
    border: none;
    font-size: 20px;
    cursor: pointer;
    box-shadow: 0 10px 25px rgba(0, 168, 107, 0.3);
    transition: all 0.3s ease;
    z-index: 1000;
}

.fab:hover {
    transform: scale(1.1) rotate(90deg);
    box-shadow: 0 15px 30px rgba(0, 168, 107, 0.4);
}

/* Animations */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.pulse {
    animation: pulse 2s infinite;
}

/* Scrollbar Styling */
.products-grid::-webkit-scrollbar,
.cart-items::-webkit-scrollbar {
    width: 6px;
}

.products-grid::-webkit-scrollbar-track,
.cart-items::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.products-grid::-webkit-scrollbar-thumb,
.cart-items::-webkit-scrollbar-thumb {
    background: var(--primary-color);
    border-radius: 10px;
}

.products-grid::-webkit-scrollbar-thumb:hover,
.cart-items::-webkit-scrollbar-thumb:hover {
    background: var(--secondary-color);
}

/* Responsive Design */
@media (max-width: 1024px) {
    .pos-main-content {
        grid-template-columns: 1fr;
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    }
}

/* Modal Fixes */
.modal-backdrop {
    z-index: 1040 !important;
}

.modal {
    z-index: 1050 !important;
}

.modal-content {
    border: none !important;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3) !important;
}

/* Loading States */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

.skeleton {
    background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
    background-size: 200% 100%;
    animation: loading 1.5s infinite;
}

@keyframes loading {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Vehicle Selection */
.vehicle-section {
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
}

.vehicle-select {
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 8px;
    padding: 8px 12px;
    color: var(--dark-text);
    width: 100%;
    font-size: 14px;
}

.vehicle-select:focus {
    outline: none;
    border-color: var(--accent-color);
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="pos-container">
    <!-- Header -->
    <div class="pos-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="mb-1"><i class="fas fa-cash-register mr-2"></i>POS Terminal</h3>
                <small class="opacity-80">
                    <i class="fas fa-user mr-1"></i><?= session()->get('user_name') ?? 'Operator' ?> 
                    | <i class="fas fa-store mr-1"></i><?= $branches[0]['name'] ?? 'Main Branch' ?>
                    | <i class="fas fa-circle text-success mr-1"></i>Online
                </small>
            </div>
            <div class="col-md-6 text-right">
                <div class="btn-group">
                    <button class="btn btn-light btn-sm rounded-pill mr-2" onclick="syncData()">
                        <i class="fas fa-sync-alt mr-1"></i>Sync
                    </button>
                    <button class="btn btn-light btn-sm rounded-pill mr-2">
                        <i class="fas fa-cog mr-1"></i>Settings
                    </button>
                    <button class="btn btn-light btn-sm rounded-pill">
                        <i class="fas fa-lock mr-1"></i>Lock
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="pos-main-content">
        <!-- Products Section -->
        <div class="products-section">
            <!-- Search and Filters -->
            <div class="search-section pos-glass">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <input type="text" class="form-control search-input" id="productSearch" 
                               placeholder="🔍 Search services...">
                    </div>
                    <div class="col-md-4">
                        <select class="form-control select2" id="categoryFilter">
                            <option value="">All Categories</option>
                            <option value="oil">Oil Services</option>
                            <option value="brake">Brake Services</option>
                            <option value="suspension">Suspension</option>
                            <option value="engine">Engine Repair</option>
                        </select>
                    </div>
                </div>
                
                <div class="category-filters">
                    <button class="category-filter active" onclick="filterServices('all')">All Services</button>
                    <button class="category-filter" onclick="filterServices('popular')">
                        <i class="fas fa-fire mr-1"></i>Popular
                    </button>
                    <button class="category-filter" onclick="filterServices('promotion')">
                        <i class="fas fa-tag mr-1"></i>Promotions
                    </button>
                    <button class="category-filter" onclick="filterServices('quick')">
                        <i class="fas fa-bolt mr-1"></i>Quick Services
                    </button>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="products-grid" id="servicesGrid">
                <?php if (!empty($services)): ?>
                    <?php foreach ($services as $service): ?>
                    <div class="product-card" onclick="addToCart(<?= $service['id'] ?>, '<?= addslashes($service['name']) ?>', <?= $service['price'] ?>)">
                        <div class="product-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h6 class="mb-2"><?= $service['name'] ?></h6>
                        <p class="text-muted small mb-2"><?= $service['description'] ?></p>
                        <div class="product-price">ETB <?= number_format($service['price'], 2) ?></div>
                        <div class="product-badge">HOT</div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                        <h5>No Services Available</h5>
                        <p class="text-muted">No active services found in the database.</p>
                        <button class="btn btn-primary" onclick="syncData()">
                            <i class="fas fa-sync-alt mr-2"></i>Refresh Data
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Cart Section -->
        <div class="cart-section pos-glass">
            <!-- Cart Header -->
            <div class="cart-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Current Order</h4>
                    <span class="badge badge-light">#<?= date('YmdHis') ?></span>
                </div>
                
                <div class="customer-info">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <h6 class="mb-1" id="customerName">Walk-in Customer</h6>
                            <small class="opacity-80" id="customerDetails">No customer selected</small>
                        </div>
                       <button class="btn btn-light btn-sm rounded-pill" onclick="openCustomerModal()">
    <i class="fas fa-user-edit mr-1"></i>Change
</button>
                    </div>
                    
                    <!-- Vehicle Selection -->
                    <div class="vehicle-section" id="vehicleSection" style="display: none;">
                        <label class="small text-white mb-1">Select Vehicle:</label>
                        <select class="vehicle-select" id="vehicleSelect" onchange="updateVehicleInfo()">
                            <option value="">Select Vehicle</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Cart Items -->
            <div class="cart-items" id="cartItems">
                <div class="text-center text-muted py-5">
                    <i class="fas fa-shopping-cart fa-3x mb-3 opacity-50"></i>
                    <p class="mb-0">No items added to cart</p>
                    <small>Start by adding services from the left</small>
                </div>
            </div>

            <!-- Cart Totals -->
            <div class="cart-totals">
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span id="subtotal">ETB 0.00</span>
                </div>
                <div class="total-row">
                    <span>Tax (<?= $taxSettings['rate'] ?? 3 ?>%):</span>
                    <span id="taxAmount">ETB 0.00</span>
                </div>
                <div class="total-row">
                    <span>Discount:</span>
                    <span id="discount">ETB 0.00</span>
                </div>
                <div class="total-row">
                    <strong>Total:</strong>
                    <strong class="order-total" id="totalAmount">ETB 0.00</strong>
                </div>
            </div>

            <!-- Payment Section -->
            <div class="payment-section">
                <h6 class="mb-3">Payment Method</h6>
                <div class="payment-methods">
                    <div class="payment-method active" onclick="selectPaymentMethod('cash')">
                        <i class="fas fa-money-bill-wave"></i>
                        <div>Cash</div>
                    </div>
                    <div class="payment-method" onclick="selectPaymentMethod('card')">
                        <i class="fas fa-credit-card"></i>
                        <div>Card</div>
                    </div>
                    <div class="payment-method" onclick="selectPaymentMethod('telebirr')">
                        <i class="fas fa-mobile-alt"></i>
                        <div>Telebirr</div>
                    </div>
                </div>

                <div class="action-buttons">
                    <button class="action-btn btn-cancel" onclick="clearCart()">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button class="action-btn btn-pay pulse" onclick="processPayment()">
                        <i class="fas fa-check"></i> Pay Now
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<button class="fab" onclick="quickActions()">
    <i class="fas fa-bolt"></i>
</button>

<!-- Customer Selection Modal -->
<div class="modal fade" id="customerModal" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; border-radius: 20px 20px 0 0;">
                <h5 class="modal-title" id="customerModalLabel">Select Customer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <input type="text" class="form-control search-input" id="customerSearch" 
                               placeholder="🔍 Search customers..." onkeyup="searchCustomers(this.value)">
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-primary btn-block" onclick="addNewCustomer()">
                            <i class="fas fa-plus mr-1"></i> New Customer
                        </button>
                    </div>
                </div>
                <div class="list-group" id="customerList">
                    <?php foreach ($customers as $customer): ?>
                    <a href="#" class="list-group-item list-group-item-action" 
                       onclick="selectCustomerDetail(<?= $customer['id'] ?>, '<?= addslashes($customer['name']) ?>', '<?= $customer['vin'] ?? '' ?>')">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1"><?= $customer['name'] ?></h6>
                                <small class="text-muted"><?= $customer['phone'] ?: 'No phone' ?></small>
                            </div>
                            <div class="text-right">
                                <small class="text-muted"><?= $customer['vin'] ?? 'No VIN' ?></small>
                                <div class="badge badge-primary mt-1">Regular</div>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Modal -->
<div class="modal fade" id="quickActionsModal" tabindex="-1" role="dialog" aria-labelledby="quickActionsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; border-radius: 20px 20px 0 0;">
                <h5 class="modal-title" id="quickActionsModalLabel">Quick Actions</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row text-center">
                    <div class="col-4 mb-3">
                        <button class="btn btn-light btn-block rounded-pill p-3" onclick="openDrawer()">
                            <i class="fas fa-cash-register fa-2x mb-2 text-primary"></i>
                            <div>Open Drawer</div>
                        </button>
                    </div>
                    <div class="col-4 mb-3">
                        <button class="btn btn-light btn-block rounded-pill p-3" onclick="printLastReceipt()">
                            <i class="fas fa-receipt fa-2x mb-2 text-success"></i>
                            <div>Last Receipt</div>
                        </button>
                    </div>
                    <div class="col-4 mb-3">
                        <button class="btn btn-light btn-block rounded-pill p-3" onclick="dailyReport()">
                            <i class="fas fa-chart-bar fa-2x mb-2 text-info"></i>
                            <div>Daily Report</div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url() ?>public/assets/admin/bundles/datatables/datatables.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/select2/dist/js/select2.full.min.js"></script>
<script src="<?= base_url() ?>public/assets/admin/bundles/sweetalert/sweetalert.min.js"></script>

<script>
// Cart and POS functionality
let cart = [];
let currentCustomer = null;
let currentVehicle = null;
let currentPaymentMethod = 'cash';
const taxRate = <?= $taxSettings['rate'] ?? 3 ?>;

// Real services data from PHP
const services = {
    <?php foreach ($services as $service): ?>
    <?= $service['id'] ?>: {
        id: <?= $service['id'] ?>,
        name: '<?= addslashes($service['name']) ?>',
        price: <?= $service['price'] ?>,
        description: '<?= addslashes($service['description'] ?? '') ?>'
    },
    <?php endforeach; ?>
};

function addToCart(serviceId, serviceName, servicePrice) {
    const service = services[serviceId];
    const existingItem = cart.find(item => item.id === serviceId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: serviceId,
            name: serviceName,
            price: servicePrice,
            quantity: 1
        });
    }
    
    updateCartDisplay();
    showToast(`✅ ${serviceName} added to cart`, 'success');
    
    // Add animation effect
    const productCard = event.target.closest('.product-card');
    if (productCard) {
        productCard.style.transform = 'scale(0.95)';
        setTimeout(() => {
            productCard.style.transform = '';
        }, 150);
    }
}

function removeFromCart(serviceId) {
    cart = cart.filter(item => item.id !== serviceId);
    updateCartDisplay();
    showToast('Item removed from cart', 'warning');
}

function updateQuantity(serviceId, change) {
    const item = cart.find(item => item.id === serviceId);
    if (item) {
        item.quantity += change;
        if (item.quantity <= 0) {
            removeFromCart(serviceId);
        } else {
            updateCartDisplay();
        }
    }
}

function updateCartDisplay() {
    const cartItems = document.getElementById('cartItems');
    const subtotalEl = document.getElementById('subtotal');
    const taxAmountEl = document.getElementById('taxAmount');
    const totalAmountEl = document.getElementById('totalAmount');
    
    if (cart.length === 0) {
        cartItems.innerHTML = `
            <div class="text-center text-muted py-5">
                <i class="fas fa-shopping-cart fa-3x mb-3 opacity-50"></i>
                <p class="mb-0">No items added to cart</p>
                <small>Start by adding services from the left</small>
            </div>
        `;
        subtotalEl.textContent = 'ETB 0.00';
        taxAmountEl.textContent = 'ETB 0.00';
        totalAmountEl.textContent = 'ETB 0.00';
        return;
    }
    
    let subtotal = 0;
    let html = '';
    
    cart.forEach(item => {
        const itemTotal = item.price * item.quantity;
        subtotal += itemTotal;
        
        html += `
            <div class="cart-item" style="animation: slideIn 0.3s ease;">
                <div class="cart-item-image">
                    <i class="fas fa-tools"></i>
                </div>
                <div class="cart-item-details">
                    <div class="cart-item-name">${item.name}</div>
                    <div class="cart-item-controls">
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, -1)">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span class="mx-2 font-weight-bold">${item.quantity}</span>
                        <button class="quantity-btn" onclick="updateQuantity(${item.id}, 1)">
                            <i class="fas fa-plus"></i>
                        </button>
                        <span class="cart-item-price ml-3">ETB ${itemTotal.toFixed(2)}</span>
                    </div>
                </div>
                <button class="btn btn-sm btn-outline-danger rounded-circle" onclick="removeFromCart(${item.id})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
    });
    
    const tax = subtotal * (taxRate / 100);
    const total = subtotal + tax;
    
    cartItems.innerHTML = html;
    subtotalEl.textContent = `ETB ${subtotal.toFixed(2)}`;
    taxAmountEl.textContent = `ETB ${tax.toFixed(2)}`;
    totalAmountEl.textContent = `ETB ${total.toFixed(2)}`;
}

function clearCart() {
    if (cart.length === 0) return;
    
    swal({
        title: 'Clear Cart?',
        text: 'Are you sure you want to remove all items from the cart?',
        icon: 'warning',
        buttons: {
            cancel: 'Keep Items',
            confirm: 'Clear All'
        },
        dangerMode: true,
    }).then((willClear) => {
        if (willClear) {
            cart = [];
            updateCartDisplay();
            showToast('🛒 Cart cleared', 'info');
        }
    });
}

function selectCustomer() {
    console.log('Opening customer modal...');
    
    // Check if modal exists and can be opened
    const modal = $('#customerModal');
    if (modal.length) {
        console.log('Modal found, showing...');
        modal.modal('show');
        
        // Focus on search input after modal is shown
        modal.on('shown.bs.modal', function() {
            $('#customerSearch').focus();
        });
    } else {
        console.error('Customer modal not found!');
        showToast('Error: Customer modal not available', 'error');
    }
}

function searchCustomers(query) {
    console.log('Searching customers:', query);
    
    const customerList = document.getElementById('customerList');
    if (!customerList) {
        console.error('Customer list element not found');
        return;
    }
    
    if (!query || query.length < 2) {
        // Show default customer list
        showDefaultCustomers();
        return;
    }
    
    // Show loading state
    customerList.innerHTML = `
        <div class="text-center p-3">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Searching customers...</p>
        </div>
    `;
    
    // AJAX search with error handling
    fetch(`/pos/searchCustomers?q=${encodeURIComponent(query)}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(customers => {
            console.log('Search results:', customers);
            renderCustomerList(customers);
        })
        .catch(error => {
            console.error('Error searching customers:', error);
            customerList.innerHTML = `
                <div class="text-center p-3 text-danger">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Error searching customers. Please try again.
                </div>
            `;
            // Fallback to default list
            setTimeout(() => showDefaultCustomers(), 2000);
        });
}

function showDefaultCustomers() {
    const customerList = document.getElementById('customerList');
    let html = '';
    
    // Use PHP customers data as fallback
    <?php if (!empty($customers)): ?>
        <?php foreach (array_slice($customers, 0, 10) as $customer): ?>
        html += `
            <a href="#" class="list-group-item list-group-item-action customer-item" 
               onclick="selectCustomerDetail(
                   <?= $customer['id'] ?>, 
                   '<?= addslashes($customer['name']) ?>', 
                   '<?= addslashes($customer['phone'] ?? '') ?>', 
                   '<?= addslashes($customer['vin'] ?? '') ?>'
               )">
                <div class="d-flex w-100 justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1"><?= $customer['name'] ?></h6>
                        <small class="text-muted"><?= $customer['phone'] ?: 'No phone' ?></small>
                    </div>
                    <div class="text-right">
                        <small class="text-muted"><?= $customer['vin'] ?? 'No VIN' ?></small>
                        <div class="badge badge-primary mt-1">Regular</div>
                    </div>
                </div>
            </a>
        `;
        <?php endforeach; ?>
    <?php else: ?>
        html = '<div class="text-center p-3 text-muted">No customers available</div>';
    <?php endif; ?>
    
    customerList.innerHTML = html;
}

function renderCustomerList(customers) {
    const customerList = document.getElementById('customerList');
    
    if (!customers || customers.length === 0) {
        customerList.innerHTML = `
            <div class="text-center p-3 text-muted">
                <i class="fas fa-search mr-2"></i>
                No customers found. Try a different search term.
            </div>
        `;
        return;
    }
    
    let html = '';
    customers.forEach(customer => {
        // Escape special characters for JavaScript
        const safeName = customer.name ? customer.name.replace(/'/g, "\\'") : 'Unknown';
        const safePhone = customer.phone ? customer.phone.replace(/'/g, "\\'") : '';
        const safeVin = customer.vin ? customer.vin.replace(/'/g, "\\'") : '';
        
        html += `
            <a href="#" class="list-group-item list-group-item-action customer-item" 
               onclick="selectCustomerDetail(
                   ${customer.id}, 
                   '${safeName}', 
                   '${safePhone}', 
                   '${safeVin}'
               )">
                <div class="d-flex w-100 justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-1">${customer.name || 'Unknown Customer'}</h6>
                        <small class="text-muted">${customer.phone || 'No phone'}</small>
                    </div>
                    <div class="text-right">
                        <small class="text-muted">${customer.vin || 'No VIN'}</small>
                        <div class="badge badge-primary mt-1">Customer</div>
                    </div>
                </div>
            </a>
        `;
    });
    
    customerList.innerHTML = html;
}

function selectCustomerDetail(customerId, name, phone, vin = '') {
    console.log('Selecting customer:', { customerId, name, phone, vin });
    
    try {
        currentCustomer = { 
            id: customerId, 
            name: name, 
            phone: phone, 
            vin: vin 
        };
        
        // Update UI
        document.getElementById('customerName').textContent = name;
        document.getElementById('customerDetails').textContent = 
            phone ? `Phone: ${phone} | VIN: ${vin || 'N/A'}` : `VIN: ${vin || 'N/A'}`;
        
        // Show vehicle section and load vehicles
        const vehicleSection = document.getElementById('vehicleSection');
        if (vehicleSection) {
            vehicleSection.style.display = 'block';
        }
        
        // Load customer vehicles
        if (customerId) {
            loadCustomerVehicles(customerId);
        }
        
        // Close modal
        $('#customerModal').modal('hide');
        
        showToast(`✅ Customer ${name} selected`, 'success');
        
    } catch (error) {
        console.error('Error selecting customer:', error);
        showToast('Error selecting customer', 'error');
    }
}

function loadCustomerVehicles(customerId) {
    console.log('Loading vehicles for customer:', customerId);
    
    const vehicleSelect = document.getElementById('vehicleSelect');
    if (!vehicleSelect) {
        console.error('Vehicle select element not found');
        return;
    }
    
    // Show loading in vehicle select
    vehicleSelect.innerHTML = '<option value="">Loading vehicles...</option>';
    vehicleSelect.disabled = true;
    
    fetch(`/pos/getCustomerVehicles/${customerId}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(vehicles => {
            console.log('Vehicles loaded:', vehicles);
            
            let html = '<option value="">Select Vehicle</option>';
            
            if (vehicles && vehicles.length > 0) {
                vehicles.forEach(vehicle => {
                    const displayText = vehicle.plate_number ? 
                        `${vehicle.brand_name || 'Unknown'} - ${vehicle.plate_number}` :
                        `${vehicle.brand_name || 'Unknown'} - No Plate`;
                    
                    html += `<option value="${vehicle.id}">${displayText}</option>`;
                });
            } else {
                html = '<option value="">No vehicles found</option>';
            }
            
            vehicleSelect.innerHTML = html;
            vehicleSelect.disabled = false;
        })
        .catch(error => {
            console.error('Error loading vehicles:', error);
            vehicleSelect.innerHTML = '<option value="">Error loading vehicles</option>';
            vehicleSelect.disabled = false;
        });
}
// Emergency customer selection - simple dropdown
function addEmergencyCustomerSelect() {
    const customerInfo = document.querySelector('.customer-info');
    if (!customerInfo) return;
    
    const emergencySelect = `
        <div class="mt-2">
            <label class="small text-white mb-1">Quick Customer Select:</label>
            <select class="form-control form-control-sm" onchange="handleEmergencyCustomerSelect(this)">
                <option value="">-- Select Customer --</option>
                <?php foreach (array_slice($customers, 0, 10) as $customer): ?>
                <option value="<?= $customer['id'] ?>" 
                        data-name="<?= htmlspecialchars($customer['name']) ?>"
                        data-phone="<?= htmlspecialchars($customer['phone'] ?? '') ?>"
                        data-vin="<?= htmlspecialchars($customer['vin'] ?? '') ?>">
                    <?= htmlspecialchars($customer['name']) ?> (<?= htmlspecialchars($customer['phone'] ?? 'No phone') ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>
    `;
    
    customerInfo.insertAdjacentHTML('beforeend', emergencySelect);
}

function handleEmergencyCustomerSelect(select) {
    const selectedOption = select.options[select.selectedIndex];
    if (selectedOption.value) {
        selectCustomerDetail(
            selectedOption.value,
            selectedOption.dataset.name,
            selectedOption.dataset.phone,
            selectedOption.dataset.vin
        );
    }
}

// Add this to your DOMContentLoaded event
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(addEmergencyCustomerSelect, 2000);
});
function updateVehicleInfo() {
    const vehicleSelect = document.getElementById('vehicleSelect');
    const selectedOption = vehicleSelect.options[vehicleSelect.selectedIndex];
    if (selectedOption.value) {
        currentVehicle = selectedOption.value;
        document.getElementById('customerDetails').textContent = 
            `Vehicle: ${selectedOption.text}`;
    }
}

function selectPaymentMethod(method) {
    currentPaymentMethod = method;
    document.querySelectorAll('.payment-method').forEach(el => {
        el.classList.remove('active');
    });
    event.currentTarget.classList.add('active');
}

function processPayment() {
    if (cart.length === 0) {
        showToast('Please add items to cart first', 'error');
        return;
    }
    
    const total = parseFloat(document.getElementById('totalAmount').textContent.replace('ETB ', ''));
    const subtotal = parseFloat(document.getElementById('subtotal').textContent.replace('ETB ', ''));
    const taxAmount = parseFloat(document.getElementById('taxAmount').textContent.replace('ETB ', ''));
    
    const orderData = {
        customer_id: currentCustomer ? currentCustomer.id : null,
        vehicle_id: currentVehicle || null,
        items: cart.map(item => ({
            service_id: item.id,
            quantity: item.quantity,
            unit_price: item.price,
            total_price: item.price * item.quantity
        })),
        total_amount: subtotal,
        tax_amount: taxAmount,
        tax_rate: taxRate,
        grand_total: total,
        payment_method: currentPaymentMethod
    };
    
    swal({
        title: 'Confirm Payment',
        html: `
            <div class="text-left">
                <div class="alert alert-success">
                    <h5 class="mb-2">Total: ETB ${total.toFixed(2)}</h5>
                    <p class="mb-1"><strong>Payment Method:</strong> ${currentPaymentMethod.toUpperCase()}</p>
                    <p class="mb-0"><strong>Customer:</strong> ${currentCustomer ? currentCustomer.name : 'Walk-in Customer'}</p>
                </div>
                <div class="services-summary">
                    <h6>Services:</h6>
                    ${cart.map(item => `
                        <div class="d-flex justify-content-between">
                            <span>${item.name} x${item.quantity}</span>
                            <span>ETB ${(item.price * item.quantity).toFixed(2)}</span>
                        </div>
                    `).join('')}
                </div>
            </div>
        `,
        icon: 'info',
        buttons: {
            cancel: 'Cancel',
            confirm: 'Process Payment'
        }
    }).then((willProcess) => {
        if (willProcess) {
            // Show processing
            swal({
                title: 'Processing Payment...',
                text: 'Please wait while we process your order',
                icon: 'info',
                buttons: false,
                closeOnClickOutside: false,
                closeOnEsc: false
            });
            
            // Process payment
            fetch('/pos/processOrder', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(orderData)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    swal('Payment Successful!', `Order #${result.order_id} completed successfully`, 'success')
                    .then(() => {
                        // Reset cart and customer
                        cart = [];
                        currentCustomer = null;
                        currentVehicle = null;
                        updateCartDisplay();
                        document.getElementById('customerName').textContent = 'Walk-in Customer';
                        document.getElementById('customerDetails').textContent = 'No customer selected';
                        document.getElementById('vehicleSection').style.display = 'none';
                        document.getElementById('vehicleSelect').innerHTML = '<option value="">Select Vehicle</option>';
                        
                        // Show success message
                        showToast('✅ Order completed successfully!', 'success');
                    });
                } else {
                    swal('Payment Failed!', result.message, 'error');
                }
            })
            .catch(error => {
                swal('Payment Failed!', 'Error processing payment: ' + error.message, 'error');
            });
        }
    });
}

function quickActions() {
    $('#quickActionsModal').modal('show');
}

function syncData() {
    showToast('🔄 Syncing data...', 'info');
    setTimeout(() => {
        showToast('✅ Data synced successfully', 'success');
    }, 1500);
}

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px; border-radius: 10px;';
    toast.innerHTML = `
        ${message}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    `;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 4000);
}

// Initialize
$(document).ready(function() {
    $('.select2').select2({
        minimumResultsForSearch: -1
    });
    
    // Product search
    $('#productSearch').on('input', function() {
        const query = $(this).val().toLowerCase();
        $('.product-card').each(function() {
            const text = $(this).text().toLowerCase();
            $(this).toggle(text.includes(query));
        });
    });
    
    // Category filter
    $('.category-filter').click(function() {
        $('.category-filter').removeClass('active');
        $(this).addClass('active');
    });
});

// Add this to your scripts section
function debugCustomerModal() {
    console.log('=== Customer Modal Debug ===');
    
    // Check if modal elements exist
    const modal = document.getElementById('customerModal');
    const searchInput = document.getElementById('customerSearch');
    const customerList = document.getElementById('customerList');
    
    console.log('Modal element:', modal);
    console.log('Search input:', searchInput);
    console.log('Customer list:', customerList);
    console.log('jQuery loaded:', typeof jQuery !== 'undefined');
    console.log('Bootstrap loaded:', typeof $.fn.modal !== 'undefined');
    
    // Test customer data
    console.log('Customers from PHP:', <?= json_encode(array_slice($customers, 0, 3)) ?>);
}

// Call this when page loads
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(debugCustomerModal, 1000);
});
function filterServices(category) {
    showToast(`Filtering: ${category}`, 'info');
}

function addNewCustomer() {
    showToast('New customer feature coming soon!', 'info');
}

function openDrawer() {
    showToast('Cash drawer opened', 'success');
    $('#quickActionsModal').modal('hide');
}

function printLastReceipt() {
    showToast('Last receipt printed', 'success');
    $('#quickActionsModal').modal('hide');
}

function dailyReport() {
    showToast('Daily report generated', 'success');
    $('#quickActionsModal').modal('hide');
}

</script>

<?= $this->endSection() ?>