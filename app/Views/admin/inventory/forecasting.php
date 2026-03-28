<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.css">
<?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">Inventory</li>
        <li class="breadcrumb-item active">Demand Forecasting</li>
    </ol>
</nav>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>AI Demand Forecasting</h4>
                <div class="card-header-action">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#generateForecastModal">
                        <i class="fas fa-magic"></i> Generate Forecast
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Forecast Period</label>
                            <select class="form-control" id="forecastPeriod">
                                <option value="30">30 Days</option>
                                <option value="60">60 Days</option>
                                <option value="90" selected>90 Days</option>
                                <option value="180">6 Months</option>
                                <option value="365">1 Year</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Confidence Level</label>
                            <select class="form-control" id="confidenceLevel">
                                <option value="80">80% (Aggressive)</option>
                                <option value="90" selected>90% (Balanced)</option>
                                <option value="95">95% (Conservative)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Algorithm</label>
                            <select class="form-control" id="algorithm">
                                <option value="arima">ARIMA</option>
                                <option value="prophet" selected>Facebook Prophet</option>
                                <option value="lstm">LSTM Neural Network</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Seasonal Trends Chart -->
                <div class="card">
                    <div class="card-header">
                        <h5>Seasonal Demand Trends</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="seasonalChart" height="100"></canvas>
                    </div>
                </div>

                <!-- Product Forecasts -->
                <div class="row mt-4">
                    <?php foreach ($forecastData['products'] as $product): ?>
                    <div class="col-lg-6 col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5><?= $product['product_name'] ?></h5>
                                <span class="badge bg-info">Accuracy: <?= $product['accuracy'] ?>%</span>
                            </div>
                            <div class="card-body">
                                <canvas id="forecastChart<?= $product['product_name'] ?>" height="150"></canvas>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Generate Forecast Modal -->
<div class="modal fade" id="generateForecastModal" tabindex="-1" aria-labelledby="generateForecastModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="generateForecastModalLabel">Generate New Forecast</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="generateForecastForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Forecast Name</label>
                        <input type="text" class="form-control" name="forecast_name" placeholder="Q1 2024 Demand Forecast" required>
                    </div>
                    <div class="form-group">
                        <label>Timeframe</label>
                        <select class="form-control" name="timeframe" required>
                            <option value="30">30 Days</option>
                            <option value="60">60 Days</option>
                            <option value="90" selected>90 Days</option>
                            <option value="180">6 Months</option>
                            <option value="365">1 Year</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Include Products</label>
                        <select class="form-control" name="products" multiple>
                            <option value="all" selected>All Products</option>
                            <option value="software">Software Products</option>
                            <option value="hardware">Hardware Products</option>
                            <option value="services">Services</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="includeExternal" name="include_external">
                            <label class="custom-control-label" for="includeExternal">Include external factors (weather, events, etc.)</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Generate Forecast</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
<script>
$(document).ready(function() {
    // Seasonal Trends Chart
    const seasonalCtx = document.getElementById('seasonalChart').getContext('2d');
    const seasonalChart = new Chart(seasonalCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($forecastData['seasonalTrends']['labels']) ?>,
            datasets: [{
                label: 'Demand Trend',
                data: <?= json_encode($forecastData['seasonalTrends']['values']) ?>,
                borderColor: '#4e73df',
                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });

    // Generate individual product forecast charts
    <?php foreach ($forecastData['products'] as $product): ?>
    const ctx<?= str_replace(' ', '', $product['product_name']) ?> = document.getElementById('forecastChart<?= $product['product_name'] ?>').getContext('2d');
    const chart<?= str_replace(' ', '', $product['product_name']) ?> = new Chart(ctx<?= str_replace(' ', '', $product['product_name']) ?>, {
        type: 'line',
        data: {
            labels: ['Month 1', 'Month 2', 'Month 3', 'Month 4', 'Month 5', 'Month 6', 'Month 7', 'Month 8', 'Month 9', 'Month 10', 'Month 11'],
            datasets: [{
                label: 'Historical Sales',
                data: <?= json_encode($product['historical_sales']) ?>,
                borderColor: '#1cc88a',
                backgroundColor: 'transparent',
                borderDash: [5, 5]
            }, {
                label: 'Predicted Sales',
                data: [<?= implode(',', array_fill(0, 6 - count($product['historical_sales']), 'null')) ?>, ...<?= json_encode($product['predicted_sales']) ?>],
                borderColor: '#e74a3b',
                backgroundColor: 'transparent',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });
    <?php endforeach; ?>

    // Generate forecast form submission
    $('#generateForecastForm').submit(function(e) {
        e.preventDefault();
        const formData = $(this).serialize();
        
        $.ajax({
            url: '<?= site_url('inventory/forecasting/generate') ?>',
            type: 'POST',
            data: formData,
            beforeSend: function() {
                $('#generateForecastModal').modal('hide');
                showLoading('Generating forecast... This may take a few minutes.');
            },
            success: function(response) {
                hideLoading();
                if (response.success) {
                    showToast('success', 'Forecast generated successfully!');
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    showToast('error', 'Error generating forecast: ' + response.message);
                }
            },
            error: function() {
                hideLoading();
                showToast('error', 'Error occurred while generating forecast');
            }
        });
    });

    function showLoading(message) {
        $('body').append(`
            <div class="loading-overlay">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
                <p>${message}</p>
            </div>
        `);
    }

    function hideLoading() {
        $('.loading-overlay').remove();
    }

    function showToast(type, message) {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999;';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 5000);
    }
});
</script>

<style>
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    color: white;
}
</style>
<?= $this->endSection() ?>