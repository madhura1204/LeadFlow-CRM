<?php
require_once "includes/auth.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LeadFlow | Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="app-layout">

    <!-- LEFT SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">L</div>
            <span>LeadFlow</span>
        </div>

        <div class="menu-label">WORKSPACE</div>

        <nav class="sidebar-nav">
            <a href="#dashboard" class="nav-link active">
                <span>▦</span> Dashboard
            </a>

            <a href="#leads" class="nav-link">
                <span>♙</span> All Leads
            </a>

            <a href="#addLeadSection" class="nav-link">
                <span>＋</span> Add New Lead
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="profile">
                <div class="profile-avatar">A</div>
                <div class="profile-details">
                    <strong><?= htmlspecialchars($_SESSION["user_name"]) ?></strong>
                    <small>Administrator</small>
                </div>
            </div>

            <a href="logout.php" class="logout-link">↪ Logout</a>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOP BAR -->
        <header class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome back! Here's what's happening with your leads.</p>
            </div>

            <a href="#addLeadSection" class="top-add-btn">
                + Add New Lead
            </a>
        </header>


        <!-- DASHBOARD OVERVIEW -->
        <section id="dashboard">

            <div class="section-heading">
                <div>
                    <h2>Overview</h2>
                    <p>Track your business performance at a glance.</p>
                </div>
            </div>

            <div class="dashboard-cards">

                <div class="card">
                    <div class="card-top">
                        <span>Total Leads</span>
                        <span class="stat-icon green-icon">♙</span>
                    </div>
                    <p id="totalLeads">0</p>
                    <small>All registered leads</small>
                </div>

                <div class="card">
                    <div class="card-top">
                        <span>New Leads</span>
                        <span class="stat-icon blue-icon">✦</span>
                    </div>
                    <p id="newLeads">0</p>
                    <small>Awaiting follow-up</small>
                </div>

                <div class="card">
                    <div class="card-top">
                        <span>Contacted Leads</span>
                        <span class="stat-icon orange-icon">☎</span>
                    </div>
                    <p id="contactedLeads">0</p>
                    <small>Already contacted</small>
                </div>

                <div class="card">
                    <div class="card-top">
                        <span>Converted Leads</span>
                        <span class="stat-icon purple-icon">✓</span>
                    </div>
                    <p id="convertedLeads">0</p>
                    <small>Successfully converted</small>
                </div>

            </div>

        </section>


        <!-- ADD LEAD SECTION -->
        <section class="lead-section" id="addLeadSection">

            <div class="section-heading">
                <div>
                    <h2>Add New Lead</h2>
                    <p>Enter the details to register a new lead.</p>
                </div>
            </div>

            <form id="leadForm">

                <div class="form-grid">

                    <div>
                        <label>Full Name *</label>
                        <input type="text" id="full_name"
                               placeholder="Enter full name" required>
                    </div>

                    <div>
                        <label>Email Address *</label>
                        <input type="email" id="email"
                               placeholder="Enter email address" required>
                    </div>

                    <div>
                        <label>Phone Number *</label>
                        <input type="tel" id="phone"
                               placeholder="Enter phone number" required>
                    </div>

                    <div>
                        <label>Company Name</label>
                        <input type="text" id="company_name"
                               placeholder="Enter company name">
                    </div>

                    <div>
                        <label>Lead Source *</label>
                        <select id="lead_source" required>
                            <option value="">Select source</option>
                            <option value="Website">Website</option>
                            <option value="Social Media">Social Media</option>
                            <option value="Referral">Referral</option>
                            <option value="Advertisement">Advertisement</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label>Lead Status</label>
                        <select id="lead_status">
                            <option value="New">New</option>
                            <option value="Contacted">Contacted</option>
                            <option value="Interested">Interested</option>
                            <option value="Converted">Converted</option>
                            <option value="Lost">Lost</option>
                        </select>
                    </div>

                </div>

                <button type="submit" class="primary-btn">
                    + Add Lead
                </button>

                <p id="formMessage" role="status"></p>

            </form>

        </section>


        <!-- ALL LEADS SECTION -->
        <section class="lead-section" id="leads">

            <div class="section-heading">
                <div>
                    <h2>All Leads</h2>
                    <p>View, search, and manage your leads.</p>
                </div>
            </div>

            <div class="lead-filters">

                <input type="search" id="searchInput"
                       placeholder="Search name, email or company...">

                <select id="statusFilter">
                    <option value="">All Statuses</option>
                    <option value="New">New</option>
                    <option value="Contacted">Contacted</option>
                    <option value="Interested">Interested</option>
                    <option value="Converted">Converted</option>
                    <option value="Lost">Lost</option>
                </select>

            </div>

            <div class="table-wrapper">

                <table class="leads-table">

                    <thead>
                        <tr>
                            <th>LEAD</th>
                            <th>EMAIL</th>
                            <th>PHONE</th>
                            <th>COMPANY</th>
                            <th>SOURCE</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody id="leadsTableBody">
                        <tr>
                            <td colspan="7">Loading leads...</td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </section>


        <!-- EDIT LEAD SECTION -->
        <section class="lead-section" id="editSection" style="display:none;">

            <div class="section-heading">
                <div>
                    <h2>Edit Lead</h2>
                    <p>Update the selected lead's information.</p>
                </div>
            </div>

            <form id="editLeadForm">

                <input type="hidden" id="edit_id">

                <div class="form-grid">

                    <div>
                        <label>Full Name</label>
                        <input type="text" id="edit_name" required>
                    </div>

                    <div>
                        <label>Email</label>
                        <input type="email" id="edit_email" required>
                    </div>

                    <div>
                        <label>Phone</label>
                        <input type="tel" id="edit_phone" required>
                    </div>

                    <div>
                        <label>Company</label>
                        <input type="text" id="edit_company">
                    </div>

                    <div>
                        <label>Lead Source</label>
                        <select id="edit_source" required>
                            <option value="Website">Website</option>
                            <option value="Social Media">Social Media</option>
                            <option value="Referral">Referral</option>
                            <option value="Advertisement">Advertisement</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label>Lead Status</label>
                        <select id="edit_status">
                            <option value="New">New</option>
                            <option value="Contacted">Contacted</option>
                            <option value="Interested">Interested</option>
                            <option value="Converted">Converted</option>
                            <option value="Lost">Lost</option>
                        </select>
                    </div>

                </div>

                <button type="submit" class="primary-btn">Save Changes</button>
                <button type="button" class="secondary-btn"
                        onclick="closeEditForm()">Cancel</button>

                <p id="editMessage"></p>

            </form>

        </section>

        <footer class="page-footer">
            LeadFlow · Lead Management System
        </footer>

    </main>

</div>

<script src="assets/js/script.js"></script>

</body>
</html>