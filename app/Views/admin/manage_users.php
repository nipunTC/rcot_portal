<?= view('includes/header'); ?>
<?= view('includes/navigation'); ?>

<div class="main-content">
    <div class="container-fluid">
       <div class="row">
            <?= view('admin/inc/sidebar'); ?>
            <div class="content-side col-sm-10">
                <h3 class="mb-2"><?= isset($title) ? $title: ''  ?></h3>
                <a href="<?= site_url("/admin/add-user") ?>" class="btn btn-primary mb-3">Add User Account</a>
                <div class="card mb-4">
                    <div class="card-header card-top-content">
                       <form id="userListSearch" class="search-form-users" method="post" action="<?= site_url('/admin/manage-users/seach-user') ?>">
                            <input type="text" class="form-control form-control-sm" value="<?= esc(old('search_text', service('request')->getPost('search_text'))) ?>" name="search_text" id="searchBox" placeholder="Search..">
                            <button type="submit" class="btn btn-sm  ms-1 me-1 btn-secondary"><i class="bi bi-search"></i></button>
                            <button type="button" id="clearSearch" class="btn btn-sm ms-1 clear-btn me-5 btn-outline-secondary" title="Clear Search"><i class="bi bi-x-lg"></i></button>
                            Filter users by : 
                            <select name="type_filter" class="form-select-sm me-2 ms-2" id="type_filter">
                                <option value="" <?= old('type_filter', service('request')->getPost('type_filter')) == '' ? 'selected' : '' ?>>
                                    All User Types
                                </option>

                                <option value="student" <?= old('type_filter', service('request')->getPost('type_filter')) === 'student' ? 'selected' : '' ?>>
                                    Student
                                </option>

                                <option value="lecturer" <?= old('type_filter', service('request')->getPost('type_filter')) === 'lecturer' ? 'selected' : '' ?>>
                                    Lecturer
                                </option>
                            </select>

                            <select name="role_filter" class="form-select-sm me-2" id="role_filter">
                                <option value="" <?= old('role_filter', service('request')->getPost('role_filter')) == '' ? 'selected' : '' ?> >All User Role</option>
                                <option value="admin"  <?= old('role_filter', service('request')->getPost('role_filter')) == 'admin' ? 'selected' : '' ?>>Admin</option>
                                <option value="moderator" <?= old('role_filter', service('request')->getPost('role_filter')) == 'moderator' ? 'selected' : '' ?>>Moderator</option>
                                <option value="user" <?= old('role_filter', service('request')->getPost('role_filter')) == 'user' ? 'selected' : '' ?>>User</option>
                            </select>
                            <select name="status_filter" class="form-select-sm" id="status_filter">
                                <option value="" selected disabled>All User Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                       </form>
                       <form method="get">
                            <label for="per_page">Rows per page</label>
                            <select name="per_page" id="per_page" class="form-select-sm" onchange="this.form.submit()">
                                <option value="15" <?= ($_GET['per_page'] ?? 15) == 15 ? 'selected' : '' ?>>15</option>
                                <option value="25" <?= ($_GET['per_page'] ?? 10) == 25 ? 'selected' : '' ?>>25</option>
                                <option value="50" <?= ($_GET['per_page'] ?? 10) == 50 ? 'selected' : '' ?>>50</option>
                            </select>
                        </form>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered" id="userListLoad">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Registration No</th>
                                    <th>User Type</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($users)): ?>
                                    <?php 
                                        $i = 1;
                                    foreach ($users as $user): ?>
                                    <tr class="<?= $user['id'] == session('user_id') ? 'disabled' : '' ?>">
                                        <td><?= $i ?></td>
                                        <td><?= esc($user['first_name']) ?></td>
                                        <td><?= esc($user['last_name']) ?></td>
                                        <td><?= esc($user['email']) ?></td>
                                        <td><?= esc($user['role']) ?></td>
                                        <td><?= esc($user['is_active'] ? 'Active' : 'Inactive') ?></td>
                                        <td><?= esc($user['registration_no']) ?></td>
                                        <td><?= esc($user['user_type']) ?></td>
                                        <td><?= esc($user['created_at']) ?></td>
                                        <td>
                                            <a href="<?= base_url('admin/edit-user/' . $user['id']) ?>" class="btn btn-secondary btn-sm" ><i class="bi bi-pen"></i> Edit</a>
                                            <a href="<?= base_url('admin/delete-user/' . $user['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?');"><i class="bi bi-trash"></i> Delete</a>
                                        </td>
                                    </tr>
                                    <?php $i++; endforeach; ?>
                                    
                                <?php else: ?>
                                    <tr>
                                        <td colspan="10" align="center"><i class="bi bi-binoculars-fill"></i> No Records Found </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <?= $pager->links() ?>
                    </div>
                </div>
            </div>
       </div>
    </div>
</div>

<?= view('includes/footer'); ?>