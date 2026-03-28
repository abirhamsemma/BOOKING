<?php
namespace App\Controllers;

class Analytics extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'AI Analytics',
            'page_title' => 'AI-Powered Analytics & Insights',
            'predictions' => $this->getSamplePredictionsData(),
            'insights' => $this->getSampleInsightsData(),
            'active_menu' => 'analytics'
        ];
        
        return view('admin/analytics/index', $data);
    }
    
    public function predictions()
    {
        $data = [
            'title' => 'Demand Predictions',
            'page_title' => 'AI Demand Predictions',
            'predictions' => $this->getSamplePredictionsData(),
            'active_menu' => 'analytics'
        ];
        
        return view('admin/analytics/predictions', $data);
    }
    
    public function insights()
    {
        $data = [
            'title' => 'Business Insights',
            'page_title' => 'AI-Generated Business Insights',
            'insights' => $this->getSampleInsightsData(),
            'active_menu' => 'analytics'
        ];
        
        return view('admin/analytics/insights', $data);
    }
    
    public function reports()
    {
        $data = [
            'title' => 'Smart Reports',
            'page_title' => 'AI-Generated Reports',
            'reports' => $this->getSampleReportsData(),
            'active_menu' => 'analytics'
        ];
        
        return view('admin/analytics/reports', $data);
    }
    
    public function chatbot()
    {
        $data = [
            'title' => 'AI Assistant',
            'page_title' => 'AI Chatbot Assistant',
            'active_menu' => 'analytics'
        ];
        
        return view('admin/analytics/chatbot', $data);
    }

    // AI Specific Methods
    public function demandForecast()
    {
        $data = [
            'title' => 'AI Demand Forecast',
            'page_title' => 'AI-Powered Demand Forecasting',
            'forecast_data' => $this->getSampleDemandForecastData(),
            'trends' => $this->getSampleTrendsData(),
            'active_menu' => 'analytics'
        ];
        
        return view('admin/ai/demand_forecast', $data);
    }

    public function documentProcessing()
    {
        $data = [
            'title' => 'AI Document Processing',
            'page_title' => 'AI Document Processing & OCR',
            'documents' => $this->getSampleDocumentsData(),
            'processing_stats' => $this->getSampleProcessingStats(),
            'active_menu' => 'analytics'
        ];
        
        return view('admin/ai/document_processing', $data);
    }

    public function recommendations()
    {
        $data = [
            'title' => 'AI Recommendations',
            'page_title' => 'AI-Powered Recommendations',
            'recommendations' => $this->getSampleRecommendationsData(),
            'performance' => $this->getSampleRecommendationPerformance(),
            'active_menu' => 'analytics'
        ];
        
        return view('admin/ai/recommendations', $data);
    }

    public function aiChatbot()
    {
        $data = [
            'title' => 'AI Chatbot',
            'page_title' => 'AI Assistant & Chatbot',
            'chat_history' => $this->getSampleChatHistory(),
            'active_menu' => 'analytics'
        ];
        
        return view('admin/ai/chatbot', $data);
    }

    // Sample Data Methods
    private function getSamplePredictionsData()
    {
        return [
            [
                'product' => 'Wooden Chair',
                'current_demand' => 320,
                'predicted_demand' => 380,
                'confidence' => 85,
                'trend' => 'up',
                'recommendation' => 'Increase production by 15%',
                'timeframe' => 'Next 30 days'
            ],
            [
                'product' => 'Office Desk',
                'current_demand' => 180,
                'predicted_demand' => 160,
                'confidence' => 78,
                'trend' => 'down',
                'recommendation' => 'Reduce inventory levels',
                'timeframe' => 'Next 30 days'
            ]
        ];
    }
    
    private function getSampleInsightsData()
    {
        return [
            [
                'insight_id' => 'INS-001',
                'title' => 'Production Efficiency',
                'description' => 'Assembly Line A shows 15% higher efficiency than Line B. Consider implementing best practices across all lines.',
                'impact' => 'High',
                'category' => 'Operations',
                'confidence' => 88
            ],
            [
                'insight_id' => 'INS-002',
                'title' => 'Supplier Performance',
                'description' => 'Supplier XYZ has 20% lower defect rates compared to others. Consider increasing order volume with them.',
                'impact' => 'Medium',
                'category' => 'Supply Chain',
                'confidence' => 92
            ]
        ];
    }
    
    private function getSampleReportsData()
    {
        return [
            [
                'report_id' => 'REP-001',
                'title' => 'Monthly Performance Analysis',
                'type' => 'Performance',
                'generated_date' => '2024-02-08',
                'status' => 'Ready',
                'size' => '2.4 MB',
                'ai_insights' => '5 key insights generated'
            ],
            [
                'report_id' => 'REP-002',
                'title' => 'Inventory Optimization Report',
                'type' => 'Inventory',
                'generated_date' => '2024-02-07',
                'status' => 'Ready',
                'size' => '1.8 MB',
                'ai_insights' => '3 optimization suggestions'
            ]
        ];
    }
    
    // Additional Sample Data Methods for AI Pages
    private function getSampleDemandForecastData()
    {
        return [
            [
                'product' => 'Wooden Chair',
                'current_month' => 320,
                'next_month_forecast' => 380,
                'confidence' => 85,
                'trend' => 'up',
                'seasonal_factor' => 'High',
                'recommended_action' => 'Increase production by 15%'
            ],
            [
                'product' => 'Office Desk',
                'current_month' => 180,
                'next_month_forecast' => 160,
                'confidence' => 78,
                'trend' => 'down',
                'seasonal_factor' => 'Medium',
                'recommended_action' => 'Reduce inventory levels'
            ]
        ];
    }
    
    private function getSampleTrendsData()
    {
        return [
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            'wooden_chair' => [280, 300, 320, 310, 330, 350],
            'office_desk' => [200, 190, 180, 170, 160, 155]
        ];
    }
    
    private function getSampleDocumentsData()
    {
        return [
            [
                'doc_id' => 'DOC-001',
                'document_name' => 'Invoice_2024_001.pdf',
                'type' => 'Invoice',
                'upload_date' => '2024-02-08',
                'status' => 'Processed',
                'confidence' => 95,
                'extracted_data' => '15 items, ETB 45,000 total'
            ],
            [
                'doc_id' => 'DOC-002',
                'document_name' => 'Contract_Supplier_XYZ.pdf',
                'type' => 'Contract',
                'upload_date' => '2024-02-07',
                'status' => 'Processing',
                'confidence' => 82,
                'extracted_data' => 'In progress...'
            ]
        ];
    }
    
    private function getSampleProcessingStats()
    {
        return [
            'total_processed' => 156,
            'accuracy_rate' => 92,
            'average_processing_time' => '45 seconds',
            'savings_per_month' => 'ETB 25,000'
        ];
    }
    
    private function getSampleRecommendationsData()
    {
        return [
            [
                'type' => 'Product Recommendation',
                'description' => 'Customers who bought Wooden Chair also purchased Office Chair 75% of the time',
                'impact' => 'High',
                'confidence' => 89,
                'action' => 'Create bundle offer'
            ],
            [
                'type' => 'Inventory Optimization',
                'description' => 'Reduce Bookshelf inventory by 20% based on seasonal demand patterns',
                'impact' => 'Medium',
                'confidence' => 76,
                'action' => 'Adjust stock levels'
            ]
        ];
    }
    
    private function getSampleRecommendationPerformance()
    {
        return [
            'total_recommendations' => 45,
            'adoption_rate' => 68,
            'average_impact' => 'ETB 12,500 monthly',
            'success_rate' => 82
        ];
    }
    
    private function getSampleChatHistory()
    {
        return [
            [
                'sender' => 'user',
                'message' => 'What are our top selling products this month?',
                'timestamp' => '2024-02-08 10:30:15'
            ],
            [
                'sender' => 'ai',
                'message' => 'Based on current data, your top selling products are: 1. Wooden Chair (320 units), 2. Bookshelf (250 units), 3. Office Desk (180 units). Would you like detailed analysis?',
                'timestamp' => '2024-02-08 10:30:20'
            ]
        ];
    }
}