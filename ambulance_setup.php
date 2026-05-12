<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambulance Service Setup Tool</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .setup-container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .success-msg { color: #10b981; margin: 1rem 0; padding: 1rem; background: #d1fae5; border-radius: 8px; }
        .error-msg { color: #dc2626; margin: 1rem 0; padding: 1rem; background: #fee2e2; border-radius: 8px; }
        .status { margin: 1rem 0; padding: 1rem; background: #f3f4f6; border-radius: 8px; }
    </style>
</head>
<body style="background: #f9fafb;">
    <div class="setup-container">
        <h1 style="color: #065f46; margin-bottom: 0.5rem;">🚑 Ambulance Service Setup Tool</h1>
        <p style="color: var(--text-light); margin-bottom: 2rem;">Quick setup for testing ambulance features. Uses sample data.</p>

        <div id="setupStatus"></div>

        <div style="margin-bottom: 2rem;">
            <h2 style="color: #0891b2; font-size: 1.3rem; margin-bottom: 1rem;">Current Status</h2>
            <div id="currentStatus">Checking...</div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 2rem;">
            <button onclick="addSampleAmbulances()" class="btn btn-primary" style="padding: 1rem;">
                ➕ Add Sample Ambulances
            </button>
            <button onclick="addSampleDrivers()" class="btn btn-primary" style="padding: 1rem;">
                ➕ Add Sample Drivers
            </button>
        </div>

        <div style="margin-bottom: 2rem;">
            <h2 style="color: #0891b2; font-size: 1.3rem; margin-bottom: 1rem;">Ambulances</h2>
            <div id="ambulancesList">Loading...</div>
        </div>

        <div style="margin-bottom: 2rem;">
            <h2 style="color: #0891b2; font-size: 1.3rem; margin-bottom: 1rem;">Drivers</h2>
            <div id="driversList">Loading...</div>
        </div>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="dashboard_admin.php" class="btn btn-secondary" style="display: inline-block;">Back to Dashboard</a>
        </div>
    </div>

    <script src="assets/js/common.js"></script>
    <script>
        async function checkStatus() {
            const ambulances = await API.get('/ambulance_management.php?action=list_ambulances');
            const drivers = await API.get('/ambulance_management.php?action=list_drivers');

            let html = '<table><tr><td><strong>Ambulances:</strong></td><td>' + 
                (ambulances.success ? ambulances.data.length + ' found' : '0 found') + '</td></tr>';
            html += '<tr><td><strong>Drivers:</strong></td><td>' + 
                (drivers.success ? drivers.data.length + ' found' : '0 found') + '</td></tr></table>';
            
            document.getElementById('currentStatus').innerHTML = html;
            await loadAmbulances();
            await loadDrivers();
        }

        async function addSampleAmbulances() {
            const samples = [
                { ambulance_number: 'AMB-004', registration_number: 'DH-01-AB-0004', equipment: 'Oxygen, Stretcher, First Aid Kit', capacity: 2 },
                { ambulance_number: 'AMB-005', registration_number: 'DH-01-AB-0005', equipment: 'Oxygen, Stretcher, Defibrillator', capacity: 2 }
            ];

            for (const amb of samples) {
                const result = await API.post('/ambulance_management.php?action=add_ambulance', amb);
                if (!result.success) {
                    showError('Failed: ' + result.message);
                    return;
                }
            }
            
            showSuccess('✅ Sample ambulances added!');
            await loadAmbulances();
        }

        async function addSampleDrivers() {
            const samples = [
                { name: 'Habib Rahman', phone: '01712345679', license_number: 'DL0012349' },
                { name: 'Sumon Ahmed', phone: '01812345679', license_number: 'DL0012350' }
            ];

            for (const drv of samples) {
                const result = await API.post('/ambulance_management.php?action=add_driver', drv);
                if (!result.success) {
                    showError('Failed: ' + result.message);
                    return;
                }
            }
            
            showSuccess('✅ Sample drivers added!');
            await loadDrivers();
        }

        async function loadAmbulances() {
            const result = await API.get('/ambulance_management.php?action=list_ambulances');
            const list = document.getElementById('ambulancesList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p>No ambulances. <button onclick="addSampleAmbulances()" class="btn btn-small btn-primary">Add sample data</button></p>';
                return;
            }

            let html = '<table style="width: 100%; border-collapse: collapse;"><thead><tr style="background: #f3f4f6;"><th style="padding: 0.75rem; text-align: left; border: 1px solid #e5e7eb;">Number</th><th style="padding: 0.75rem; text-align: left; border: 1px solid #e5e7eb;">Registration</th><th style="padding: 0.75rem; text-align: left; border: 1px solid #e5e7eb;">Status</th><th style="padding: 0.75rem; text-align: left; border: 1px solid #e5e7eb;">Capacity</th></tr></thead><tbody>';
            
            result.data.forEach(amb => {
                html += `<tr><td style="padding: 0.75rem; border: 1px solid #e5e7eb;"><strong>${amb.ambulance_number}</strong></td><td style="padding: 0.75rem; border: 1px solid #e5e7eb;">${amb.registration_number}</td><td style="padding: 0.75rem; border: 1px solid #e5e7eb;"><span style="background: #10b981; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.85rem;">${amb.status}</span></td><td style="padding: 0.75rem; border: 1px solid #e5e7eb;">${amb.capacity} patients</td></tr>`;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        async function loadDrivers() {
            const result = await API.get('/ambulance_management.php?action=list_drivers');
            const list = document.getElementById('driversList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p>No drivers. <button onclick="addSampleDrivers()" class="btn btn-small btn-primary">Add sample data</button></p>';
                return;
            }

            let html = '<table style="width: 100%; border-collapse: collapse;"><thead><tr style="background: #f3f4f6;"><th style="padding: 0.75rem; text-align: left; border: 1px solid #e5e7eb;">Name</th><th style="padding: 0.75rem; text-align: left; border: 1px solid #e5e7eb;">Phone</th><th style="padding: 0.75rem; text-align: left; border: 1px solid #e5e7eb;">License</th><th style="padding: 0.75rem; text-align: left; border: 1px solid #e5e7eb;">Status</th></tr></thead><tbody>';
            
            result.data.forEach(drv => {
                const statusBg = drv.is_available ? '#10b981' : '#f59e0b';
                html += `<tr><td style="padding: 0.75rem; border: 1px solid #e5e7eb;"><strong>${drv.name}</strong></td><td style="padding: 0.75rem; border: 1px solid #e5e7eb;">${drv.phone}</td><td style="padding: 0.75rem; border: 1px solid #e5e7eb;">${drv.license_number}</td><td style="padding: 0.75rem; border: 1px solid #e5e7eb;"><span style="background: ${statusBg}; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.85rem;">${drv.is_available ? 'Available' : 'Busy'}</span></td></tr>`;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        function showSuccess(msg) {
            const div = document.createElement('div');
            div.className = 'success-msg';
            div.textContent = msg;
            document.getElementById('setupStatus').appendChild(div);
            setTimeout(() => div.remove(), 3000);
        }

        function showError(msg) {
            const div = document.createElement('div');
            div.className = 'error-msg';
            div.textContent = msg;
            document.getElementById('setupStatus').appendChild(div);
            setTimeout(() => div.remove(), 5000);
        }

        // Load on page load
        document.addEventListener('DOMContentLoaded', checkStatus);
    </script>
</body>
</html>
