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
                <h1 class="h2">Profile Management</h1>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Profile Information</h6>
                </div>
                <div class="card-body">
                    <form id="profileForm" enctype="multipart/form-data">
                        <!-- Language Tabs -->
                        <ul class="nav nav-tabs mb-3" id="languageTabs">
                            <li class="nav-item">
                                <button class="nav-link active" id="en-tab" data-bs-toggle="tab" data-bs-target="#en-content" type="button">English</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" id="hi-tab" data-bs-toggle="tab" data-bs-target="#hi-content" type="button">हिंदी</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" id="mr-tab" data-bs-toggle="tab" data-bs-target="#mr-content" type="button">मराठी</button>
                            </li>
                        </ul>

                        <!-- Basic Info -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" class="form-control" name="dob" id="dob" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Profile Photo</label>
                                <input type="file" class="form-control" name="photo" accept="image/*">
                            </div>
                        </div>

                        <!-- Tab Content -->
                        <div class="tab-content" id="languageTabContent">
                            <!-- English Content -->
                            <div class="tab-pane fade show active" id="en-content">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Name (English)</label>
                                        <input type="text" class="form-control" name="name_en" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Occupation (English)</label>
                                        <input type="text" class="form-control" name="occupation_en">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Address (English)</label>
                                    <textarea class="form-control" name="address_en" rows="3"></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Education (English)</label>
                                    <div id="education_en_editor" style="height: 200px;"></div>
                                    <input type="hidden" name="education_en" id="education_en_input">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Experience (English)</label>
                                    <div id="experience_en_editor" style="height: 200px;"></div>
                                    <input type="hidden" name="experience_en" id="experience_en_input">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Vision (English)</label>
                                    <div id="vision_en_editor" style="height: 200px;"></div>
                                    <input type="hidden" name="vision_en" id="vision_en_input">
                                </div>
                            </div>

                            <!-- Hindi Content -->
                            <div class="tab-pane fade" id="hi-content">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Name (Hindi)</label>
                                        <input type="text" class="form-control" name="name_hi">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Occupation (Hindi)</label>
                                        <input type="text" class="form-control" name="occupation_hi">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Address (Hindi)</label>
                                    <textarea class="form-control" name="address_hi" rows="3"></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Education (Hindi)</label>
                                    <div id="education_hi_editor" style="height: 200px;"></div>
                                    <input type="hidden" name="education_hi" id="education_hi_input">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Experience (Hindi)</label>
                                    <div id="experience_hi_editor" style="height: 200px;"></div>
                                    <input type="hidden" name="experience_hi" id="experience_hi_input">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Vision (Hindi)</label>
                                    <div id="vision_hi_editor" style="height: 200px;"></div>
                                    <input type="hidden" name="vision_hi" id="vision_hi_input">
                                </div>
                            </div>

                            <!-- Marathi Content -->
                            <div class="tab-pane fade" id="mr-content">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Name (Marathi)</label>
                                        <input type="text" class="form-control" name="name_mr">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Occupation (Marathi)</label>
                                        <input type="text" class="form-control" name="occupation_mr">
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Address (Marathi)</label>
                                    <textarea class="form-control" name="address_mr" rows="3"></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Education (Marathi)</label>
                                    <div id="education_mr_editor" style="height: 200px;"></div>
                                    <input type="hidden" name="education_mr" id="education_mr_input">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Experience (Marathi)</label>
                                    <div id="experience_mr_editor" style="height: 200px;"></div>
                                    <input type="hidden" name="experience_mr" id="experience_mr_input">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Vision (Marathi)</label>
                                    <div id="vision_mr_editor" style="height: 200px;"></div>
                                    <input type="hidden" name="vision_mr" id="vision_mr_input">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Save Profile
                        </button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
let quillEditors = {};

document.addEventListener('DOMContentLoaded', function() {
    initializeQuillEditors();
    loadProfile();
});

function initializeQuillEditors() {
    const fields = ['education', 'experience', 'vision'];
    const languages = ['en', 'hi', 'mr'];
    
    fields.forEach(field => {
        languages.forEach(lang => {
            const editorId = `${field}_${lang}_editor`;
            const inputId = `${field}_${lang}_input`;
            
            quillEditors[`${field}_${lang}`] = new Quill(`#${editorId}`, {
                theme: 'snow',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline'],
                        ['link'],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        ['clean']
                    ]
                }
            });
            
            quillEditors[`${field}_${lang}`].on('text-change', function() {
                document.getElementById(inputId).value = quillEditors[`${field}_${lang}`].root.innerHTML;
            });
        });
    });
}

function loadProfile() {
    fetch('../profile.php')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success' && data.data.profile) {
                populateForm(data.data.profile);
            }
        })
        .catch(error => console.error('Error loading profile:', error));
}

function populateForm(profile) {
    // Populate basic fields
    document.getElementById('dob').value = profile.dob;
    
    // Populate text fields for all languages
    const languages = ['en', 'hi', 'mr'];
    const textFields = ['name', 'occupation', 'address'];
    
    textFields.forEach(field => {
        languages.forEach(lang => {
            const element = document.querySelector(`[name="${field}_${lang}"]`);
            if (element && profile[`${field}_${lang}`]) {
                element.value = profile[`${field}_${lang}`];
            }
        });
    });
    
    // Populate Quill editors
    const quillFields = ['education', 'experience', 'vision'];
    quillFields.forEach(field => {
        languages.forEach(lang => {
            if (quillEditors[`${field}_${lang}`] && profile[`${field}_${lang}`]) {
                quillEditors[`${field}_${lang}`].root.innerHTML = profile[`${field}_${lang}`];
                document.getElementById(`${field}_${lang}_input`).value = profile[`${field}_${lang}`];
            }
        });
    });
}

document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Update hidden inputs with Quill content
    Object.keys(quillEditors).forEach(key => {
        const inputId = `${key}_input`;
        const input = document.getElementById(inputId);
        if (input) {
            input.value = quillEditors[key].root.innerHTML;
        }
    });
    
    const formData = new FormData(this);
    
    fetch('../api/admin/profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            alert('Profile updated successfully!');
        } else {
            alert('Error updating profile: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error updating profile:', error);
        alert('Error updating profile');
    });
});
</script>

<?php include 'includes/footer.php'; ?>