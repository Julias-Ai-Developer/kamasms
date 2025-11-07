<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMS Master - Bulk SMS & AI Chat</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@400;700&family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #10b981;
            --accent-color: #f59e0b;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f9fafb;
            --bg-white: #ffffff;
            --border-color: #e5e7eb;
        }

        body {
            font-family: 'Ubuntu', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .heading {
            font-family: 'Comic Neue', cursive;
            font-weight: 700;
        }

        .navbar-brand {
            font-family: 'Comic Neue', cursive;
            font-weight: 700;
            font-size: 1.5rem;
        }

        .card {
            border: none;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            border-radius: 12px;
            background: var(--bg-white);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-success {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            border-radius: 8px;
            font-weight: 500;
        }

        .btn-warning {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            border-radius: 8px;
            font-weight: 500;
            color: white;
        }

        .nav-pills .nav-link {
            border-radius: 8px;
            font-weight: 500;
            color: var(--text-light);
            margin-right: 8px;
        }

        .nav-pills .nav-link.active {
            background-color: var(--primary-color);
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 2px solid var(--border-color);
            padding: 12px 16px;
            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25);
        }

        .chat-container {
            height: 400px;
            overflow-y: auto;
            background: var(--bg-light);
            border-radius: 12px;
            padding: 16px;
            border: 2px solid var(--border-color);
        }

        .message {
            margin-bottom: 16px;
            padding: 12px 16px;
            border-radius: 12px;
            max-width: 80%;
        }

        .message.sent {
            background: var(--primary-color);
            color: white;
            margin-left: auto;
            text-align: right;
        }

        .message.received {
            background: var(--bg-white);
            color: var(--text-dark);
            border: 2px solid var(--border-color);
        }

        .message.ai-generated {
            background: var(--secondary-color);
            color: white;
            margin-left: auto;
            text-align: right;
        }

        .progress {
            height: 8px;
            border-radius: 4px;
            background: var(--border-color);
        }

        .progress-bar {
            border-radius: 4px;
        }

        .contact-item {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
            cursor: pointer;
            transition: background 0.2s;
        }

        .contact-item:hover {
            background: var(--bg-light);
        }

        .contact-item.active {
            background: var(--primary-color);
            color: white;
        }

        .stats-card {
            text-align: center;
            padding: 24px;
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            font-family: 'Comic Neue', cursive;
        }

        .ai-suggestion {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .toast {
            border-radius: 8px;
        }

        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
        }

        @media (max-width: 768px) {

            .col-md-4,
            .col-md-8 {
                margin-bottom: 20px;
            }

            .chat-container {
                height: 300px;
            }
        }
    </style>
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand text-primary" href="#">
                <i class="fas fa-paper-plane me-2"></i>SMS Master
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#dashboard"><i class="fas fa-chart-bar me-1"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#bulk-sms"><i class="fas fa-broadcast-tower me-1"></i>Bulk SMS</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#ai-chat"><i class="fas fa-robot me-1"></i>AI Chat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contacts"><i class="fas fa-address-book me-1"></i>Contacts</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Tab Navigation -->
        <ul class="nav nav-pills justify-content-center mb-4" id="mainTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="dashboard-tab" data-bs-toggle="pill" data-bs-target="#dashboard" type="button">
                    <i class="fas fa-chart-bar me-1"></i>Dashboard
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="bulk-sms-tab" data-bs-toggle="pill" data-bs-target="#bulk-sms" type="button">
                    <i class="fas fa-broadcast-tower me-1"></i>Bulk SMS
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="ai-chat-tab" data-bs-toggle="pill" data-bs-target="#ai-chat" type="button">
                    <i class="fas fa-robot me-1"></i>AI Chat
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="contacts-tab" data-bs-toggle="pill" data-bs-target="#contacts" type="button">
                    <i class="fas fa-address-book me-1"></i>Contacts
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="mainTabContent">
            <!-- Dashboard Tab -->
            <div class="tab-pane fade show active" id="dashboard" role="tabpanel">
                <div class="row">
                    <div class="col-md-3 col-6 mb-3">
                        <div class="card stats-card text-primary">
                            <div class="stats-number" id="totalSent">0</div>
                            <div class="text-muted">Messages Sent</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="card stats-card text-success">
                            <div class="stats-number" id="aiReplies">0</div>
                            <div class="text-muted">AI Replies</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="card stats-card text-warning">
                            <div class="stats-number" id="totalContacts">0</div>
                            <div class="text-muted">Total Contacts</div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="card stats-card text-info">
                            <div class="stats-number" id="pendingMessages">0</div>
                            <div class="text-muted">Pending</div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="heading mb-0"><i class="fas fa-clock me-2"></i>Recent Activity</h5>
                            </div>
                            <div class="card-body">
                                <div id="recentActivity">
                                    <div class="d-flex justify-content-center">
                                        <div class="text-muted">No recent activity</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="heading mb-0"><i class="fas fa-cog me-2"></i>Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button class="btn btn-primary" onclick="switchTab('bulk-sms')">
                                        <i class="fas fa-paper-plane me-2"></i>Send Bulk SMS
                                    </button>
                                    <button class="btn btn-success" onclick="switchTab('ai-chat')">
                                        <i class="fas fa-robot me-2"></i>Start AI Chat
                                    </button>
                                    <button class="btn btn-warning" onclick="switchTab('contacts')">
                                        <i class="fas fa-plus me-2"></i>Add Contacts
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bulk SMS Tab -->
            <div class="tab-pane fade" id="bulk-sms" role="tabpanel">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="heading mb-0"><i class="fas fa-edit me-2"></i>Compose Bulk Message</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Message Tone</label>
                                    <select class="form-select" id="messageTone">
                                        <option value="friendly">Friendly</option>
                                        <option value="formal">Formal</option>
                                        <option value="promotional">Promotional</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Message Content</label>
                                    <div class="position-relative">
                                        <button class="ai-suggestion" onclick="generateAISuggestion()">
                                            <i class="fas fa-magic me-1"></i>AI Suggest
                                        </button>
                                        <textarea class="form-control" id="bulkMessage" rows="5" placeholder="Type your message here..."></textarea>
                                    </div>
                                    <div class="form-text">
                                        <span id="messageLength">0</span>/160 characters
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Recipients</label>
                                    <div class="d-flex gap-2">
                                        <select class="form-select" id="recipientSelect" multiple>
                                            <!-- Options populated by JS -->
                                        </select>
                                        <button class="btn btn-outline-primary" onclick="selectAllContacts()">
                                            Select All
                                        </button>
                                    </div>
                                </div>
                                <div class="d-grid">
                                    <button class="btn btn-primary btn-lg" onclick="sendBulkSMS()">
                                        <i class="fas fa-paper-plane me-2"></i>Send Bulk SMS
                                        <span class="spinner-border spinner-border-sm ms-2 d-none" id="sendingSpinner"></span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Sending Progress -->
                        <div class="card mt-3 d-none" id="progressCard">
                            <div class="card-header">
                                <h5 class="heading mb-0"><i class="fas fa-clock me-2"></i>Sending Progress</h5>
                            </div>
                            <div class="card-body">
                                <div class="progress mb-2">
                                    <div class="progress-bar" id="sendProgress" style="width: 0%"></div>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span id="progressText">Preparing to send...</span>
                                    <span id="progressCount">0/0</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="heading mb-0"><i class="fas fa-history me-2"></i>Delivery Log</h5>
                            </div>
                            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                                <div id="deliveryLog">
                                    <div class="text-muted text-center">No messages sent yet</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- AI Chat Tab -->
            <div class="tab-pane fade" id="ai-chat" role="tabpanel">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="heading mb-0"><i class="fas fa-users me-2"></i>Contacts</h5>
                                <input type="text" class="form-control form-control-sm" placeholder="Search..." id="chatSearch" style="width: 120px;">
                            </div>
                            <div class="card-body p-0" style="max-height: 500px; overflow-y: auto;">
                                <div id="chatContactsList">
                                    <!-- Populated by JS -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="heading mb-0" id="chatContactName">
                                    <i class="fas fa-comment me-2"></i>Select a contact
                                </h5>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="aiAutoReply">
                                    <label class="form-check-label" for="aiAutoReply">
                                        <i class="fas fa-robot me-1"></i>AI Auto-Reply
                                    </label>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="chat-container" id="chatMessages">
                                    <div class="text-center text-muted">
                                        <i class="fas fa-comments fa-3x mb-3"></i>
                                        <p>Select a contact to start chatting</p>
                                    </div>
                                </div>
                                <div class="p-3 border-top">
                                    <div class="input-group">
                                        <button class="ai-suggestion" onclick="generateChatSuggestion()" style="position: absolute; top: -35px; right: 15px; z-index: 10;">
                                            <i class="fas fa-magic me-1"></i>AI Suggest
                                        </button>
                                        <input type="text" class="form-control" id="chatInput" placeholder="Type your message..." disabled>
                                        <button class="btn btn-primary" onclick="sendChatMessage()" disabled id="sendChatBtn">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contacts Tab -->
            <div class="tab-pane fade" id="contacts" role="tabpanel">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="heading mb-0"><i class="fas fa-plus me-2"></i>Add New Contact</h5>
                            </div>
                            <div class="card-body">
                                <form id="addContactForm" method="post" action="../../app/contacts/save-contacts.php">
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" id="contactName" name="contactName" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" id="contactPhone" name="contactPhone" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email (Optional)</label>
                                        <input type="email" class="form-control" id="contactEmail" name="contactEmail">
                                    </div>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-success" name="saveContact">
                                            <i class="fas fa-plus me-2"></i>Add Contact
                                            <span class="spinner-border spinner-border-sm ms-2 d-none" id="contactSpinner"></span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-header">
                                <h5 class="heading mb-0"><i class="fas fa-upload me-2"></i>Import Contacts</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Upload CSV File</label>
                                    <input type="file" class="form-control" id="csvFile" accept=".csv">
                                    <div class="form-text">
                                        CSV format: Name, Phone, Email
                                    </div>
                                </div>
                                <div class="d-grid">
                                    <button class="btn btn-warning" onclick="importCSV()">
                                        <i class="fas fa-upload me-2"></i>Import CSV
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="heading mb-0"><i class="fas fa-list me-2"></i>Contact List</h5>
                                <input type="text" class="form-control form-control-sm" placeholder="Search contacts..." id="contactSearch" style="width: 150px;">
                            </div>
                            <div class="card-body p-0" style="max-height: 500px; overflow-y: auto;">
                                <div id="contactsList">
                                    <div class="text-center text-muted p-4">
                                        <i class="fas fa-address-book fa-3x mb-3"></i>
                                        <p>No contacts yet. Add some contacts to get started!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-top mt-5 py-4 mb-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-paper-plane text-primary me-2"></i>
                        <span class="fw-bold heading">SMS Master</span>
                        <span class="text-muted ms-2">v1.0</span>
                    </div>
                    <p class="text-muted small mb-0 mt-1">
                        Professional bulk SMS and AI-powered messaging platform
                    </p>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <div class="d-flex justify-content-md-end justify-content-start align-items-center mb-2">
                        <a href="#" class="text-muted me-3 text-decoration-none">
                            <i class="fas fa-shield-alt me-1"></i>Privacy
                        </a>
                        <a href="#" class="text-muted me-3 text-decoration-none">
                            <i class="fas fa-file-contract me-1"></i>Terms
                        </a>
                        <a href="#" class="text-muted me-3 text-decoration-none">
                            <i class="fas fa-question-circle me-1"></i>Help
                        </a>
                        <a href="#" class="text-muted text-decoration-none">
                            <i class="fas fa-envelope me-1"></i>Support
                        </a>
                    </div>
                    <div class="text-muted small">
                        <i class="fas fa-copyright me-1"></i>2024 SMS Master. All rights reserved.
                    </div>
                </div>
            </div>
            <hr class="my-3">
            <div class="row">
                <div class="col-md-8">
                    <div class="d-flex flex-wrap align-items-center">
                        <span class="text-muted small me-3">
                            <i class="fas fa-server text-success me-1"></i>System Status: Online
                        </span>
                        <span class="text-muted small me-3">
                            <i class="fas fa-clock me-1"></i>Last Updated: <span id="lastUpdated">Just now</span>
                        </span>
                        <span class="text-muted small">
                            <i class="fas fa-chart-line text-primary me-1"></i>API Response: <span class="text-success">98ms</span>
                        </span>
                    </div>
                </div>
                <div class="col-md-4 text-md-end mt-2 mt-md-0">
                    <div class="d-flex justify-content-md-end justify-content-start">
                        <a href="#" class="btn btn-outline-primary btn-sm me-2">
                            <i class="fab fa-twitter me-1"></i>Twitter
                        </a>
                        <a href="#" class="btn btn-outline-primary btn-sm me-2">
                            <i class="fab fa-linkedin me-1"></i>LinkedIn
                        </a>
                        <a href="#" class="btn btn-outline-primary btn-sm">
                            <i class="fab fa-github me-1"></i>GitHub
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="successToast" class="toast" role="alert">
            <div class="toast-body bg-success text-white">
                <i class="fas fa-check-circle me-2"></i>
                <span id="toastMessage">Success!</span>
            </div>
        </div>
        <div id="errorToast" class="toast" role="alert">
            <div class="toast-body bg-danger text-white">
                <i class="fas fa-exclamation-circle me-2"></i>
                <span id="errorToastMessage">Error!</span>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

    <script>
        // Global variables
        let contacts = [];
        let currentChatContact = null;
        let chatHistory = {};
        let sentMessages = 0;
        let aiRepliesCount = 0;
        let pendingCount = 0;

        // Initialize the app
        document.addEventListener('DOMContentLoaded', function() {
            loadContactsFromDB();
            updateDashboardStats();
            setupEventListeners();
        });

        function setupEventListeners() {
            // Message length counter
            document.getElementById('bulkMessage').addEventListener('input', function() {
                const length = this.value.length;
                document.getElementById('messageLength').textContent = length;
                if (length > 160) {
                    document.getElementById('messageLength').style.color = '#dc3545';
                } else {
                    document.getElementById('messageLength').style.color = '#6b7280';
                }
            });

            // Chat input enter key
            document.getElementById('chatInput').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendChatMessage();
                }
            });

            // Contact form submission with AJAX
            document.getElementById('addContactForm').addEventListener('submit', function(e) {
                e.preventDefault();
                submitContactWithAjax(this);
            });

            // Search functionality
            document.getElementById('contactSearch').addEventListener('input', filterContacts);
            document.getElementById('chatSearch').addEventListener('input', filterChatContacts);
        }

        // Function to submit contact form via AJAX
        function submitContactWithAjax(form) {
            const formData = new FormData(form);
            const spinner = document.getElementById('contactSpinner');
            
            // Show loading spinner
            spinner.classList.remove('d-none');
            
            // Disable submit button
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            fetch(form.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                // Hide spinner and re-enable button
                spinner.classList.add('d-none');
                submitBtn.disabled = false;
                
                // Check if response indicates success (you may need to adjust this based on your PHP response)
                if (data.includes('success') || data.includes('added') || !data.includes('error')) {
                    // Clear form
                    form.reset();
                    
                    // Show success toast
                    showToast('Contact added successfully!', 'success');
                    
                    // Reload contacts from database
                    loadContactsFromDB();
                } else {
                    // Show error toast
                    showToast('Error adding contact. Please try again.', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                spinner.classList.add('d-none');
                submitBtn.disabled = false;
                showToast('Network error. Please try again.', 'error');
            });
        }

        // Function to load contacts from database (you'll need to create this PHP endpoint)
        function loadContactsFromDB() {
            fetch('../../app/contacts/get-contacts.php')
            .then(response => response.json())
            .then(data => {
                if (data.success && Array.isArray(data.contacts)) {
                    contacts = data.contacts.map(contact => ({
                        id: contact.id,
                        name: contact.name,
                        phone: contact.phone,
                        email: contact.email || ''
                    }));
                } else {
                    // Fallback to sample data if DB connection fails
                    loadSampleContacts();
                }
                renderContacts();
                renderChatContacts();
                populateRecipientSelect();
                updateDashboardStats();
            })
            .catch(error => {
                console.error('Error loading contacts:', error);
                // Fallback to sample data
                loadSampleContacts();
            });
        }

        function loadSampleContacts() {
            const sampleContacts = [{
                    id: 'sample_1',
                    name: 'John Doe',
                    phone: '+1234567890',
                    email: 'john@example.com'
                },
                {
                    id: 'sample_2',
                    name: 'Jane Smith',
                    phone: '+1234567891',
                    email: 'jane@example.com'
                },
                {
                    id: 'sample_3',
                    name: 'Bob Johnson',
                    phone: '+1234567892',
                    email: 'bob@example.com'
                },
                {
                    id: 'sample_4',
                    name: 'Alice Wilson',
                    phone: '+1234567893',
                    email: 'alice@example.com'
                },
                {
                    id: 'sample_5',
                    name: 'Charlie Brown',
                    phone: '+1234567894',
                    email: 'charlie@example.com'
                }
            ];

            contacts = [...sampleContacts];
            renderContacts();
            renderChatContacts();
            populateRecipientSelect();
            updateDashboardStats();
        }

        function renderContacts() {
            const contactsList = document.getElementById('contactsList');

            if (contacts.length === 0) {
                contactsList.innerHTML = `
                    <div class="text-center text-muted p-4">
                        <i class="fas fa-address-book fa-3x mb-3"></i>
                        <p>No contacts yet. Add some contacts to get started!</p>
                    </div>
                `;
                return;
            }

            contactsList.innerHTML = contacts.map(contact => `
                <div class="contact-item d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold">${contact.name}</div>
                        <div class="text-muted small">${contact.phone}</div>
                        ${contact.email ? `<div class="text-muted small">${contact.email}</div>` : ''}
                    </div>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteContact('${contact.id}')">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `).join('');
        }

        function renderChatContacts() {
            const chatContactsList = document.getElementById('chatContactsList');

            if (contacts.length === 0) {
                chatContactsList.innerHTML = `
                    <div class="text-center text-muted p-4">
                        <p>No contacts available</p>
                    </div>
                `;
                return;
            }

            chatContactsList.innerHTML = contacts.map(contact => `
                <div class="contact-item ${currentChatContact?.id === contact.id ? 'active' : ''}" 
                     onclick="selectChatContact('${contact.id}')">
                    <div class="fw-bold">${contact.name}</div>
                    <div class="text-muted small">${contact.phone}</div>
                </div>
            `).join('');
        }

        function populateRecipientSelect() {
            const select = document.getElementById('recipientSelect');
            select.innerHTML = contacts.map(contact =>
                `<option value="${contact.id}">${contact.name} (${contact.phone})</option>`
            ).join('');
        }

        function selectChatContact(contactId) {
            currentChatContact = contacts.find(c => c.id == contactId);
            if (!currentChatContact) return;

            document.getElementById('chatContactName').innerHTML =
                `<i class="fas fa-comment me-2"></i>${currentChatContact.name}`;

            document.getElementById('chatInput').disabled = false;
            document.getElementById('sendChatBtn').disabled = false;

            renderChatContacts();
            loadChatHistory();
        }

        function loadChatHistory() {
            if (!currentChatContact) return;

            const messages = chatHistory[currentChatContact.id] || [];
            const chatMessages = document.getElementById('chatMessages');

            if (messages.length === 0) {
                chatMessages.innerHTML = `
                    <div class="text-center text-muted">
                        <i class="fas fa-comment fa-2x mb-2"></i>
                        <p>Start a conversation with ${currentChatContact.name}</p>
                    </div>
                `;
                return;
            }

            chatMessages.innerHTML = messages.map(msg => `
                <div class="message ${msg.type === 'sent' ? 'sent' : msg.type === 'ai' ? 'ai-generated' : 'received'}">
                    <div class="mb-1">${msg.text}</div>
                    <div class="small opacity-75">${new Date(msg.timestamp).toLocaleTimeString()}</div>
                    ${msg.type === 'ai' ? '<div class="small opacity-75"><i class="fas fa-robot me-1"></i>AI Generated</div>' : ''}
                </div>
            `).join('');

            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        function sendChatMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();

            if (!message || !currentChatContact) return;

            // Add message to history
            if (!chatHistory[currentChatContact.id]) {
                chatHistory[currentChatContact.id] = [];
            }

            chatHistory[currentChatContact.id].push({
                type: 'sent',
                text: message,
                timestamp: Date.now()
            });

            input.value = '';
            loadChatHistory();

            // Simulate AI auto-reply if enabled
            if (document.getElementById('aiAutoReply').checked) {
                setTimeout(() => {
                    const aiResponse = generateAIResponse(message);
                    chatHistory[currentChatContact.id].push({
                        type: 'ai',
                        text: aiResponse,
                        timestamp: Date.now()
                    });
                    aiRepliesCount++;
                    updateDashboardStats();
                    loadChatHistory();
                }, 1000);
            }

            sentMessages++;
            updateDashboardStats();
        }

        function generateAIResponse(userMessage) {
            const responses = {
                greeting: [
                    "Hello! How can I help you today?",
                    "Hi there! What can I do for you?",
                    "Hey! Great to hear from you!"
                ],
                question: [
                    "That's a great question! Let me think about that.",
                    "I understand what you're asking. Here's what I think...",
                    "Thanks for asking! Based on what you've said..."
                ],
                thanks: [
                    "You're very welcome!",
                    "Happy to help!",
                    "My pleasure!"
                ],
                default: [
                    "I see what you mean. That's interesting!",
                    "Thanks for sharing that with me.",
                    "I appreciate you letting me know.",
                    "That makes sense to me."
                ]
            };

            const lowerMessage = userMessage.toLowerCase();

            if (lowerMessage.includes('hello') || lowerMessage.includes('hi') || lowerMessage.includes('hey')) {
                return responses.greeting[Math.floor(Math.random() * responses.greeting.length)];
            } else if (lowerMessage.includes('?') || lowerMessage.includes('how') || lowerMessage.includes('what')) {
                return responses.question[Math.floor(Math.random() * responses.question.length)];
            } else if (lowerMessage.includes('thank') || lowerMessage.includes('thanks')) {
                return responses.thanks[Math.floor(Math.random() * responses.thanks.length)];
            } else {
                return responses.default[Math.floor(Math.random() * responses.default.length)];
            }
        }

        function generateAISuggestion() {
            const tone = document.getElementById('messageTone').value;
            const suggestions = {
                friendly: [
                    "Hey there! Hope you're having a wonderful day! 😊",
                    "Hi! Just wanted to reach out and say hello!",
                    "Hope all is well with you! Let's catch up soon!"
                ],
                formal: [
                    "Dear valued customer, we hope this message finds you well.",
                    "We would like to inform you about our latest updates.",
                    "Thank you for your continued support and partnership."
                ],
                promotional: [
                    "🎉 Special offer just for you! Limited time only!",
                    "Don't miss out on our exclusive deals - act now!",
                    "Save big with our latest promotions! Check it out!"
                ]
            };

            const suggestion = suggestions[tone][Math.floor(Math.random() * suggestions[tone].length)];
            document.getElementById('bulkMessage').value = suggestion;
            document.getElementById('messageLength').textContent = suggestion.length;
        }

        function generateChatSuggestion() {
            const suggestions = [
                "Thanks for reaching out! How can I help you today?",
                "I hope you're doing well! What's on your mind?",
                "Great to hear from you! Let me know if you need anything.",
                "How's everything going on your end?",
                "I'd be happy to help you with that!"
            ];

            const suggestion = suggestions[Math.floor(Math.random() * suggestions.length)];
            document.getElementById('chatInput').value = suggestion;
        }

        function selectAllContacts() {
            const select = document.getElementById('recipientSelect');
            for (let option of select.options) {
                option.selected = true;
            }
        }

        function sendBulkSMS() {
            const message = document.getElementById('bulkMessage').value.trim();
            const recipientSelect = document.getElementById('recipientSelect');
            const selectedOptions = Array.from(recipientSelect.selectedOptions);

            if (!message) {
                showToast('Please enter a message', 'error');
                return;
            }

            if (selectedOptions.length === 0) {
                showToast('Please select at least one recipient', 'error');
                return;
            }

            const recipients = selectedOptions.map(option => {
                const contactId = option.value;
                return contacts.find(c => c.id == contactId);
            });

            startBulkSending(message, recipients);
        }

        function startBulkSending(message, recipients) {
            const progressCard = document.getElementById('progressCard');
            const progressBar = document.getElementById('sendProgress');
            const progressText = document.getElementById('progressText');
            const progressCount = document.getElementById('progressCount');
            const spinner = document.getElementById('sendingSpinner');

            progressCard.classList.remove('d-none');
            spinner.classList.remove('d-none');

            let sent = 0;
            const total = recipients.length;

            progressCount.textContent = `${sent}/${total}`;
            progressText.textContent = 'Sending messages...';

            const sendInterval = setInterval(() => {
                if (sent < total) {
                    const recipient = recipients[sent];

                    // Simulate sending
                    setTimeout(() => {
                        sent++;
                        const progress = (sent / total) * 100;
                        progressBar.style.width = progress + '%';
                        progressCount.textContent = `${sent}/${total}`;

                        // Add to delivery log
                        addToDeliveryLog(recipient, message, 'delivered');

                        if (sent === total) {
                            clearInterval(sendInterval);
                            progressText.textContent = 'All messages sent successfully!';
                            spinner.classList.add('d-none');

                            setTimeout(() => {
                                progressCard.classList.add('d-none');
                                showToast(`Successfully sent ${total} messages!`);
                            }, 2000);

                            sentMessages += total;
                            updateDashboardStats();

                            // Reset form
                            document.getElementById('bulkMessage').value = '';
                            document.getElementById('messageLength').textContent = '0';
                            document.getElementById('recipientSelect').selectedIndex = -1;
                        }
                    }, Math.random() * 1000 + 500);
                }
            }, 800);
        }

        function addToDeliveryLog(recipient, message, status) {
            const deliveryLog = document.getElementById('deliveryLog');

            if (deliveryLog.innerHTML.includes('No messages sent yet')) {
                deliveryLog.innerHTML = '';
            }

            const statusColor = status === 'delivered' ? 'success' : status === 'failed' ? 'danger' : 'warning';
            const statusIcon = status === 'delivered' ? 'check-circle' : status === 'failed' ? 'times-circle' : 'clock';

            const logEntry = document.createElement('div');
            logEntry.className = 'border-bottom pb-2 mb-2';
            logEntry.innerHTML = `
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="fw-bold">${recipient.name}</div>
                        <div class="text-muted small">${recipient.phone}</div>
                        <div class="small text-truncate" style="max-width: 200px;">${message}</div>
                    </div>
                    <span class="badge bg-${statusColor}">
                        <i class="fas fa-${statusIcon} me-1"></i>${status}
                    </span>
                </div>
                <div class="text-muted small">${new Date().toLocaleTimeString()}</div>
            `;

            deliveryLog.insertBefore(logEntry, deliveryLog.firstChild);
        }

        function deleteContact(contactId) {
            if (confirm('Are you sure you want to delete this contact?')) {
                // Send delete request to PHP backend
                const formData = new FormData();
                formData.append('deleteContact', '1');
                formData.append('contactId', contactId);

                fetch('../../app/contacts/delete-contact.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(data => {
                    if (data.includes('success') || !data.includes('error')) {
                        // Remove from local array
                        contacts = contacts.filter(c => c.id != contactId);
                        renderContacts();
                        renderChatContacts();
                        populateRecipientSelect();
                        updateDashboardStats();
                        showToast('Contact deleted successfully!');
                        
                        // If this was the current chat contact, clear the chat
                        if (currentChatContact && currentChatContact.id == contactId) {
                            currentChatContact = null;
                            document.getElementById('chatContactName').innerHTML = 
                                '<i class="fas fa-comment me-2"></i>Select a contact';
                            document.getElementById('chatInput').disabled = true;
                            document.getElementById('sendChatBtn').disabled = true;
                            document.getElementById('chatMessages').innerHTML = `
                                <div class="text-center text-muted">
                                    <i class="fas fa-comments fa-3x mb-3"></i>
                                    <p>Select a contact to start chatting</p>
                                </div>
                            `;
                        }
                    } else {
                        showToast('Error deleting contact. Please try again.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Network error. Please try again.', 'error');
                });
            }
        }

        function filterContacts() {
            const searchTerm = document.getElementById('contactSearch').value.toLowerCase();
            const filteredContacts = contacts.filter(contact =>
                contact.name.toLowerCase().includes(searchTerm) ||
                contact.phone.includes(searchTerm) ||
                (contact.email && contact.email.toLowerCase().includes(searchTerm))
            );

            const contactsList = document.getElementById('contactsList');
            if (filteredContacts.length === 0) {
                contactsList.innerHTML = `
                    <div class="text-center text-muted p-4">
                        <i class="fas fa-search fa-2x mb-2"></i>
                        <p>No contacts found</p>
                    </div>
                `;
                return;
            }

            contactsList.innerHTML = filteredContacts.map(contact => `
                <div class="contact-item d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold">${contact.name}</div>
                        <div class="text-muted small">${contact.phone}</div>
                        ${contact.email ? `<div class="text-muted small">${contact.email}</div>` : ''}
                    </div>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteContact('${contact.id}')">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `).join('');
        }

        function filterChatContacts() {
            const searchTerm = document.getElementById('chatSearch').value.toLowerCase();
            const filteredContacts = contacts.filter(contact =>
                contact.name.toLowerCase().includes(searchTerm) ||
                contact.phone.includes(searchTerm)
            );

            const chatContactsList = document.getElementById('chatContactsList');
            if (filteredContacts.length === 0) {
                chatContactsList.innerHTML = `
                    <div class="text-center text-muted p-4">
                        <p>No contacts found</p>
                    </div>
                `;
                return;
            }

            chatContactsList.innerHTML = filteredContacts.map(contact => `
                <div class="contact-item ${currentChatContact?.id === contact.id ? 'active' : ''}" 
                     onclick="selectChatContact('${contact.id}')">
                    <div class="fw-bold">${contact.name}</div>
                    <div class="text-muted small">${contact.phone}</div>
                </div>
            `).join('');
        }

        function importCSV() {
            const fileInput = document.getElementById('csvFile');
            const file = fileInput.files[0];

            if (!file) {
                showToast('Please select a CSV file', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('csvFile', file);
            formData.append('importCSV', '1');

            fetch('../../app/contacts/import-csv.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(`Successfully imported ${data.imported} contacts!`);
                    fileInput.value = '';
                    loadContactsFromDB(); // Reload contacts from database
                } else {
                    showToast(data.message || 'Error importing CSV file', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Network error during import. Please try again.', 'error');
            });
        }

        function updateDashboardStats() {
            document.getElementById('totalSent').textContent = sentMessages;
            document.getElementById('aiReplies').textContent = aiRepliesCount;
            document.getElementById('totalContacts').textContent = contacts.length;
            document.getElementById('pendingMessages').textContent = pendingCount;

            // Update recent activity
            const recentActivity = document.getElementById('recentActivity');
            const activities = [];

            if (sentMessages > 0) {
                activities.push(`<div class="d-flex justify-content-between">
                    <span><i class="fas fa-paper-plane text-primary me-2"></i>Messages sent</span>
                    <span class="fw-bold">${sentMessages}</span>
                </div>`);
            }

            if (aiRepliesCount > 0) {
                activities.push(`<div class="d-flex justify-content-between">
                    <span><i class="fas fa-robot text-success me-2"></i>AI replies generated</span>
                    <span class="fw-bold">${aiRepliesCount}</span>
                </div>`);
            }

            if (contacts.length > 0) {
                activities.push(`<div class="d-flex justify-content-between">
                    <span><i class="fas fa-users text-warning me-2"></i>Total contacts</span>
                    <span class="fw-bold">${contacts.length}</span>
                </div>`);
            }

            if (activities.length > 0) {
                recentActivity.innerHTML = activities.join('<hr class="my-2">');
            } else {
                recentActivity.innerHTML = '<div class="text-muted text-center">No recent activity</div>';
            }
        }

        function switchTab(tabId) {
            const tab = document.getElementById(tabId + '-tab');
            if (tab) {
                tab.click();
            }
        }

        function showToast(message, type = 'success') {
            const toastId = type === 'success' ? 'successToast' : 'errorToast';
            const messageId = type === 'success' ? 'toastMessage' : 'errorToastMessage';
            
            const toast = document.getElementById(toastId);
            const toastMessage = document.getElementById(messageId);

            toastMessage.textContent = message;

            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();
        }

        // Update footer timestamp
        function updateFooterTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString();
            const lastUpdated = document.getElementById('lastUpdated');
            if (lastUpdated) {
                lastUpdated.textContent = timeString;
            }
        }

        // Update footer time every minute
        setInterval(updateFooterTime, 60000);
        updateFooterTime(); // Initial call

        // Check for URL parameters to show success/error messages
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            
            if (urlParams.get('success') === 'contact_added') {
                showToast('Contact added successfully!', 'success');
                // Switch to contacts tab to show the result
                switchTab('contacts');
            } else if (urlParams.get('error') === 'contact_exists') {
                showToast('Contact with this phone number already exists!', 'error');
                switchTab('contacts');
            } else if (urlParams.get('error') === 'contact_failed') {
                showToast('Failed to add contact. Please try again.', 'error');
                switchTab('contacts');
            } else if (urlParams.get('success') === 'contact_deleted') {
                showToast('Contact deleted successfully!', 'success');
                switchTab('contacts');
            } else if (urlParams.get('success') === 'csv_imported') {
                const imported = urlParams.get('count') || 'multiple';
                showToast(`Successfully imported ${imported} contacts!`, 'success');
                switchTab('contacts');
            }
            
            // Clean up URL parameters
            if (urlParams.has('success') || urlParams.has('error')) {
                const cleanUrl = window.location.pathname;
                window.history.replaceState({}, document.title, cleanUrl);
            }
        });

        // Auto-refresh contacts every 30 seconds to stay in sync with database
        setInterval(function() {
            if (document.visibilityState === 'visible') {
                loadContactsFromDB();
            }
        }, 30000);

        // Handle page visibility changes to refresh when user returns
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                loadContactsFromDB();
            }
        });

        // Enhanced CSV import with better error handling
        function validateCSVData(csvText) {
            const lines = csvText.split('\n');
            const validContacts = [];
            const errors = [];

            for (let i = 1; i < lines.length; i++) { // Skip header
                const line = lines[i].trim();
                if (line) {
                    const fields = line.split(',').map(s => s.trim().replace(/"/g, ''));
                    const [name, phone, email] = fields;
                    
                    if (!name || !phone) {
                        errors.push(`Line ${i + 1}: Missing name or phone number`);
                        continue;
                    }
                    
                    // Basic phone validation
                    const phoneRegex = /^[\+]?[0-9\s\-\(\)]{10,}$/;
                    if (!phoneRegex.test(phone)) {
                        errors.push(`Line ${i + 1}: Invalid phone number format`);
                        continue;
                    }
                    
                    // Basic email validation if provided
                    if (email) {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(email)) {
                            errors.push(`Line ${i + 1}: Invalid email format`);
                            continue;
                        }
                    }
                    
                    validContacts.push({ name, phone, email: email || '' });
                }
            }

            return { validContacts, errors };
        }

        // Utility function to format phone numbers
        function formatPhoneNumber(phone) {
            // Remove all non-numeric characters except +
            const cleaned = phone.replace(/[^\d\+]/g, '');
            
            // Add + if not present and starts with country code
            if (!cleaned.startsWith('+') && cleaned.length > 10) {
                return '+' + cleaned;
            }
            
            return cleaned;
        }

        // Add refresh button functionality
        function refreshContacts() {
            const refreshBtn = document.createElement('button');
            refreshBtn.className = 'btn btn-outline-secondary btn-sm';
            refreshBtn.innerHTML = '<i class="fas fa-sync-alt"></i>';
            refreshBtn.onclick = function() {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                loadContactsFromDB();
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-sync-alt"></i>';
                }, 1000);
            };
            
            return refreshBtn;
        }

        // Enhanced error handling for network issues
        function handleNetworkError(error, operation) {
            console.error(`Network error during ${operation}:`, error);
            
            if (error.name === 'TypeError' && error.message.includes('fetch')) {
                showToast('Unable to connect to server. Please check your connection.', 'error');
            } else if (error.name === 'AbortError') {
                showToast('Request timed out. Please try again.', 'error');
            } else {
                showToast(`Error during ${operation}. Please try again.`, 'error');
            }
        }

        // Add keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + Enter to send bulk SMS
            if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                const activeTab = document.querySelector('.tab-pane.active');
                if (activeTab && activeTab.id === 'bulk-sms') {
                    e.preventDefault();
                    sendBulkSMS();
                }
            }
            
            // Escape key to clear current selections
            if (e.key === 'Escape') {
                const recipientSelect = document.getElementById('recipientSelect');
                if (recipientSelect) {
                    recipientSelect.selectedIndex = -1;
                }
            }
        });

        // Initialize tooltips for better UX
        function initializeTooltips() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }

        // Call tooltip initialization after DOM loads
        setTimeout(initializeTooltips, 500);
    </script>
</body>

</html>