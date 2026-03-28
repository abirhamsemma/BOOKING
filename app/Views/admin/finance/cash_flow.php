<?= $this->extend('admin/layouts/base_layout') ?>
<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>
<?= $this->section('page_title') ?><?= $page_title ?> - <?= $period ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Cash Flow Statement - <?= $period ?></h4>
                <div class="card-header-action">
                    <button class="btn btn-success">
                        <i class="fas fa-download"></i> Export PDF
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Operating Activities -->
                <div class="mb-4">
                    <h5 class="text-success mb-3">Cash Flows from Operating Activities</h5>
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tr>
                                <td width="70%">Net Income</td>
                                <td width="30%" class="text-right text-success">
                                    ETB <?= format_money($cash_flow['operating_activities']['net_income']) ?>
                                </td>
                            </tr>
                            <tr>
                                <td>Depreciation Expense</td>
                                <td class="text-right text-success">
                                    ETB <?= format_money($cash_flow['operating_activities']['depreciation']) ?>
                                </td>
                            </tr>
                            <tr>
                                <td>Increase in Accounts Receivable</td>
                                <td class="text-right text-danger">
                                    (ETB <?= format_money(abs($cash_flow['operating_activities']['accounts_receivable'])) ?>)
                                </td>
                            </tr>
                            <tr>
                                <td>Increase in Accounts Payable</td>
                                <td class="text-right text-success">
                                    ETB <?= format_money($cash_flow['operating_activities']['accounts_payable']) ?>
                                </td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>Net Cash from Operating Activities</strong></td>
                                <td class="text-right text-success">
                                    <strong>ETB <?= format_money($cash_flow['operating_activities']['net_cash_operations']) ?></strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Investing Activities -->
                <div class="mb-4">
                    <h5 class="text-primary mb-3">Cash Flows from Investing Activities</h5>
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tr>
                                <td width="70%">Purchase of Equipment</td>
                                <td width="30%" class="text-right text-danger">
                                    (ETB <?= format_money(abs($cash_flow['investing_activities']['equipment_purchase'])) ?>)
                                </td>
                            </tr>
                            <tr>
                                <td>Property Acquisition</td>
                                <td class="text-right text-danger">
                                    (ETB <?= format_money(abs($cash_flow['investing_activities']['property_acquisition'])) ?>)
                                </td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>Net Cash from Investing Activities</strong></td>
                                <td class="text-right text-danger">
                                    <strong>(ETB <?= format_money(abs($cash_flow['investing_activities']['net_cash_investing'])) ?>)</strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Financing Activities -->
                <div class="mb-4">
                    <h5 class="text-warning mb-3">Cash Flows from Financing Activities</h5>
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tr>
                                <td width="70%">Proceeds from Loan</td>
                                <td width="30%" class="text-right text-success">
                                    ETB <?= format_money($cash_flow['financing_activities']['loan_proceeds']) ?>
                                </td>
                            </tr>
                            <tr>
                                <td>Dividends Paid</td>
                                <td class="text-right text-danger">
                                    (ETB <?= format_money(abs($cash_flow['financing_activities']['dividends_paid'])) ?>)
                                </td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>Net Cash from Financing Activities</strong></td>
                                <td class="text-right text-success">
                                    <strong>ETB <?= format_money($cash_flow['financing_activities']['net_cash_financing']) ?></strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Summary -->
                <div class="p-3 bg-light rounded">
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tr class="border-top">
                                <td width="70%"><strong>Net Increase in Cash</strong></td>
                                <td width="30%" class="text-right text-success">
                                    <strong>ETB <?= format_money($cash_flow['net_increase']) ?></strong>
                                </td>
                            </tr>
                            <tr>
                                <td>Cash at Beginning of Period</td>
                                <td class="text-right">
                                    ETB <?= format_money($cash_flow['beginning_cash']) ?>
                                </td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>Cash at End of Period</strong></td>
                                <td class="text-right text-success">
                                    <strong>ETB <?= format_money($cash_flow['ending_cash']) ?></strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>