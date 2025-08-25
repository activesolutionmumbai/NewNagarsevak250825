<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Problems Submitted
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800" id="problems-count">0</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Problems Resolved
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800" id="resolved-count">0</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Volunteers
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800" id="volunteers-count">0</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-users fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Contact Messages
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800" id="messages-count">0</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-envelope fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Recent Problems</h6>
                        </div>
                        <div class="card-body">
                            <div id="recent-problems">
                                Loading...
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Recent Messages</h6>
                        </div>
                        <div class="card-body">
                            <div id="recent-messages">
                                Loading...
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// Load dashboard data
document.addEventListener('DOMContentLoaded', function() {
    loadDashboardStats();
    loadRecentProblems();
    loadRecentMessages();
});

function loadDashboardStats() {
    fetch('../api/admin/dashboard-stats.php')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('problems-count').textContent = data.data.problems;
                document.getElementById('resolved-count').textContent = data.data.resolved;
                document.getElementById('volunteers-count').textContent = data.data.volunteers;
                document.getElementById('messages-count').textContent = data.data.messages;
            }
        })
        .catch(error => console.error('Error loading stats:', error));
}

function loadRecentProblems() {
    fetch('../api/admin/recent-problems.php?limit=5')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const container = document.getElementById('recent-problems');
                container.innerHTML = data.data.problems.map(problem => `
                    <div class="mb-3 p-3 border rounded">
                        <h6 class="mb-1">${problem.title}</h6>
                        <small class="text-muted">by ${problem.name} - ${problem.created_at}</small>
                        <span class="badge badge-${getStatusBadgeClass(problem.status)} ml-2">${problem.status}</span>
                    </div>
                `).join('');
            }
        })
        .catch(error => console.error('Error loading problems:', error));
}

function loadRecentMessages() {
    fetch('../api/admin/recent-messages.php?limit=5')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const container = document.getElementById('recent-messages');
                container.innerHTML = data.data.messages.map(message => `
                    <div class="mb-3 p-3 border rounded">
                        <h6 class="mb-1">${message.subject}</h6>
                        <small class="text-muted">from ${message.name} - ${message.created_at}</small>
                        <span class="badge badge-${message.status === 'new' ? 'warning' : 'secondary'} ml-2">${message.status}</span>
                    </div>
                `).join('');
            }
        })
        .catch(error => console.error('Error loading messages:', error));
}

function getStatusBadgeClass(status) {
    switch(status) {
        case 'pending': return 'warning';
        case 'in_progress': return 'info';
        case 'resolved': return 'success';
        default: return 'secondary';
    }
}
</script>

<?php include 'includes/footer.php'; ?>