<?php
namespace App\Controllers;

class FinanceAdvanced extends BaseController
{
    public function __construct()
    {
        helper(['finance', 'form', 'text']);
    }

    public function dashboard()
    {
        $data = [
            'title' => 'Advanced Finance Dashboard',
            'page_title' => 'Advanced Finance Dashboard',
            'active_menu' => 'finance',
            'stats' => $this->getAdvancedStats(),
            'bank_accounts' => $this->getConnectedBanks()
        ];
        
        return view('admin/finance/advanced/dashboard', $data);
    }

    public function bankFeeds()
    {
        $data = [
            'title' => 'Bank Feeds & Reconciliation',
            'page_title' => 'Automated Bank Feeds',
            'active_menu' => 'finance',
            'connected_banks' => $this->getConnectedBanks()
        ];
        
        return view('admin/finance/advanced/bank_feeds', $data);
    }

    public function recurringTransactions()
    {
        $data = [
            'title' => 'Recurring Transactions',
            'page_title' => 'Recurring Transactions & Invoices',
            'active_menu' => 'finance',
            'recurring_templates' => $this->getRecurringTemplates()
        ];
        
        return view('admin/finance/advanced/recurring', $data);
    }

    public function clientPortal()
    {
        $data = [
            'title' => 'Client Portal',
            'page_title' => 'Customer Self-Service Portal',
            'active_menu' => 'finance',
            'clients' => $this->getPortalClients(),
            'recent_invoices' => $this->getRecentInvoices()
        ];
        
        return view('admin/finance/advanced/client_portal', $data);
    }

    public function customReports()
    {
        $data = [
            'title' => 'Custom Reports',
            'page_title' => 'Advanced Financial Reporting',
            'active_menu' => 'finance',
            'report_templates' => $this->getReportTemplates(),
            'saved_reports' => $this->getSavedReports()
        ];
        
        return view('admin/finance/advanced/custom_reports', $data);
    }

    public function mobileReceipts()
    {
        $data = [
            'title' => 'Mobile Receipt Capture',
            'page_title' => 'Mobile Receipt & Expense Management',
            'active_menu' => 'finance',
            'pending_receipts' => $this->getPendingReceipts(),
            'expense_categories' => $this->getExpenseCategories()
        ];
        
        return view('admin/finance/advanced/mobile_receipts', $data);
    }

    // public function taxEFiling()
    // {
    //     $data = [
    //         'title' => 'Tax E-Filing',
    //         'page_title' => 'Ethiopian Tax Authority E-Filing',
    //         'active_menu' => 'finance',
    //         'tax_returns' => $this->getTaxReturns(),
    //         'filing_status' => $this->getFilingStatus()
    //     ];
        
    //     return view('admin/finance/advanced/tax_efiling', $data);
    // }

    public function paymentGateways()
    {
        $data = [
            'title' => 'Payment Gateways',
            'page_title' => 'Payment Gateway Integration',
            'active_menu' => 'finance',
            'gateways' => $this->getPaymentGateways(),
            'recent_payments' => $this->getRecentPayments()
        ];
        
        return view('admin/finance/advanced/payment_gateways', $data);
    }

    // API Methods
    public function syncBankData()
    {
        $bankId = $this->request->getPost('bank_id');
        $result = $this->syncWithBank($bankId);
        
        return $this->response->setJSON($result);
    }

    public function uploadReceipt()
    {
        $file = $this->request->getFile('receipt');
        $result = $this->processReceiptUpload($file);
        
        return $this->response->setJSON($result);
    }

    // Sample Data Methods
    private function getAdvancedStats()
    {
        return [
            'auto_reconciled' => ['count' => 45, 'percent' => 85, 'trend' => 'up'],
            'recurring_saved' => ['count' => 23, 'hours_saved' => 15, 'trend' => 'up'],
            'mobile_receipts' => ['count' => 67, 'percent' => 92, 'trend' => 'up'],
            'tax_filings' => ['count' => 12, 'status' => 'current', 'trend' => 'stable']
        ];
    }

    private function getConnectedBanks()
    {
        return [
            [
                'bank_name' => 'Commercial Bank of Ethiopia',
                'account_number' => '***4589',
                'last_sync' => '2024-03-17 14:30',
                'status' => 'connected',
                'balance' => '450,000.00',
                'unreconciled' => 5
            ],
            [
                'bank_name' => 'Dashen Bank', 
                'account_number' => '***3621',
                'last_sync' => '2024-03-17 09:15',
                'status' => 'connected',
                'balance' => '280,000.00',
                'unreconciled' => 2
            ]
        ];
    }

