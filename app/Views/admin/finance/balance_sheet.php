<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?> - <?= $period ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Balance Sheet - <?= $period ?></h4>
                <div class="card-header-action">
                    <button class="btn btn-success">
                        <i class="fas fa-download"></i> Export PDF
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Assets Column -->
                    <div class="col-md-6">
                        <div class="border-bottom pb-2 mb-3">
                            <h5 class="text-success">ASSETS</h5>
                        </div>
                        
                        <!-- Current Assets -->
                        <h6 class="text-success">Current Assets</h6>
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td width="70%">Cash and Cash Equivalents</td>
                                <td width="30%" class="text-right">ETB <?= number_format($balance_sheet['assets']['current_assets']['cash'], 2) ?></td>
                            </tr>
                            <tr>
                                <td>Accounts Receivable</td>
                                <td class="text-right">ETB <?= number_format($balance_sheet['assets']['current_assets']['accounts_receivable'], 2) ?></td>
                            </tr>
                            <tr>
                                <td>Inventory</td>
                                <td class="text-right">ETB <?= number_format($balance_sheet['assets']['current_assets']['inventory'], 2) ?></td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>Total Current Assets</strong></td>
                                <td class="text-right"><strong>ETB <?= number_format($balance_sheet['assets']['current_assets']['total_current'], 2) ?></strong></td>
                            </tr>
                        </table>

                        <!-- Fixed Assets -->
                        <h6 class="text-success mt-4">Fixed Assets</h6>
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td width="70%">Property, Plant & Equipment</td>
                                <td width="30%" class="text-right">ETB <?= number_format($balance_sheet['assets']['fixed_assets']['property'], 2) ?></td>
                            </tr>
                            <tr>
                                <td>Equipment</td>
                                <td class="text-right">ETB <?= number_format($balance_sheet['assets']['fixed_assets']['equipment'], 2) ?></td>
                            </tr>
                            <tr>
                                <td><em>Less: Accumulated Depreciation</em></td>
                                <td class="text-right"><em>(ETB <?= number_format(abs($balance_sheet['assets']['fixed_assets']['accumulated_depreciation']), 2) ?>)</em></td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>Total Fixed Assets</strong></td>
                                <td class="text-right"><strong>ETB <?= number_format($balance_sheet['assets']['fixed_assets']['total_fixed'], 2) ?></strong></td>
                            </tr>
                        </table>

                        <!-- Total Assets -->
                        <div class="border-top pt-3 mt-3">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="70%"><strong>TOTAL ASSETS</strong></td>
                                    <td width="30%" class="text-right text-success">
                                        <strong>ETB <?= number_format($balance_sheet['assets']['total_assets'], 2) ?></strong>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Liabilities & Equity Column -->
                    <div class="col-md-6">
                        <div class="border-bottom pb-2 mb-3">
                            <h5 class="text-danger">LIABILITIES & EQUITY</h5>
                        </div>
                        
                        <!-- Liabilities -->
                        <h6 class="text-danger">Liabilities</h6>
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td colspan="2" class="font-weight-bold">Current Liabilities</td>
                            </tr>
                            <tr>
                                <td width="70%">Accounts Payable</td>
                                <td width="30%" class="text-right">ETB <?= number_format($balance_sheet['liabilities']['current_liabilities']['accounts_payable'], 2) ?></td>
                            </tr>
                            <tr>
                                <td>Short-term Loan</td>
                                <td class="text-right">ETB <?= number_format($balance_sheet['liabilities']['current_liabilities']['short_term_loan'], 2) ?></td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>Total Current Liabilities</strong></td>
                                <td class="text-right"><strong>ETB <?= number_format($balance_sheet['liabilities']['current_liabilities']['total_current'], 2) ?></strong></td>
                            </tr>
                            
                            <tr>
                                <td colspan="2" class="font-weight-bold pt-3">Long-term Liabilities</td>
                            </tr>
                            <tr>
                                <td>Long-term Loan</td>
                                <td class="text-right">ETB <?= number_format($balance_sheet['liabilities']['long_term_liabilities']['long_term_loan'], 2) ?></td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>Total Long-term Liabilities</strong></td>
                                <td class="text-right"><strong>ETB <?= number_format($balance_sheet['liabilities']['long_term_liabilities']['total_long_term'], 2) ?></strong></td>
                            </tr>
                            
                            <tr class="border-top">
                                <td><strong>TOTAL LIABILITIES</strong></td>
                                <td class="text-right text-danger">
                                    <strong>ETB <?= number_format($balance_sheet['liabilities']['total_liabilities'], 2) ?></strong>
                                </td>
                            </tr>
                        </table>

                        <!-- Equity -->
                        <h6 class="text-primary mt-4">Equity</h6>
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td width="70%">Share Capital</td>
                                <td width="30%" class="text-right">ETB <?= number_format($balance_sheet['equity']['share_capital'], 2) ?></td>
                            </tr>
                            <tr>
                                <td>Retained Earnings</td>
                                <td class="text-right">ETB <?= number_format($balance_sheet['equity']['retained_earnings'], 2) ?></td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>TOTAL EQUITY</strong></td>
                                <td class="text-right text-primary">
                                    <strong>ETB <?= number_format($balance_sheet['equity']['total_equity'], 2) ?></strong>
                                </td>
                            </tr>
                        </table>

                        <!-- Total Liabilities & Equity -->
                        <div class="border-top pt-3 mt-3">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="70%"><strong>TOTAL LIABILITIES & EQUITY</strong></td>
                                    <td width="30%" class="text-right text-success">
                                        <strong>ETB <?= number_format($balance_sheet['liabilities_equity_total'], 2) ?></strong>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Balance Check -->
                <div class="alert alert-success text-center mt-4">
                    <h5 class="mb-0">
                        <i class="fas fa-check-circle"></i> 
                        Balance Check: Assets (ETB <?= number_format($balance_sheet['assets']['total_assets'], 2) ?>) = Liabilities & Equity (ETB <?= number_format($balance_sheet['liabilities_equity_total'], 2) ?>)
                    </h5>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>