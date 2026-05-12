<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ABC Hospital</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>🏥 ABC Hospital - Admin</h1>
                </div>
                <div class="user-info">
                    <span style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); padding: 0.5rem 1rem; border-radius: 20px; color: white; font-weight: 700;">Administrator</span>
                    <button onclick="logout()" class="btn btn-small btn-danger">Logout</button>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <h2 style="color: white; margin-bottom: 1.5rem; font-size: 2rem; font-weight: 700;">Admin Control Panel</h2>
        
        <div class="dashboard-grid">
            <div class="stat-card stat-blue">
                <div class="stat-number" id="totalDoctors">0</div>
                <div class="stat-label">Total Doctors</div>
            </div>
            <div class="stat-card stat-red">
                <div class="stat-number" id="unverifiedCount">0</div>
                <div class="stat-label">🔔 Pending Approvals</div>
            </div>
            <div class="stat-card stat-green">
                <div class="stat-number" id="totalPatients">0</div>
                <div class="stat-label">Total Patients</div>
            </div>
            <div class="stat-card stat-purple">
                <div class="stat-number" id="shopCount">0</div>
                <div class="stat-label">Active Shops</div>
            </div>
        </div>

        <!-- URGENT: Pending Doctor Approvals Alert -->
        <div id="pendingDoctorsAlert" style="display: none;" class="alert alert-warning">
            <strong>⚠️ ACTION REQUIRED:</strong> <span id="pendingDoctorsCount">0</span> new doctor(s) waiting for your approval! 
            <button onclick="showTab('doctors')" class="btn btn-small btn-primary" style="margin-left: 1rem;">Review Now</button>
        </div>

        <div class="card">
            <div class="tabs">
                <button class="tab active" onclick="showTab('doctors')">
                    👨‍⚕️ Doctors <span id="doctorTabBadge" class="badge" style="display: none; margin-left: 0.5rem;">0</span>
                </button>
                <button class="tab" onclick="showTab('patients')">👥 Patients</button>
                <button class="tab" onclick="showTab('shops')">🏪 Shops</button>
                <button class="tab" onclick="showTab('inventory')">💊 Inventory</button>
                <button class="tab" onclick="showTab('labreports')">📄 Lab Reports</button>
                <button class="tab" onclick="showTab('ambulance')">🚑 Ambulance</button>
            </div>

            <!-- Doctors Tab -->
            <div id="doctors-tab" class="tab-content active">
                <h3>👨‍⚕️ Doctor Management - All Registered Doctors</h3>
                
                <!-- Pending Doctors Section -->
                <div id="pendingDoctorsSection" style="display: none; margin-bottom: 2rem;">
                    <div style="background: linear-gradient(135deg, #fef3c7, #fed7aa); padding: 1.5rem; border-radius: 12px; border-left: 4px solid #f59e0b; margin-bottom: 1rem;">
                        <h4 style="margin: 0 0 1rem 0; color: #92400e;">⏳ Pending Approval (<span id="pendingCount">0</span> doctors)</h4>
                        <p style="margin: 0; color: #78350f;">These doctors are waiting for your verification to start accepting appointments.</p>
                    </div>
                    <div id="pendingDoctorsList"></div>
                </div>

                <!-- All Doctors Section -->
                <h4 style="margin-top: 2rem; margin-bottom: 1rem;">All Registered Doctors</h4>
                <div id="doctorsList">Loading...</div>
            </div>

            <!-- Patients Tab -->
            <div id="patients-tab" class="tab-content">
                <h3>👥 All Registered Patients</h3>
                <div id="patientsList">Loading...</div>
            </div>

            <!-- Shops Tab -->
            <div id="shops-tab" class="tab-content">
                <div class="d-flex justify-between align-center mb-2">
                    <h3>Shop Management</h3>
                    <button onclick="openModal('createShopModal')" class="btn btn-primary" id="createShopBtn">
                        Create Shop
                    </button>
                </div>
                <div id="shopsList">Loading...</div>
            </div>

            <!-- Inventory Tab -->
            <div id="inventory-tab" class="tab-content">
                <h3>Inventory Management</h3>
                <div class="form-group">
                    <label for="shopFilterSelect">Select Shop</label>
                    <select id="shopFilterSelect" onchange="loadInventory()">
                        <option value="">Select a shop</option>
                    </select>
                </div>
                <button onclick="openModal('updateInventoryModal')" class="btn btn-primary mb-2">
                    Update Inventory
                </button>
                <div id="inventoryList">Select a shop to view inventory</div>
            </div>

            <!-- Lab Reports Tab -->
            <div id="labreports-tab" class="tab-content">
                <div class="d-flex justify-between align-center mb-2">
                    <h3>Lab Reports</h3>
                    <button onclick="openModal('uploadReportModal')" class="btn btn-primary">
                        Upload Report
                    </button>
                </div>
                <div id="labReportsList">Loading...</div>
            </div>

            <!-- Ambulance Tab -->
            <div id="ambulance-tab" class="tab-content">
                <div class="d-flex justify-between align-center mb-2">
                    <h3>🚑 Ambulance Management</h3>
                </div>
                
                <!-- Ambulance Requests Section -->
                <div style="margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1rem; color: #065f46;">📋 Active Ambulance Requests</h4>
                    <div id="ambulanceRequestsList">Loading...</div>
                </div>

                <!-- Ambulances Section -->
                <div style="margin-bottom: 2rem;">
                    <div class="d-flex justify-between align-center mb-2">
                        <h4 style="margin-bottom: 0; color: #065f46;">🚗 Fleet Management</h4>
                        <button onclick="openModal('addAmbulanceModal')" class="btn btn-primary btn-small">Add Ambulance</button>
                    </div>
                    <div id="ambulancesList">Loading...</div>
                </div>

                <!-- Drivers Section -->
                <div>
                    <div class="d-flex justify-between align-center mb-2">
                        <h4 style="margin-bottom: 0; color: #065f46;">👨‍💼 Driver Management</h4>
                        <button onclick="openModal('addDriverModal')" class="btn btn-primary btn-small">Add Driver</button>
                    </div>
                    <div id="driversList">Loading...</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Shop Modal -->
    <div id="createShopModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Create Shop</h2>
                <button class="modal-close" onclick="closeModal('createShopModal')">&times;</button>
            </div>
            <form id="createShopForm">
                <div class="form-group">
                    <label for="shopName">Shop Name *</label>
                    <input type="text" id="shopName" required>
                </div>
                <div class="form-group">
                    <label for="shopContact">Contact Number *</label>
                    <input type="tel" id="shopContact" required>
                </div>
                <div class="form-group">
                    <label for="shopAddress">Address *</label>
                    <textarea id="shopAddress" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Create Shop</button>
            </form>
        </div>
    </div>

    <!-- Update Inventory Modal -->
    <div id="updateInventoryModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Update Inventory</h2>
                <button class="modal-close" onclick="closeModal('updateInventoryModal')">&times;</button>
            </div>
            <form id="updateInventoryForm">
                <div class="form-group">
                    <label for="invShopSelect">Shop *</label>
                    <select id="invShopSelect" required>
                        <option value="">Select shop</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="invMedicineSelect">Medicine *</label>
                    <select id="invMedicineSelect" required>
                        <option value="">Select medicine</option>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="invStock">Stock Quantity *</label>
                        <input type="number" id="invStock" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="invPrice">Price (৳) *</label>
                        <input type="number" id="invPrice" step="0.01" min="0" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Update Inventory</button>
            </form>
        </div>
    </div>

    <!-- Upload Lab Report Modal -->
    <div id="uploadReportModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Upload Lab Report</h2>
                <button class="modal-close" onclick="closeModal('uploadReportModal')">&times;</button>
            </div>
            <form id="uploadReportForm">
                <div class="form-group">
                    <label for="reportPatientSelect">Patient *</label>
                    <select id="reportPatientSelect" required>
                        <option value="">Loading patients...</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="reportType">Report Type *</label>
                    <input type="text" id="reportType" placeholder="e.g., Blood Test, X-Ray" required>
                </div>
                <div class="form-group">
                    <label for="reportFile">File (PDF/Image) *</label>
                    <input type="file" id="reportFile" accept=".pdf,.png,.jpg,.jpeg" required>
                </div>
                <div class="form-group">
                    <label for="reportNotes">Notes</label>
                    <textarea id="reportNotes"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Upload Report</button>
            </form>
        </div>
    </div>

    <!-- Add Ambulance Modal -->
    <div id="addAmbulanceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>🚑 Add Ambulance</h2>
                <button class="modal-close" onclick="closeModal('addAmbulanceModal')">&times;</button>
            </div>
            <form id="addAmbulanceForm">
                <div class="form-group">
                    <label for="ambulanceNumber">Ambulance Number *</label>
                    <input type="text" id="ambulanceNumber" placeholder="e.g., AMB-001" required>
                </div>
                <div class="form-group">
                    <label for="registrationNumber">Registration Number *</label>
                    <input type="text" id="registrationNumber" placeholder="e.g., DH-01-AB-1234" required>
                </div>
                <div class="form-group">
                    <label for="ambulanceCapacity">Capacity (number of patients) *</label>
                    <input type="number" id="ambulanceCapacity" min="1" value="2" required>
                </div>
                <div class="form-group">
                    <label for="ambulanceEquipment">Equipment Available</label>
                    <textarea id="ambulanceEquipment" placeholder="e.g., Oxygen, Stretcher, First Aid Kit, Defibrillator"></textarea>
                </div>
                <div class="form-group">
                    <label for="ambulanceNotes">Notes</label>
                    <textarea id="ambulanceNotes" placeholder="Additional information..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Add Ambulance</button>
            </form>
        </div>
    </div>

    <!-- Add Driver Modal -->
    <div id="addDriverModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>👨‍💼 Add Driver</h2>
                <button class="modal-close" onclick="closeModal('addDriverModal')">&times;</button>
            </div>
            <form id="addDriverForm">
                <div class="form-group">
                    <label for="driverName">Driver Name *</label>
                    <input type="text" id="driverName" required>
                </div>
                <div class="form-group">
                    <label for="driverPhone">Phone Number *</label>
                    <input type="tel" id="driverPhone" required>
                </div>
                <div class="form-group">
                    <label for="licenseNumber">License Number *</label>
                    <input type="text" id="licenseNumber" placeholder="e.g., DL0012345" required>
                </div>
                <div class="form-group">
                    <label for="assignedAmbulance">Assign to Ambulance</label>
                    <select id="assignedAmbulance">
                        <option value="">Select ambulance...</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Add Driver</button>
            </form>
        </div>
    </div>

    <!-- Assign Ambulance Modal -->
    <div id="assignAmbulanceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>🚑 Assign Ambulance</h2>
                <button class="modal-close" onclick="closeModal('assignAmbulanceModal')">&times;</button>
            </div>
            <form id="assignAmbulanceForm">
                <div class="form-group">
                    <label for="assignAmbulanceId">Select Ambulance *</label>
                    <select id="assignAmbulanceId" required onchange="loadAvailableDrivers()">
                        <option value="">Loading ambulances...</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="assignDriverId">Select Driver *</label>
                    <select id="assignDriverId" required>
                        <option value="">Select ambulance first...</option>
                    </select>
                </div>
                <input type="hidden" id="assignRequestId">
                <button type="submit" class="btn btn-primary" style="width: 100%;">Assign & Dispatch</button>
            </form>
        </div>
    </div>

    <script src="assets/js/common.js"></script>
    <script>
        let currentUser = null;
        let medicines = [];
        let patients = [];

        document.addEventListener('DOMContentLoaded', async () => {
            await loadUserInfo();
            await loadMedicines();
            await loadPatients();
            await loadDashboardData();
        });

        async function loadUserInfo() {
            const result = await API.get('/auth.php?action=check_session');
            if (!result.success || result.data.role !== 'admin') {
                window.location.href = 'index.php';
                return;
            }
            currentUser = result.data;
        }

        // Load data on page load
        document.addEventListener('DOMContentLoaded', async () => {
            await loadDashboardData();
            await loadMedicines();
        });

        async function loadMedicines() {
            const result = await API.get('/medicines.php');
            if (result.success) {
                medicines = result.data;
                const select = document.getElementById('invMedicineSelect');
                select.innerHTML = '<option value="">Select medicine</option>';
                medicines.forEach(m => {
                    select.innerHTML += `<option value="${m.medicine_id}">${m.name} (${m.generic_name})</option>`;
                });
            }
        }

        async function loadDashboardData() {
            await Promise.all([
                loadDoctors(),
                loadPatients(),
                loadShops(),
                loadLabReports(),
                loadAmbulanceData()
            ]);
        }

        async function loadDoctors() {
            const result = await API.get('/doctors.php');
            const list = document.getElementById('doctorsList');
            const pendingList = document.getElementById('pendingDoctorsList');
            const pendingSection = document.getElementById('pendingDoctorsSection');
            const pendingAlert = document.getElementById('pendingDoctorsAlert');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<div class="alert alert-info">📭 No doctors registered yet. Waiting for doctors to sign up...</div>';
                document.getElementById('totalDoctors').textContent = '0';
                document.getElementById('unverifiedCount').textContent = '0';
                pendingSection.style.display = 'none';
                pendingAlert.style.display = 'none';
                return;
            }

            const totalDoctors = result.data.length;
            const pendingDoctors = result.data.filter(d => d.verified_by_admin == 0);
            const verifiedDoctors = result.data.filter(d => d.verified_by_admin == 1);
            const unverifiedCount = pendingDoctors.length;
            
            // Update stats
            document.getElementById('totalDoctors').textContent = totalDoctors;
            document.getElementById('unverifiedCount').textContent = unverifiedCount;
            
            // Show/hide pending alert and section
            if (unverifiedCount > 0) {
                pendingAlert.style.display = 'block';
                pendingSection.style.display = 'block';
                document.getElementById('pendingDoctorsCount').textContent = unverifiedCount;
                document.getElementById('pendingCount').textContent = unverifiedCount;
                
                // Show badge on Doctors tab
                const badge = document.getElementById('doctorTabBadge');
                badge.textContent = unverifiedCount;
                badge.style.display = 'inline-block';
                badge.style.background = '#ef4444';
                badge.style.color = 'white';
                badge.style.padding = '0.25rem 0.5rem';
                badge.style.borderRadius = '12px';
                badge.style.fontSize = '0.75rem';
                badge.style.fontWeight = 'bold';
                
                // Show PENDING doctors in separate table
                let pendingHtml = '<table style="background: #fffbeb;"><thead><tr><th>Doctor Ref</th><th>Name</th><th>Email</th><th>Specialization</th><th>Phone</th><th>Registered</th><th>Action</th></tr></thead><tbody>';
                
                pendingDoctors.forEach(doc => {
                    pendingHtml += `
                        <tr style="background: #fef3c7; font-weight: 600;">
                            <td><strong style="color: #f59e0b;">${sanitizeHTML(doc.doctor_ref)}</strong></td>
                            <td>${sanitizeHTML(doc.name)}</td>
                            <td>${sanitizeHTML(doc.email)}</td>
                            <td><span style="color: #6366f1; font-weight: 600;">${sanitizeHTML(doc.specialization)}</span></td>
                            <td>${sanitizeHTML(doc.phone)}</td>
                            <td>${formatDateTime(doc.created_at || new Date())}</td>
                            <td>
                                <button onclick="verifyDoctor(${doc.user_id}, '${sanitizeHTML(doc.name).replace(/'/g, "\\'")}')" class="btn btn-small btn-success" style="animation: pulse 2s infinite; margin-right: 0.5rem;">
                                    ✅ APPROVE
                                </button>
                                <button onclick="rejectDoctor(${doc.user_id}, '${sanitizeHTML(doc.name).replace(/'/g, "\\'")}')" class="btn btn-small btn-danger">
                                    ❌ REJECT
                                </button>
                            </td>
                        </tr>
                    `;
                });
                
                pendingHtml += '</tbody></table>';
                pendingList.innerHTML = pendingHtml;
            } else {
                pendingAlert.style.display = 'none';
                pendingSection.style.display = 'none';
                document.getElementById('doctorTabBadge').style.display = 'none';
            }

            // Show ALL doctors in main table
            let html = '<table><thead><tr><th>Doctor Ref</th><th>Name</th><th>Email</th><th>Specialization</th><th>Phone</th><th>Status</th><th>Action</th></tr></thead><tbody>';
            
            result.data.forEach(doc => {
                const verified = doc.verified_by_admin == 1;
                html += `
                    <tr style="${!verified ? 'background: #fef3c7;' : ''}">
                        <td><strong>${sanitizeHTML(doc.doctor_ref)}</strong></td>
                        <td>${sanitizeHTML(doc.name)}</td>
                        <td>${sanitizeHTML(doc.email)}</td>
                        <td><span style="color: #6366f1; font-weight: 600;">${sanitizeHTML(doc.specialization)}</span></td>
                        <td>${sanitizeHTML(doc.phone)}</td>
                        <td>
                            ${verified ? 
                                '<span class="status-badge status-accepted">✅ Verified</span>' : 
                                '<span class="status-badge status-pending">⏳ Pending Approval</span>'
                            }
                        </td>
                        <td>
                            <button onclick="toggleVerification(${doc.user_id}, ${verified ? 0 : 1})" class="btn btn-small ${verified ? 'btn-danger' : 'btn-success'}">
                                ${verified ? '❌ Revoke' : '✅ Approve'}
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        async function verifyDoctor(userId, doctorName) {
            if (!confirm(`✅ Approve Dr. ${doctorName} to start accepting appointments?`)) {
                return;
            }
            
            showInfo('Processing approval...');
            
            const result = await API.put('/doctors.php?action=verify', { user_id: userId, verified: 1 });
            
            if (result.success) {
                showSuccess(`✅ Dr. ${doctorName} has been approved successfully!`);
                await loadDoctors();
            } else {
                showError(`Failed to approve: ${result.message || 'Unknown error'}`);
            }
        }

        async function rejectDoctor(userId, doctorName) {
            if (!confirm(`❌ Are you sure you want to REJECT Dr. ${doctorName}?\n\nThis will:\n- Deactivate their account\n- Prevent them from logging in\n- Send them a rejection notification\n\nThis action should only be used for invalid registrations.`)) {
                return;
            }
            
            showInfo('Processing rejection...');
            
            const result = await API.delete('/doctors.php?action=reject', { user_id: userId });
            
            if (result.success) {
                showSuccess(`❌ Dr. ${doctorName}'s registration has been rejected and account deactivated.`);
                await loadDoctors();
            } else {
                showError(`Failed to reject: ${result.message || 'Unknown error'}`);
            }
        }

        async function loadPatients() {
            const result = await API.get('/auth.php?action=get_all_patients');
            const list = document.getElementById('patientsList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<div class="alert alert-info">📭 No patients registered yet. Waiting for patients to sign up...</div>';
                document.getElementById('totalPatients').textContent = '0';
                return;
            }

            const totalPatients = result.data.length;
            document.getElementById('totalPatients').textContent = totalPatients;

            let html = '<table><thead><tr><th>Patient ID</th><th>Name</th><th>Gender</th><th>Date of Birth</th><th>Contact</th><th>Email</th><th>Registered On</th></tr></thead><tbody>';
            
            result.data.forEach(patient => {
                html += `
                    <tr>
                        <td><strong>#${patient.user_id}</strong></td>
                        <td>${sanitizeHTML(patient.name)}</td>
                        <td>${sanitizeHTML(patient.gender)}</td>
                        <td>${formatDate(patient.dob)}</td>
                        <td>${sanitizeHTML(patient.contact)}</td>
                        <td>${sanitizeHTML(patient.email)}</td>
                        <td>${formatDateTime(patient.created_at)}</td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
            
            // Also populate the report patient select
            const select = document.getElementById('reportPatientSelect');
            select.innerHTML = '<option value="">Select patient</option>';
            result.data.forEach(p => {
                select.innerHTML += `<option value="${p.user_id}">${p.name} (${p.email})</option>`;
            });
        }

        async function toggleVerification(userId, verified) {
            const result = await API.put('/doctors.php?action=verify', { user_id: userId, verified: verified });
            
            if (result.success) {
                showSuccess(verified ? '✅ Doctor verified successfully!' : '❌ Verification revoked');
                await loadDoctors();
            } else {
                showError(result.message);
            }
        }

        async function loadShops() {
            const result = await API.get('/shops.php?show_inactive=true');
            const list = document.getElementById('shopsList');
            const shopFilter = document.getElementById('shopFilterSelect');
            const invShopSelect = document.getElementById('invShopSelect');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p>No shops created yet.</p>';
                document.getElementById('shopCount').textContent = '0';
                return;
            }

            const activeCount = result.data.filter(s => s.is_active == 1).length;
            document.getElementById('shopCount').textContent = `${activeCount}/5`;

            // Check if max shops reached
            if (result.data.length >= 5) {
                document.getElementById('createShopBtn').disabled = true;
                document.getElementById('createShopBtn').textContent = 'Max Shops Reached';
            }

            // Populate selects
            shopFilter.innerHTML = '<option value="">Select a shop</option>';
            invShopSelect.innerHTML = '<option value="">Select shop</option>';
            result.data.forEach(s => {
                if (s.is_active == 1) {
                    shopFilter.innerHTML += `<option value="${s.shop_id}">${s.name}</option>`;
                    invShopSelect.innerHTML += `<option value="${s.shop_id}">${s.name}</option>`;
                }
            });

            let html = '<table><thead><tr><th>Name</th><th>Contact</th><th>Address</th><th>Status</th><th>Action</th></tr></thead><tbody>';
            
            result.data.forEach(shop => {
                html += `
                    <tr>
                        <td>${sanitizeHTML(shop.name)}</td>
                        <td>${sanitizeHTML(shop.contact)}</td>
                        <td>${sanitizeHTML(shop.address)}</td>
                        <td>${shop.is_active == 1 ? '<span class="status-badge status-accepted">Active</span>' : '<span class="status-badge status-cancelled">Inactive</span>'}</td>
                        <td>
                            <button onclick="toggleShop(${shop.shop_id}, ${shop.is_active == 1 ? 0 : 1})" class="btn btn-small btn-warning">
                                ${shop.is_active == 1 ? 'Deactivate' : 'Activate'}
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        async function toggleShop(shopId, isActive) {
            const result = await API.put('/shops.php?action=toggle_shop', { shop_id: shopId, is_active: isActive });
            
            if (result.success) {
                showSuccess('Shop status updated!');
                await loadShops();
            } else {
                showError(result.message);
            }
        }

        document.getElementById('createShopForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const data = {
                name: document.getElementById('shopName').value,
                contact: document.getElementById('shopContact').value,
                address: document.getElementById('shopAddress').value
            };
            
            const result = await API.post('/shops.php', data);
            
            if (result.success) {
                showSuccess('Shop created successfully!');
                closeModal('createShopModal');
                e.target.reset();
                await loadShops();
            } else {
                showError(result.message);
            }
        });

        async function loadInventory() {
            const shopId = document.getElementById('shopFilterSelect').value;
            const list = document.getElementById('inventoryList');
            
            if (!shopId) {
                list.innerHTML = 'Select a shop to view inventory';
                return;
            }

            const result = await API.get(`/shops.php?shop_id=${shopId}`);
            
            if (!result.success || !result.data.inventory || result.data.inventory.length === 0) {
                list.innerHTML = '<p>No inventory items found.</p>';
                return;
            }

            let html = '<table><thead><tr><th>Medicine</th><th>Generic Name</th><th>Stock</th><th>Price</th></tr></thead><tbody>';
            
            result.data.inventory.forEach(item => {
                html += `
                    <tr>
                        <td>${sanitizeHTML(item.medicine_name)}</td>
                        <td>${sanitizeHTML(item.generic_name)}</td>
                        <td>${item.stock_qty}</td>
                        <td>${formatCurrency(item.price)}</td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        document.getElementById('updateInventoryForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const data = {
                shop_id: parseInt(document.getElementById('invShopSelect').value),
                medicine_id: parseInt(document.getElementById('invMedicineSelect').value),
                stock_qty: parseInt(document.getElementById('invStock').value),
                price: parseFloat(document.getElementById('invPrice').value)
            };
            
            const result = await API.put('/shops.php?action=update_inventory', data);
            
            if (result.success) {
                showSuccess('Inventory updated successfully!');
                closeModal('updateInventoryModal');
                e.target.reset();
                await loadInventory();
            } else {
                showError(result.message);
            }
        });

        async function loadAppointments() {
            const result = await API.get('/appointments.php');
            const list = document.getElementById('appointmentsList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p>No appointments found.</p>';
                document.getElementById('appointmentCount').textContent = '0';
                return;
            }

            document.getElementById('appointmentCount').textContent = result.data.length;

            let html = '<table><thead><tr><th>Patient</th><th>Doctor</th><th>Date/Time</th><th>Status</th><th>Reason</th></tr></thead><tbody>';
            
            result.data.forEach(apt => {
                html += `
                    <tr>
                        <td>${sanitizeHTML(apt.patient_name)}</td>
                        <td>${sanitizeHTML(apt.doctor_name)}</td>
                        <td>${apt.scheduled_datetime ? formatDateTime(apt.scheduled_datetime) : formatDateTime(apt.requested_datetime)}</td>
                        <td>${getStatusBadge(apt.status)}</td>
                        <td>${sanitizeHTML(apt.reason)}</td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        async function loadLabReports() {
            const result = await API.get('/lab_reports.php');
            const list = document.getElementById('labReportsList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p>No lab reports uploaded yet.</p>';
                return;
            }

            let html = '<table><thead><tr><th>Date</th><th>Patient</th><th>Type</th><th>Notes</th><th>Action</th></tr></thead><tbody>';
            
            result.data.forEach(report => {
                html += `
                    <tr>
                        <td>${formatDate(report.created_at)}</td>
                        <td>${sanitizeHTML(report.patient_name)}</td>
                        <td>${sanitizeHTML(report.report_type)}</td>
                        <td>${sanitizeHTML(report.notes || '-')}</td>
                        <td>
                            <a href="download.php?type=lab&id=${report.id}" class="btn btn-small btn-primary" target="_blank">Download</a>
                        </td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        document.getElementById('uploadReportForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = new FormData();
            formData.append('patient_id', document.getElementById('reportPatientSelect').value);
            formData.append('report_type', document.getElementById('reportType').value);
            formData.append('notes', document.getElementById('reportNotes').value);
            formData.append('file', document.getElementById('reportFile').files[0]);
            
            const result = await API.uploadFile('/lab_reports.php', formData);
            
            if (result.success) {
                showSuccess('Lab report uploaded successfully!');
                closeModal('uploadReportModal');
                e.target.reset();
                await loadLabReports();
            } else {
                showError(result.message);
            }
        });

        function showTab(tabName) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
            
            event.target.classList.add('active');
            document.getElementById(`${tabName}-tab`).classList.add('active');
        }

        // ========== AMBULANCE FUNCTIONS ==========
        async function loadAmbulanceData() {
            await Promise.all([
                loadAmbulanceRequests(),
                loadAmbulances(),
                loadDrivers(),
                loadAmbulancesForModal(),
                loadDriversForModal(),
                populateAmbulanceSelectForDriver()
            ]);
        }

        async function loadAmbulanceRequests() {
            const result = await API.get('/ambulances.php');
            const list = document.getElementById('ambulanceRequestsList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p style="color: var(--text-light);">No ambulance requests at the moment.</p>';
                return;
            }

            let html = '<table><thead><tr><th>Status</th><th>Priority</th><th>Patient</th><th>Pickup</th><th>Destination</th><th>Requested</th><th>Actions</th></tr></thead><tbody>';
            
            result.data.forEach(req => {
                const statusColor = getStatusColor(req.status);
                const priorityEmoji = getPriorityEmoji(req.priority);
                const requestedTime = formatDate(req.created_at);
                
                let actionButton = '';
                if (req.status === 'Requested') {
                    actionButton = `<button onclick="openAssignModal(${req.id})" class="btn btn-small btn-primary">Assign</button>`;
                } else if (req.status === 'Assigned' || req.status === 'Dispatched' || req.status === 'In_Transit' || req.status === 'Arrived') {
                    actionButton = `
                        <select onchange="updateAmbulanceStatus(${req.id}, this.value)" style="padding: 0.25rem; font-size: 0.85rem;">
                            <option value="">Update...</option>
                            <option value="Dispatched">Dispatched</option>
                            <option value="In_Transit">In Transit</option>
                            <option value="Arrived">Arrived</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    `;
                } else {
                    actionButton = `<span style="color: var(--text-light);">-</span>`;
                }
                
                html += `
                    <tr>
                        <td><span style="background: ${statusColor}; padding: 0.25rem 0.75rem; border-radius: 20px; color: white; font-size: 0.85rem; font-weight: 600;">${req.status}</span></td>
                        <td>${priorityEmoji} ${req.priority}</td>
                        <td>${sanitizeHTML(req.patient_name || 'N/A')}</td>
                        <td>${sanitizeHTML(req.pickup_location)}</td>
                        <td>${sanitizeHTML(req.destination_location)}</td>
                        <td>${requestedTime}</td>
                        <td>${actionButton}</td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        async function loadAmbulances() {
            const result = await API.get('/ambulance_management.php?action=list_ambulances');
            const list = document.getElementById('ambulancesList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p style="color: var(--text-light);">No ambulances added yet. <button onclick="openModal(\'addAmbulanceModal\')" class="btn btn-small btn-primary">Add one now</button></p>';
                return;
            }

            let html = '<table><thead><tr><th>Number</th><th>Registration</th><th>Status</th><th>Capacity</th><th>Drivers</th><th>Actions</th></tr></thead><tbody>';
            
            result.data.forEach(amb => {
                const statusColor = amb.status === 'Available' ? '#10b981' : amb.status === 'Busy' ? '#f59e0b' : '#ef4444';
                html += `
                    <tr>
                        <td><strong>${sanitizeHTML(amb.ambulance_number)}</strong></td>
                        <td>${sanitizeHTML(amb.registration_number)}</td>
                        <td><span style="background: ${statusColor}; padding: 0.25rem 0.75rem; border-radius: 20px; color: white; font-size: 0.85rem;">${amb.status}</span></td>
                        <td>${amb.capacity} patients</td>
                        <td>${amb.drivers_count} driver(s)</td>
                        <td><button onclick="deleteAmbulance(${amb.id})" class="btn btn-small btn-danger">Delete</button></td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        async function loadDrivers() {
            const result = await API.get('/ambulance_management.php?action=list_drivers');
            const list = document.getElementById('driversList');
            
            if (!result.success || !result.data || result.data.length === 0) {
                list.innerHTML = '<p style="color: var(--text-light);">No drivers added yet. <button onclick="openModal(\'addDriverModal\')" class="btn btn-small btn-primary">Add one now</button></p>';
                return;
            }

            let html = '<table><thead><tr><th>Name</th><th>Phone</th><th>License</th><th>Assigned Ambulance</th><th>Status</th><th>Actions</th></tr></thead><tbody>';
            
            result.data.forEach(drv => {
                const statusBg = drv.is_available ? '#10b981' : '#ef4444';
                const ambulance = drv.ambulance_number ? `${drv.ambulance_number} (${drv.registration_number})` : '<em style="color: var(--text-light);">Not assigned</em>';
                
                html += `
                    <tr>
                        <td><strong>${sanitizeHTML(drv.name)}</strong></td>
                        <td>${sanitizeHTML(drv.phone)}</td>
                        <td>${sanitizeHTML(drv.license_number)}</td>
                        <td>${ambulance}</td>
                        <td><span style="background: ${statusBg}; padding: 0.25rem 0.75rem; border-radius: 20px; color: white; font-size: 0.85rem;">${drv.is_available ? 'Available' : 'Busy'}</span></td>
                        <td><button onclick="deleteDriver(${drv.id})" class="btn btn-small btn-danger">Delete</button></td>
                    </tr>
                `;
            });
            
            html += '</tbody></table>';
            list.innerHTML = html;
        }

        async function loadAmbulancesForModal() {
            const result = await API.get('/ambulance_management.php?action=list_ambulances');
            const select = document.getElementById('assignAmbulanceId');
            
            if (result.success && result.data) {
                select.innerHTML = '<option value="">Select Ambulance...</option>';
                result.data.forEach(amb => {
                    if (amb.status === 'Available') {
                        select.innerHTML += `<option value="${amb.id}">${amb.ambulance_number} - ${amb.registration_number}</option>`;
                    }
                });
            }
        }

        async function loadDriversForModal() {
            const result = await API.get('/ambulance_management.php?action=list_drivers');
            const select = document.getElementById('assignDriverId');
            
            if (result.success && result.data) {
                select.innerHTML = '<option value="">Select Driver...</option>';
                result.data.forEach(drv => {
                    if (drv.is_available) {
                        select.innerHTML += `<option value="${drv.id}">${drv.name} - ${drv.phone}</option>`;
                    }
                });
            }
        }

        async function loadAvailableDrivers() {
            const result = await API.get('/ambulance_management.php?action=list_drivers');
            const select = document.getElementById('assignDriverId');
            
            if (result.success && result.data) {
                select.innerHTML = '<option value="">Select Driver...</option>';
                result.data.forEach(drv => {
                    if (drv.is_available) {
                        select.innerHTML += `<option value="${drv.id}">${drv.name} - ${drv.phone}</option>`;
                    }
                });
            }
        }

        async function populateAmbulanceSelectForDriver() {
            const result = await API.get('/ambulance_management.php?action=list_ambulances');
            const select = document.getElementById('assignedAmbulance');
            
            if (result.success && result.data) {
                select.innerHTML = '<option value="">No ambulance</option>';
                result.data.forEach(amb => {
                    select.innerHTML += `<option value="${amb.id}">${amb.ambulance_number}</option>`;
                });
            }
        }

        function getStatusColor(status) {
            const colors = {
                'Requested': '#f59e0b',
                'Assigned': '#3b82f6',
                'Dispatched': '#8b5cf6',
                'In_Transit': '#06b6d4',
                'Arrived': '#10b981',
                'Completed': '#6b7280',
                'Cancelled': '#ef4444'
            };
            return colors[status] || '#6b7280';
        }

        function getPriorityEmoji(priority) {
            const emojis = {
                'Normal': '🟢',
                'Urgent': '🟠',
                'Emergency': '🔴'
            };
            return emojis[priority] || '🟢';
        }

        function openAssignModal(requestId) {
            document.getElementById('assignRequestId').value = requestId;
            openModal('assignAmbulanceModal');
        }

        async function updateAmbulanceStatus(requestId, status) {
            if (!status) return;
            
            const result = await API.put('/ambulances.php?action=status', {
                request_id: requestId,
                status: status
            });
            
            if (result.success) {
                showSuccess(`Status updated to ${status}`);
                await loadAmbulanceRequests();
            } else {
                showError(result.message || 'Failed to update status');
            }
        }

        // Add Ambulance Form
        document.getElementById('addAmbulanceForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const data = {
                ambulance_number: document.getElementById('ambulanceNumber').value,
                registration_number: document.getElementById('registrationNumber').value,
                capacity: parseInt(document.getElementById('ambulanceCapacity').value) || 2,
                equipment: document.getElementById('ambulanceEquipment').value,
                notes: document.getElementById('ambulanceNotes').value
            };
            
            const result = await API.post('/ambulance_management.php?action=add_ambulance', data);
            
            if (result.success) {
                showSuccess('✅ Ambulance added successfully!');
                closeModal('addAmbulanceModal');
                e.target.reset();
                await loadAmbulances();
                await loadAmbulancesForModal();
            } else {
                showError(result.message || 'Failed to add ambulance');
            }
        });

        // Add Driver Form
        document.getElementById('addDriverForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const data = {
                name: document.getElementById('driverName').value,
                phone: document.getElementById('driverPhone').value,
                license_number: document.getElementById('licenseNumber').value,
                ambulance_id: document.getElementById('assignedAmbulance').value || null
            };
            
            const result = await API.post('/ambulance_management.php?action=add_driver', data);
            
            if (result.success) {
                showSuccess('✅ Driver added successfully!');
                closeModal('addDriverModal');
                e.target.reset();
                await loadDrivers();
                await loadDriversForModal();
            } else {
                showError(result.message || 'Failed to add driver');
            }
        });

        // Assign Ambulance Form
        document.getElementById('assignAmbulanceForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const requestId = document.getElementById('assignRequestId').value;
            const ambulanceId = document.getElementById('assignAmbulanceId').value;
            const driverId = document.getElementById('assignDriverId').value;
            
            if (!requestId || !ambulanceId || !driverId) {
                showError('Please select ambulance and driver');
                return;
            }
            
            const result = await API.put('/ambulances.php?action=assign', {
                request_id: parseInt(requestId),
                ambulance_id: parseInt(ambulanceId),
                driver_id: parseInt(driverId)
            });
            
            if (result.success) {
                showSuccess('✅ Ambulance assigned and dispatched successfully!');
                closeModal('assignAmbulanceModal');
                e.target.reset();
                await loadAmbulanceRequests();
            } else {
                showError(result.message || 'Failed to assign ambulance');
            }
        });

        // Delete functions
        async function deleteAmbulance(id) {
            if (!confirm('Are you sure you want to delete this ambulance?')) return;
            
            const result = await API.post('/ambulance_management.php?action=delete_ambulance', { id });
            
            if (result.success) {
                showSuccess('✅ Ambulance deleted successfully');
                await loadAmbulances();
                await loadAmbulancesForModal();
            } else {
                showError(result.message || 'Failed to delete ambulance');
            }
        }

        async function deleteDriver(id) {
            if (!confirm('Are you sure you want to delete this driver?')) return;
            
            const result = await API.post('/ambulance_management.php?action=delete_driver', { id });
            
            if (result.success) {
                showSuccess('✅ Driver deleted successfully');
                await loadDrivers();
                await loadDriversForModal();
            } else {
                showError(result.message || 'Failed to delete driver');
            }
        }
    </script>
</body>
</html>
