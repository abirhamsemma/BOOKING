<?php
$active_menu = $active_menu ?? 'analytics';
?>

<?= $this->extend('admin/layouts/base_layout') ?>

<?= $this->section('title') ?><?= $title ?> - Booking<?= $this->endSection() ?>

<?= $this->section('page_title') ?><?= $page_title ?><?= $this->endSection() ?>

<?= $this->section('breadcrumb') ?>
<div class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></div>
<div class="breadcrumb-item"><a href="<?= base_url('analytics') ?>">AI Analytics</a></div>
<div class="breadcrumb-item active"><?= $page_title ?></div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .chat-container { height: 500px; overflow-y: auto; border: 1px solid #e3e6f0; border-radius: 10px; padding: 20px; }
    .chat-message { margin-bottom: 15px; }
    .user-message { text-align: right; }
    .ai-message { text-align: left; }
    .message-bubble { display: inline-block; padding: 12px 16px; border-radius: 18px; max-width: 70%; }
    .user-bubble { background: #4e73df; color: white; }
    .ai-bubble { background: #f8f9fc; color: #3a3b45; border: 1px solid #e3e6f0; }
    .message-time { font-size: 0.75rem; color: #6c757d; margin-top: 5px; }
    .typing-indicator { display: none; }
    .typing-indicator.show { display: block; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-12">
        <!-- Chatbot Statistics -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-primary">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>AI Model</h4>
                        </div>
                        <div class="card-body">
                            GPT-4
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-success">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Conversations</h4>
                        </div>
                        <div class="card-body">
                            1,248
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-info">
                        <i class="fas fa-brain"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Accuracy</h4>
                        </div>
                        <div class="card-body">
                            94%
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                <div class="card card-statistic-1">
                    <div class="card-icon bg-warning">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="card-header">
                            <h4>Response Time</h4>
                        </div>
                        <div class="card-body">
                            1.2s
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Chat Interface -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>AI Assistant</h4>
                        <div class="card-header-action">
                            <button class="btn btn-primary" id="clearChat">
                                <i class="fas fa-trash"></i> Clear Chat
                            </button>
                            <button class="btn btn-info" id="exportChat">
                                <i class="fas fa-download"></i> Export
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Chat Messages -->
                        <div class="chat-container" id="chatMessages">
                            <?php foreach ($chat_history as $chat): ?>
                            <div class="chat-message <?= $chat['sender'] === 'user' ? 'user-message' : 'ai-message' ?>">
                                <div class="message-bubble <?= $chat['sender'] === 'user' ? 'user-bubble' : 'ai-bubble' ?>">
                                    <?= $chat['message'] ?>
                                </div>
                                <div class="message-time">
                                    <?= $chat['timestamp'] ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            
                            <!-- Typing Indicator -->
                            <div class="chat-message ai-message typing-indicator" id="typingIndicator">
                                <div class="message-bubble ai-bubble">
                                    <i class="fas fa-ellipsis-h"></i> AI is thinking...
                                </div>
                            </div>
                        </div>

                        <!-- Chat Input -->
                        <div class="mt-3">
                            <form id="chatForm">
                                <div class="input-group">
                                    <input type="text" class="form-control" id="messageInput" placeholder="Ask me anything about your business data..." autocomplete="off">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-paper-plane"></i> Send
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <small class="form-text text-muted">
                                Try asking: "What are our top products?" or "Show me inventory levels"
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions & Capabilities -->
            <div class="col-md-4">
                <!-- Quick Questions -->
                <div class="card">
                    <div class="card-header">
                        <h4>Quick Questions</h4>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary quick-question" data-question="What are our top selling products?">
                                <i class="fas fa-chart-line"></i> Top Products
                            </button>
                            <button class="btn btn-outline-success quick-question" data-question="Show me current inventory levels">
                                <i class="fas fa-box"></i> Inventory Status
                            </button>
                            <button class="btn btn-outline-info quick-question" data-question="What are today's sales numbers?">
                                <i class="fas fa-shopping-cart"></i> Today's Sales
                            </button>
                            <button class="btn btn-outline-warning quick-question" data-question="Any pending orders?">
                                <i class="fas fa-clipboard-list"></i> Pending Orders
                            </button>
                        </div>
                    </div>
                </div>

                <!-- AI Capabilities -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h4>AI Capabilities</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success mr-2"></i> Sales Analysis</li>
                            <li><i class="fas fa-check text-success mr-2"></i> Inventory Management</li>
                            <li><i class="fas fa-check text-success mr-2"></i> Financial Reports</li>
                            <li><i class="fas fa-check text-success mr-2"></i> Demand Forecasting</li>
                            <li><i class="fas fa-check text-success mr-2"></i> Customer Insights</li>
                            <li><i class="fas fa-check text-success mr-2"></i> Performance Metrics</li>
                        </ul>
                    </div>
                </div>

                <!-- Chat Settings -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h4>Chat Settings</h4>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Response Detail Level</label>
                            <select class="form-control" id="detailLevel">
                                <option value="brief">Brief</option>
                                <option value="normal" selected>Normal</option>
                                <option value="detailed">Detailed</option>
                            </select>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="voiceResponse" checked>
                            <label class="form-check-label" for="voiceResponse">
                                Enable Voice Response
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="suggestions" checked>
                            <label class="form-check-label" for="suggestions">
                                Show Suggestions
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chatForm = document.getElementById('chatForm');
        const messageInput = document.getElementById('messageInput');
        const chatMessages = document.getElementById('chatMessages');
        const typingIndicator = document.getElementById('typingIndicator');
        
        // Quick question buttons
        document.querySelectorAll('.quick-question').forEach(button => {
            button.addEventListener('click', function() {
                messageInput.value = this.getAttribute('data-question');
                chatForm.dispatchEvent(new Event('submit'));
            });
        });
        
        // Chat form submission
        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const message = messageInput.value.trim();
            if (!message) return;
            
            // Add user message
            addMessage('user', message);
            messageInput.value = '';
            
            // Show typing indicator
            typingIndicator.classList.add('show');
            chatMessages.scrollTop = chatMessages.scrollHeight;
            
            // Simulate AI response
            setTimeout(() => {
                typingIndicator.classList.remove('show');
                const aiResponse = generateAIResponse(message);
                addMessage('ai', aiResponse);
            }, 1500);
        });
        
        function addMessage(sender, message) {
            const now = new Date();
            const timestamp = now.toLocaleString();
            
            const messageDiv = document.createElement('div');
            messageDiv.className = `chat-message ${sender === 'user' ? 'user-message' : 'ai-message'}`;
            
            const bubbleDiv = document.createElement('div');
            bubbleDiv.className = `message-bubble ${sender === 'user' ? 'user-bubble' : 'ai-bubble'}`;
            bubbleDiv.textContent = message;
            
            const timeDiv = document.createElement('div');
            timeDiv.className = 'message-time';
            timeDiv.textContent = timestamp;
            
            messageDiv.appendChild(bubbleDiv);
            messageDiv.appendChild(timeDiv);
            chatMessages.appendChild(messageDiv);
            
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        function generateAIResponse(userMessage) {
            const responses = {
                'top selling': 'Based on current data, your top selling products are: 1. Wooden Chair (320 units), 2. Bookshelf (250 units), 3. Office Desk (180 units). Would you like detailed analysis?',
                'inventory': 'Current inventory status: Wooden Chair - 450 units, Bookshelf - 320 units, Office Desk - 210 units. Low stock alert for Conference Tables (45 units).',
                'sales': "Today's sales: ETB 125,000 from 85 orders. Top performing category: Office Furniture. Would you like breakdown by product?",
                'orders': 'You have 23 pending orders totaling ETB 345,000. 5 orders require urgent attention. Need specific order details?',
                'default': "I understand you're asking about: " + userMessage + ". I can help you analyze sales, inventory, financial data, and more. Could you be more specific about what you'd like to know?"
            };
            
            const lowerMessage = userMessage.toLowerCase();
            for (const [key, response] of Object.entries(responses)) {
                if (lowerMessage.includes(key)) {
                    return response;
                }
            }
            return responses.default;
        }
        
        // Clear chat
        document.getElementById('clearChat').addEventListener('click', function() {
            if (confirm('Clear all chat history?')) {
                chatMessages.innerHTML = '';
                addMessage('ai', 'Hello! I\'m your AI assistant. How can I help you with your business data today?');
            }
        });
    });
</script>
<?= $this->endSection() ?>