    private function getRecurringTemplates()
    {
        return [
            [
                'name' => 'Monthly Office Rent',
                'type' => 'expense',
                'amount' => '25,000.00',
                'frequency' => 'monthly',
                'next_date' => '2024-04-01',
                'status' => 'active'
            ],
            [
                'name' => 'Client Retainer Fee',
                'type' => 'income', 
                'amount' => '50,000.00',
                'frequency' => 'monthly',
                'next_date' => '2024-04-05',
                'status' => 'active'
            ]
        ];
    }

    private function getPortalClients()
    {
        return [
            [
                'name' => 'ABC Manufacturing',
                'email' => 'contact@abcmanufacturing.com',
                'status' => 'active',
                'last_login' => '2024-03-15',
                'outstanding_balance' => '45,000.00'
            ],
            [
                'name' => 'XYZ Services',
                'email' => 'accounts@xyzservices.com',
                'status' => 'active',
                'last_login' => '2024-03-10',
                'outstanding_balance' => '12,500.00'
            ]
        ];
    }

    private function getRecentInvoices()
    {
        return [
            ['invoice_no' => 'INV-2024-001', 'client' => 'ABC Manufacturing', 'amount' => '25,000.00', 'due_date' => '2024-04-01', 'status' => 'pending'],
            ['invoice_no' => 'INV-2024-002', 'client' => 'XYZ Services', 'amount' => '15,000.00', 'due_date' => '2024-03-25', 'status' => 'paid']
        ];
    }

    private function getReportTemplates()
    {
        return [
            ['name' => 'Profit & Loss', 'category' => 'Financial', 'last_run' => '2024-03-15'],
            ['name' => 'Balance Sheet', 'category' => 'Financial', 'last_run' => '2024-03-15'],
            ['name' => 'Accounts Receivable', 'category' => 'Aging', 'last_run' => '2024-03-16'],
            ['name' => 'Expense Analysis', 'category' => 'Analytical', 'last_run' => '2024-03-14']
        ];
    }

    private function getPendingReceipts()
    {
        return [
            ['id' => 1, 'vendor' => 'Office Supplies', 'amount' => '2,500.00', 'date' => '2024-03-17', 'status' => 'pending'],
            ['id' => 2, 'vendor' => 'Internet Service', 'amount' => '1,800.00', 'date' => '2024-03-16', 'status' => 'pending']
        ];
    }

    private function getExpenseCategories()
    {
        return ['Office Supplies', 'Utilities', 'Travel', 'Equipment', 'Software'];
    }

    private function getTaxReturns()
    {
        return [
            ['period' => 'February 2024', 'type' => 'VAT', 'due_date' => '2024-03-15', 'status' => 'filed'],
            ['period' => 'January 2024', 'type' => 'VAT', 'due_date' => '2024-02-15', 'status' => 'filed'],
            ['period' => 'Q4 2023', 'type' => 'Income Tax', 'due_date' => '2024-04-30', 'status' => 'pending']
        ];
    }


    // Add this method to your FinanceAdvanced controller
private function getFilingStatus()
{
    return [
        'vat_status' => 'current',
        'income_tax_status' => 'pending', 
        'last_filing_date' => '2024-02-15',
        'next_deadline' => '2024-04-15',
        'connection_status' => 'connected'
    ];
}
    private function getPaymentGateways()
    {
        return [
            [
                'name' => 'CBE Birr',
                'status' => 'connected',
                'transaction_fee' => '1.5%',
                'daily_limit' => '100,000.00',
                'recent_volume' => '45,000.00'
            ],
            [
                'name' => 'HelloCash',
                'status' => 'pending',
                'transaction_fee' => '2.0%', 
                'daily_limit' => '50,000.00',
                'recent_volume' => '0.00'
            ]
        ];
    }

    private function getRecentPayments()
    {
        return [
            ['date' => '2024-03-17', 'client' => 'ABC Corp', 'amount' => '25,000.00', 'method' => 'CBE Birr', 'status' => 'completed'],
            ['date' => '2024-03-16', 'client' => 'XYZ Ltd', 'amount' => '15,000.00', 'method' => 'Bank Transfer', 'status' => 'completed']
        ];
    }

    // Integration Methods
    private function syncWithBank($bankId)
    {
        return [
            'success' => true,
            'transactions_imported' => 12,
            'new_matches' => 8,
            'message' => 'Bank data synchronized successfully'
        ];
    }

    private function processReceiptUpload($file)
    {
        return [
            'success' => true,
            'amount' => '2,500.00',
            'vendor' => 'Office Supplies Store',
            'category' => 'Office Expenses',
            'message' => 'Receipt processed successfully'
        ];
    }
    public function taxEFiling()
{
    $data = [
        'title' => 'Tax E-Filing',
        'page_title' => 'Ethiopian Tax Authority E-Filing',
        'active_menu' => 'finance',
        'tax_returns' => $this->getTaxReturns(),
        'filing_status' => $this->getFilingStatus() // Fixed variable name
    ];
    
    return view('admin/finance/advanced/tax_efiling', $data);
}
}