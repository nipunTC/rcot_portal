<?= view('includes/header'); ?>
<?= view('includes/navigation'); ?>

<div class="main-content">
    <div class="container-fluid">
       <div class="row">
            <?= view('admin/inc/sidebar'); ?>
            <div class="content-side col-sm-8">
                <div class="update-user-form">
                    <h2 class="mb-4">Edit User</h2>
                    <form method="post" action="<?= base_url('admin/update-user/' . $user['id']) ?>">
                       <?= csrf_field() ?>
                        <input type="hidden" id="edit_user_id" name="id">
                        
                        <div class="modal-body">
                            <!-- Alert container -->
                            <div id="alertContainer"></div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">First Name *</label>
                                        <input type="text" class="form-control" id="edit_first_name" value="<?= esc($user['first_name']) ?>" name="first_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Last Name *</label>
                                        <input type="text" class="form-control" id="edit_last_name" value="<?= esc($user['last_name']) ?>" name="last_name" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" id="edit_email"  value="<?= esc($user['email']) ?>" name="email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Registration Number</label>
                                <input type="text" class="form-control" value="<?= esc($user['registration_no']) ?>" id="registration_no" name="registration_no">
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Role *</label>
                                        <select class="form-select" id="role" name="role" required>
                                            <option value="user" 
                                            <?= $user['role'] === 'user' ? 'selected' : '' ?>
                                            >User</option>
                                            <option value="contributor"
                                            <?= $user['role'] === 'moderator' ? 'selected' : '' ?>
                                            >Moderator</option>
                                            <option value="admin"
                                            <?= $user['role'] === 'admin' ? 'selected' : '' ?>
                                            >Admin</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">User Type *</label>
                                        <select class="form-select" id="user_type" name="user_type" required>
                                            <option value="student"
                                            <?= $user['user_type'] === 'student' ? 'selected' : '' ?>
                                            >Student</option>
                                            <option value="lecturer"
                                            <?= $user['user_type'] === 'lecturer' ? 'selected' : '' ?>
                                            >Lecturer</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Status *</label>
                                        <select class="form-select" id="is_active" name="is_active" required>
                                            <option value="1"
                                            <?= $user['is_active'] == 1 ? 'selected' : '' ?>
                                            >Active</option>
                                            <option value="0"
                                            <?= $user['is_active'] == 0 ? 'selected' : '' ?>
                                            >Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Password Update (Optional) -->
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Change Password (Optional)</h6>
                                    <small class="text-muted">Leave blank to keep current password</small>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label">New Password</label>
                                        <input type="password" class="form-control" id="password" name="password">
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label" for="confirm_password">Confirm Password</label>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-footer d-flex">
                            <button type="submit" class="btn btn-primary">Update User</button>
                            <!-- back button -->
                            <a href="<?= previous_url()  ?>" class="btn btn-secondary ms-2">Go Back</a>
                            
                        </div>
                    </form>
                </div>
            </div>
       </div>
    </div>
</div>
<?= view('includes/footer'); ?>