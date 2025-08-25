<?php
session_start();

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
                <h1 class="h2">Problem Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="filterProblems('all')">All</button>
                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="filterProblems('pending')">Pending</button>
                        <button type="button" class="btn btn-sm btn-outline-info" onclick="filterProblems('in_progress')">In Progress</button>
                        <button type="button" class="btn btn-sm btn-outline-success" onclick="filterProblems('resolved')">Resolved</button>
                    </div>
                </div>
            </div>

            <!-- Problems Table -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Problem Submissions</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="problemsTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Mobile</th>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="problemsTableBody">
                                <!-- Data loaded via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Problem Details Modal -->
<div class="modal fade" id="problemModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Problem Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="problemModalBody">
                <!-- Content loaded via JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="updateProblemStatus()">Update Status</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentProblem = null;

document.addEventListener('DOMContentLoaded', function() {
    loadProblems();
});

function loadProblems(status = '') {
    const url = status ? `../api/admin/problems.php?status=${status}` : '../api/admin/problems.php';
    
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                displayProblems(data.data.problems);
            }
        })
        .catch(error => console.error('Error loading problems:', error));
}

function displayProblems(problems) {
    const tbody = document.getElementById('problemsTableBody');
    tbody.innerHTML = problems.map(problem => `
        <tr>
            <td>${problem.id}</td>
            <td>${problem.name}</td>
            <td>${problem.mobile}</td>
            <td>${problem.title}</td>
            <td><span class="badge bg-${getStatusBadgeClass(problem.status)}">${problem.status}</span></td>
            <td>${new Date(problem.created_at).toLocaleDateString()}</td>
            <td>
                <button class="btn btn-sm btn-primary" onclick="viewProblem(${problem.id})">
                    <i class="fas fa-eye"></i>
                </button>
                <button class="btn btn-sm btn-success" onclick="updateStatus(${problem.id}, 'resolved')">
                    <i class="fas fa-check"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

function getStatusBadgeClass(status) {
    switch(status) {
        case 'pending': return 'warning';
        case 'in_progress': return 'info';
        case 'resolved': return 'success';
        default: return 'secondary';
    }
}

function filterProblems(status) {
    const filterStatus = status === 'all' ? '' : status;
    loadProblems(filterStatus);
}

function viewProblem(id) {
    fetch(`../api/admin/problems.php?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                currentProblem = data.data.problem;
                displayProblemDetails(currentProblem);
                new bootstrap.Modal(document.getElementById('problemModal')).show();
            }
        })
        .catch(error => console.error('Error loading problem:', error));
}

function displayProblemDetails(problem) {
    const modalBody = document.getElementById('problemModalBody');
    modalBody.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <strong>Name:</strong> ${problem.name}<br>
                <strong>Mobile:</strong> ${problem.mobile}<br>
                <strong>Address:</strong> ${problem.address}<br>
                <strong>Preferred Time:</strong> ${problem.preferred_time || 'Not specified'}<br>
                <strong>Status:</strong> 
                <select class="form-select mt-2" id="statusSelect">
                    <option value="pending" ${problem.status === 'pending' ? 'selected' : ''}>Pending</option>
                    <option value="in_progress" ${problem.status === 'in_progress' ? 'selected' : ''}>In Progress</option>
                    <option value="resolved" ${problem.status === 'resolved' ? 'selected' : ''}>Resolved</option>
                </select>
            </div>
            <div class="col-md-6">
                ${problem.photo ? `<img src="${problem.photo}" class="img-fluid rounded" alt="Problem photo">` : 'No photo uploaded'}
            </div>
        </div>
        <div class="mt-3">
            <strong>Title:</strong> ${problem.title}<br>
            <strong>Description:</strong><br>
            <p class="mt-2">${problem.description}</p>
        </div>
        <div class="mt-3">
            <label for="adminNotes" class="form-label"><strong>Admin Notes:</strong></label>
            <textarea class="form-control" id="adminNotes" rows="3">${problem.admin_notes || ''}</textarea>
        </div>
    `;
}

function updateProblemStatus() {
    if (!currentProblem) return;
    
    const status = document.getElementById('statusSelect').value;
    const notes = document.getElementById('adminNotes').value;
    
    fetch('../api/admin/problems.php', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            id: currentProblem.id,
            status: status,
            admin_notes: notes
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Problem updated successfully!');
            bootstrap.Modal.getInstance(document.getElementById('problemModal')).hide();
            loadProblems();
        } else {
            alert('Error updating problem: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error updating problem:', error);
        alert('Error updating problem');
    });
}

function updateStatus(id, status) {
    if (confirm(`Are you sure you want to mark this problem as ${status}?`)) {
        fetch('../api/admin/problems.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                id: id,
                status: status
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                alert('Problem status updated successfully!');
                loadProblems();
            } else {
                alert('Error updating status: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error updating status:', error);
            alert('Error updating status');
        });
    }
}
</script>

<?php include 'includes/footer.php'; ?>