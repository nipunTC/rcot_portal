<!-- add new user form -->
<?= view('includes/header'); ?>
<?= view('includes/navigation'); ?>

<div class="main-content">
    <div class="container-fluid">
       <div class="row">
            <?= view('admin/inc/sidebar'); ?>
            <div class="content-side col-sm-8">
                <div class="update-user-form">
                    <h2 class="mb-4">Add New User</h2>
                    <form method="post" action="<?= base_url('admin/add-user/') ?>">
                        <div class="row mb-3">
                            <div class="col-sm">
                                <label for="first_name" class="form-label">First Name <span class="required">*</span></label>
                                <input type="text" class="form-control" id="first_name" name="first_name"  required>
                            </div>
                            <div class="col-sm">
                                <label for="last_name" class="form-label">Last Name <span class="required">*</span></label>
                                <input type="text" class="form-control" id="last_name" name="last_name"  required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <label for="registration_no" class="form-label">Registration Number <span class="required">*</span></label>
                                <input type="text" class="form-control" id="registration_no" name="registration_no"  required>  
                            </div>
                            <div class="col-sm">
                                <label for="email" class="form-label">Email Address <span class="required">*</span></label>
                                <input type="email" class="form-control" id="email" name="email"  required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm">
                                <label for="role" class="form-label">Role <span class="required">*</span></label>
                                    <select class="form-select" id="role" name="role" required>
                                        <option value="admin" >Admin</option>
                                        <option value="moderator" >Moderator</option>
                                        <option value="user" >User</option>
                                    </select>
                            </div>
                            <div class="col-sm">
                                <label for="is_active" class="form-label">Status <span class="required">*</span></label>
                                <select class="form-select" id="is_active" name="is_active" required>
                                    <option value="1" >Active</option>
                                    <option value="0" >Inactive</option>
                                </select>
                            </div>
                             <div class="col-sm">
                                <label for="user_type" class="form-label">Status <span class="required">*</span></label>
                                <select class="form-select" id="user_type" name="user_type" required>
                                    <option value="student" >Student</option>
                                    <option value="lecturer" >Lecturer</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm">
                                <div class="form-group">
                                    <label for="password" class="form-label">Password <span class="required">*</span></label>
                                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter Your Password" required>   
                                </div>
                            </div>
                                <div class="col-sm">
                                    <div class="form-group">
                                        <label for="re_password" class="form-label">Re-Enter Password <span class="required">*</span></label>
                                        <input type="password" class="form-control" name="re_password" id="re_password" placeholder="Type Your Password Again" required>    
                                    </div>
                                </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Update User</button>
                    </form>
                </div>
            </div>
       </div>
    </div>
</div>
<?= view('includes/footer'); ?>