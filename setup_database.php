<?php
// Hospital Management System - Database Setup Script
// Run this file in browser: http://localhost/Hospital/setup_database.php

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🏥 Hospital Database Setup</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }
        h1 {
            color: #065f46;
            margin-bottom: 10px;
            font-size: 2rem;
        }
        .subtitle {
            color: #6b7280;
            margin-bottom: 30px;
            font-size: 0.95rem;
        }
        .status-box {
            background: #f3f4f6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #3b82f6;
        }
        .status-item {
            display: flex;
            align-items: center;
            margin: 10px 0;
            font-size: 0.95rem;
        }
        .status-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-weight: bold;
            color: white;
        }
        .icon-pending {
            background: #9ca3af;
        }
        .icon-success {
            background: #10b981;
        }
        .icon-error {
            background: #ef4444;
        }
        .icon-loading {
            background: #f59e0b;
            animation: pulse 1s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .button-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }
        button {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        .btn-primary:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }
        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }
        .btn-secondary:hover {
            background: #d1d5db;
        }
        .btn-full {
            grid-column: 1 / -1;
        }
        .log-box {
            background: #1f2937;
            color: #10b981;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            max-height: 300px;
            overflow-y: auto;
            line-height: 1.5;
        }
        .log-line {
            margin: 5px 0;
        }
        .log-error {
            color: #ef4444;
        }
        .log-success {
            color: #10b981;
        }
        .log-info {
            color: #3b82f6;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 15px;
        }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }
        .alert-info {
            background: #dbeafe;
            border-color: #3b82f6;
            color: #1e40af;
        }
        .alert-success {
            background: #dcfce7;
            border-color: #10b981;
            color: #166534;
        }
        .alert-error {
            background: #fee2e2;
            border-color: #ef4444;
            color: #991b1b;
        }
        .config-info {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 0.9rem;
            font-family: 'Courier New', monospace;
        }
        .next-steps {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            border-left: 4px solid #f59e0b;
        }
        .next-steps h3 {
            color: #92400e;
            margin-bottom: 10px;
        }
        .next-steps ol {
            color: #78350f;
            margin-left: 20px;
        }
        .next-steps li {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏥 Hospital Management System</h1>
        <p class="subtitle">Database Setup & Configuration</p>

        <div class="section">
            <div class="section-title">📋 Setup Status</div>
            <div class="status-box">
                <div class="status-item">
                    <div class="status-icon icon-pending" id="status-php">✓</div>
                    <span id="status-php-text">PHP: Checking...</span>
                </div>
                <div class="status-item">
                    <div class="status-icon icon-pending" id="status-mysql">⟳</div>
                    <span id="status-mysql-text">MySQL: Checking...</span>
                </div>
                <div class="status-item">
                    <div class="status-icon icon-pending" id="status-db">?</div>
                    <span id="status-db-text">Database: Not checked</span>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="section-title">⚙️ Database Configuration</div>
            <div class="config-info">
                <div><strong>Host:</strong> localhost</div>
                <div><strong>User:</strong> root</div>
                <div><strong>Password:</strong> (empty)</div>
                <div><strong>Database:</strong> hospital_management</div>
            </div>
            <p style="color: #6b7280; font-size: 0.9rem;">These are default XAMPP settings. Update config.php to change.</p>
        </div>

        <div class="section">
            <div class="section-title">🚀 Setup Actions</div>
            <div class="button-group">
                <button class="btn-primary" onclick="checkSetup()">Check Setup</button>
                <button class="btn-primary" onclick="testConnection()">Test Connection</button>
            </div>
            <button class="btn-primary btn-full" onclick="setupDatabase()" id="setupBtn" disabled>
                Create Database & Tables
            </button>
        </div>

        <div class="section">
            <div class="section-title">📝 Setup Log</div>
            <div class="log-box" id="logBox">
                <div class="log-line log-info">Waiting for action...</div>
            </div>
        </div>

        <div id="alertBox"></div>

        <div id="nextStepsBox"></div>
    </div>

    <script>
        function addLog(message, type = 'info') {
            const logBox = document.getElementById('logBox');
            const line = document.createElement('div');
            line.className = `log-line log-${type}`;
            line.textContent = '[' + new Date().toLocaleTimeString() + '] ' + message;
            logBox.appendChild(line);
            logBox.scrollTop = logBox.scrollHeight;
        }

        function setStatus(id, text, type) {
            const icon = document.getElementById(`status-${id}`);
            const textEl = document.getElementById(`status-${id}-text`);
            
            const icons = {
                'pending': '⟳',
                'success': '✓',
                'error': '✗',
                'warning': '⚠'
            };
            
            icon.textContent = icons[type] || '?';
            icon.className = `status-icon icon-${type}`;
            textEl.textContent = text;
        }

        function showAlert(message, type) {
            const alertBox = document.getElementById('alertBox');
            alertBox.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
        }

        async function checkSetup() {
            addLog('Checking system setup...');
            
            // Check PHP
            setStatus('php', 'PHP: ' + PHP_VERSION, 'success');
            addLog('✓ PHP version: ' + PHP_VERSION);

            // Test connection
            await testConnection();
        }

        async function testConnection() {
            addLog('Testing MySQL connection...');
            setStatus('mysql', 'MySQL: Testing...', 'loading');

            try {
                const response = await fetch('test_database_connection.php');
                const data = await response.json();

                if (data.success) {
                    setStatus('mysql', 'MySQL: ✓ Connected', 'success');
                    addLog('✓ MySQL connection successful');
                    
                    // Check database
                    checkDatabase(data);
                } else {
                    setStatus('mysql', 'MySQL: ✗ Failed', 'error');
                    addLog('✗ Connection failed: ' + data.message, 'error');
                    showAlert(
                        '<strong>Connection Error:</strong> ' + data.message + 
                        '<br><br>Make sure:<br>• Apache is running<br>• MySQL is running<br>• XAMPP services are started',
                        'error'
                    );
                }
            } catch (error) {
                setStatus('mysql', 'MySQL: ✗ Error', 'error');
                addLog('✗ Error: ' + error.message, 'error');
            }
        }

        function checkDatabase(data) {
            if (data.database_exists) {
                setStatus('db', 'Database: ✓ Exists', 'success');
                addLog('✓ Database exists with ' + data.table_count + ' tables');
                document.getElementById('setupBtn').disabled = false;
                showAlert(
                    '<strong>Database Already Exists</strong><br>' +
                    'Click "Create Database & Tables" to reset and use sample data.',
                    'warning'
                );
            } else {
                setStatus('db', 'Database: ✗ Not found', 'warning');
                addLog('⚠ Database does not exist - will be created');
                document.getElementById('setupBtn').disabled = false;
                showAlert(
                    'Database will be created with sample data for testing.',
                    'info'
                );
            }
        }

        async function setupDatabase() {
            if (!confirm('This will reset the database. All data will be lost!\n\nContinue?')) {
                addLog('Setup cancelled by user');
                return;
            }

            addLog('Starting database setup...');
            document.getElementById('setupBtn').disabled = true;

            try {
                const response = await fetch('execute_database_setup.php', {
                    method: 'POST'
                });
                const data = await response.json();

                if (data.success) {
                    addLog('✓ Database setup completed successfully!', 'success');
                    showAlert(
                        '<strong>✓ Success!</strong><br>' +
                        'Database has been created with ' + data.tables_created + ' tables and sample data.',
                        'success'
                    );
                    
                    showNextSteps();
                } else {
                    addLog('✗ Setup failed: ' + data.message, 'error');
                    showAlert(
                        '<strong>✗ Setup Failed</strong><br>' + data.message,
                        'error'
                    );
                }
            } catch (error) {
                addLog('✗ Error: ' + error.message, 'error');
                showAlert(
                    '<strong>✗ Error</strong><br>' + error.message,
                    'error'
                );
            } finally {
                document.getElementById('setupBtn').disabled = false;
            }
        }

        function showNextSteps() {
            const nextStepsBox = document.getElementById('nextStepsBox');
            nextStepsBox.innerHTML = `
                <div class="next-steps">
                    <h3>📝 Next Steps</h3>
                    <ol>
                        <li>✓ Database setup complete</li>
                        <li>Go to <strong>ambulance_setup.php</strong> to add ambulances and drivers</li>
                        <li>Login to <strong>login.php</strong> as:
                            <ul style="margin-left: 20px; margin-top: 5px;">
                                <li><strong>Email:</strong> admin@hospital.com</li>
                                <li><strong>Password:</strong> admin123</li>
                            </ul>
                        </li>
                        <li>Explore the dashboards and test features</li>
                    </ol>
                    <div style="margin-top: 15px;">
                        <a href="ambulance_setup.php" style="
                            display: inline-block;
                            background: #f59e0b;
                            color: white;
                            padding: 10px 20px;
                            text-decoration: none;
                            border-radius: 6px;
                            margin-right: 10px;
                        ">Go to Ambulance Setup →</a>
                        <a href="login.php" style="
                            display: inline-block;
                            background: #3b82f6;
                            color: white;
                            padding: 10px 20px;
                            text-decoration: none;
                            border-radius: 6px;
                        ">Go to Login →</a>
                    </div>
                </div>
            `;
        }

        // Auto-check on page load
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(checkSetup, 500);
        });

        // Display PHP version
        const PHP_VERSION = '<?php echo phpversion(); ?>';
    </script>
</body>
</html>
