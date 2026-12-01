<?= view('includes/header'); ?>
<?= view('includes/navigation'); ?>

<div class="main-content">
    <div class="container-fluid">
       <div class="row">
            <?= view('admin/inc/sidebar'); ?>
            <div class="content-side col-sm-10">
                
                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4 mt-3">
                    <div>
                        <h4><i class="fas fa-file-alt me-2"></i>Past Papers Management</h4>
                        <p class="text-muted mb-0">Manage, approve, and organize all past papers</p>
                    </div>
                    <a href="<?= base_url('/admin/manage-pastpaper') ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add New Paper
                    </a>
                </div>

                <!-- Alerts -->
                <?php if(session()->has('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle me-2"></i><?= session('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session()->has('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle me-2"></i><?= session('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="card stat-card stat-total" onclick="filterTable('all')" style="cursor:pointer;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted mb-1">Total Papers</h6>
                                        <h3 class="mb-0"><?= $totalPapers ?? 0 ?></h3>
                                    </div>
                                    <div class="fs-1 text-primary opacity-50">
                                        <i class="fas fa-file"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card stat-card stat-verified" onclick="filterTable('verified')" style="cursor:pointer;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted mb-1">Verified</h6>
                                        <h3 class="mb-0 text-success"><?= $verifiedPapers ?? 0 ?></h3>
                                    </div>
                                    <div class="fs-1 text-success opacity-50">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card stat-card stat-pending" onclick="filterTable('pending')" style="cursor:pointer;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted mb-1">Pending</h6>
                                        <h3 class="mb-0 text-warning"><?= $pendingPapers ?? 0 ?></h3>
                                    </div>
                                    <div class="fs-1 text-warning opacity-50">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="card stat-card stat-active" onclick="filterTable('active')" style="cursor:pointer;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-muted mb-1">Active</h6>
                                        <h3 class="mb-0 text-info"><?= $activePapers ?? 0 ?></h3>
                                    </div>
                                    <div class="fs-1 text-info opacity-50">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="<?= base_url('/admin/pastpaper-list') ?>" id="filterForm">
                            <div class="row">
                                <div class="col-md-2 mb-2">
                                    <label class="form-label fw-bold small">Search</label>
                                    <input type="text" name="search" class="form-control form-control-sm" 
                                           placeholder="Search papers..." 
                                           value="<?= $filters['search'] ?? '' ?>">
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="form-label fw-bold small">Verification</label>
                                    <select name="verified" class="form-select form-select-sm">
                                        <option value="">All</option>
                                        <option value="1" <?= (isset($filters['verified']) && $filters['verified'] == '1') ? 'selected' : '' ?>>Verified</option>
                                        <option value="0" <?= (isset($filters['verified']) && $filters['verified'] == '0') ? 'selected' : '' ?>>Pending</option>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="form-label fw-bold small">Status</label>
                                    <select name="active" class="form-select form-select-sm">
                                        <option value="">All</option>
                                        <option value="1" <?= (isset($filters['active']) && $filters['active'] == '1') ? 'selected' : '' ?>>Active</option>
                                        <option value="0" <?= (isset($filters['active']) && $filters['active'] == '0') ? 'selected' : '' ?>>Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-2">
                                    <label class="form-label fw-bold small">Course ID</label>
                                    <input type="number" name="course_id" class="form-control form-control-sm" 
                                           placeholder="Course ID" 
                                           value="<?= $filters['course_id'] ?? '' ?>">
                                </div>
                                <div class="col-md-1 mb-2">
                                    <label class="form-label fw-bold small">Year</label>
                                    <select name="year" class="form-select form-select-sm">
                                        <option value="">All Years</option>
                                        <?php for($i = date('Y'); $i >= 2010; $i--): ?>
                                            <option value="<?= $i ?>" <?= (isset($filters['year']) && $filters['year'] == $i) ? 'selected' : '' ?>>
                                                <?= $i ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-md-1 mb-2">
                                    <label class="form-label fw-bold small">Month</label>
                                    <select name="month" class="form-select form-select-sm">
                                        <option value="">All Months</option>
                                        <option value="01" <?= (isset($filters['month']) && $filters['month'] == '01') ? 'selected' : '' ?>>January</option>
                                        <option value="02" <?= (isset($filters['month']) && $filters['month'] == '02') ? 'selected' : '' ?>>February</option>
                                        <option value="03" <?= (isset($filters['month']) && $filters['month'] == '03') ? 'selected' : '' ?>>March</option>
                                        <option value="04" <?= (isset($filters['month']) && $filters['month'] == '04') ? 'selected' : '' ?>>April</option>
                                        <option value="05" <?= (isset($filters['month']) && $filters['month'] == '05') ? 'selected' : '' ?>>May</option>
                                        <option value="06" <?= (isset($filters['month']) && $filters['month'] == '06') ? 'selected' : '' ?>>June</option>
                                        <option value="07" <?= (isset($filters['month']) && $filters['month'] == '07') ? 'selected' : '' ?>>July</option>
                                        <option value="08" <?= (isset($filters['month']) && $filters['month'] == '08') ? 'selected' : '' ?>>August</option>
                                        <option value="09" <?= (isset($filters['month']) && $filters['month'] == '09') ? 'selected' : '' ?>>September</option>
                                        <option value="10" <?= (isset($filters['month']) && $filters['month'] == '10') ? 'selected' : '' ?>>October</option>
                                        <option value="11" <?= (isset($filters['month']) && $filters['month'] == '11') ? 'selected' : '' ?>>November</option>
                                        <option value="12" <?= (isset($filters['month']) && $filters['month'] == '12') ? 'selected' : '' ?>>December</option>
                                    </select>
                                </div>
                                <div class="col-md-2 mt-2 d-flex flex-column align-items-center">
                                    <span class="ms-2 text-muted small">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Showing <?= count($pastPapers ?? []) ?> of <?= $total ?? 0 ?> papers
                                    </span>
                                    <div class="d-flex algn-items-center">
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="fas fa-filter me-1"></i> Apply Filters
                                        </button>
                                        <a href="<?= base_url('/admin/pastpaper-list') ?>" class="btn ms-1 btn-secondary btn-sm">
                                            <i class="fas fa-undo me-1"></i> Reset
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Bulk Actions -->
                <div class="bulk-actions" id="bulkActions" style="display:none;">
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <span class="fw-bold"><i class="fas fa-check-double me-2"></i>Bulk Actions:</span>
                                <button type="button" class="btn btn-success btn-sm" onclick="bulkApprove()">
                                    <i class="fas fa-check me-1"></i> Approve
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" onclick="bulkDelete()">
                                    <i class="fas fa-trash me-1"></i> Delete
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm" onclick="clearSelection()">
                                    <i class="fas fa-times me-1"></i> Clear
                                </button>
                                <span class="ms-2 text-muted" id="selectedCount">0 selected</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0"><i class="fas fa-list me-2"></i>All Past Papers</h5>
                            <div class="d-flex gap-2">
                                <select id="sortBy" class="form-select form-select-sm" style="width: 150px;" onchange="applySort()">
                                    <option value="id" <?= ($filters['sort_by'] ?? '') == 'id' ? 'selected' : '' ?>>Sort By</option>
                                    <option value="title" <?= ($filters['sort_by'] ?? '') == 'title' ? 'selected' : '' ?>>Title</option>
                                    <option value="year" <?= ($filters['sort_by'] ?? '') == 'year' ? 'selected' : '' ?>>Year</option>
                                    <option value="month" <?= ($filters['sort_by'] ?? '') == 'month' ? 'selected' : '' ?>>Month</option>
                                    <option value="created_at" <?= ($filters['sort_by'] ?? '') == 'created_at' ? 'selected' : '' ?>>Created Date</option>
                                    <option value="download_count" <?= ($filters['sort_by'] ?? '') == 'download_count' ? 'selected' : '' ?>>Downloads</option>
                                </select>
                                <select id="sortOrder" class="form-select form-select-sm" style="width: 100px;" onchange="applySort()">
                                    <option value="DESC" <?= ($filters['sort_order'] ?? '') == 'DESC' ? 'selected' : '' ?>>Desc</option>
                                    <option value="ASC" <?= ($filters['sort_order'] ?? '') == 'ASC' ? 'selected' : '' ?>>Asc</option>
                                </select>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th width="40">
                                            <input type="checkbox" class="form-check-input" id="selectAll" onclick="toggleAll(this)">
                                        </th>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Course</th>
                                        <th>Sem.</th>
                                        <th>Subject</th>
                                        <th>Exam Type</th>
                                        <th>Year</th>
                                        <th>Month</th>
                                        <th>Drive</th>
                                        <th>Uploader</th>
                                        <th>Verification</th>
                                        <th>Status</th>
                                        <th>Downloads</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(isset($pastPapers) && !empty($pastPapers)): ?>
                                        <?php foreach($pastPapers as $paper): ?>
                                            <tr id="row-<?= $paper['id'] ?>" 
                                                data-verified="<?= $paper['is_verified'] ?>" 
                                                data-active="<?= $paper['is_active'] ?>">
                                                <td>
                                                    <input type="checkbox" class="row-checkbox form-check-input" value="<?= $paper['id'] ?>" onclick="updateBulkActions()">
                                                </td>
                                                <td><strong><?= $paper['id'] ?></strong></td>
                                                <td><?= esc($paper['title']) ?></td>
                                                <td><?= esc($paper['course_id']) ?></td>
                                                <td><?= esc($paper['semester_id']) ?></td>
                                                <td><?= esc($paper['subject_id']) ?></td>
                                                <td><?= esc($paper['exam_type_id']) ?></td>
                                                <td><?= $paper['year'] ?></td>
                                                <td>
                                                    <?php 
                                                        $monthNum = $paper['month'];
                                                        $dateObj = DateTime::createFromFormat('!m', $monthNum);
                                                        echo $dateObj->format('F'); // Output full month name
                                                    ?>
                                                </td>
                                                <td>
                                                    <a href="<?= $paper['drive_link'] ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Open in Google Drive">
                                                        <i class="fab fa-google-drive"></i>
                                                    </a>
                                                </td>
                                                <td>
                                                    <?php
                                                    
                                                    $getUser = new \App\Models\UserModel();
                                                    $uploader = $getUser->find($paper['uploader_id']);
                                                    echo $uploader ? esc($uploader['first_name']). ' ' . esc($uploader['last_name']) : 'Unknown';
                                                    
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php if($paper['is_verified'] == 1): ?>
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check-circle me-1"></i>Verified
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning">
                                                            <i class="fas fa-clock me-1"></i>Pending
                                                        </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if($paper['is_active'] == 1): ?>
                                                        <span class="badge bg-info">Active</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Inactive</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= $paper['download_count'] ?? 0 ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <button type="button" class="btn btn-warning edit-btn" 
                                                                data-id="<?= $paper['id'] ?>"
                                                                data-title="<?= esc($paper['title']) ?>"
                                                                data-course="<?= $paper['course_id'] ?>"
                                                                data-semester="<?= $paper['semester_id'] ?>"
                                                                data-subject="<?= $paper['subject_id'] ?>"
                                                                data-examtype="<?= $paper['exam_type_id'] ?>"
                                                                data-year="<?= $paper['year'] ?>"
                                                                data-month="<?= $paper['month'] ?>"
                                                                data-drive="<?= $paper['drive_link'] ?>"
                                                                data-uploader="<?= $paper['uploader_id'] ?>"
                                                                data-verified="<?= $paper['is_verified'] ?>"
                                                                data-active="<?= $paper['is_active'] ?>"
                                                                title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        
                                                        <?php if($paper['is_verified'] == 0): ?>
                                                            <button type="button" class="btn btn-success approve-btn" 
                                                                    data-id="<?= $paper['id'] ?>" 
                                                                    data-title="<?= esc($paper['title']) ?>"
                                                                    title="Approve">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        <?php else: ?>
                                                            <button type="button" class="btn btn-warning reject-btn" 
                                                                    data-id="<?= $paper['id'] ?>" 
                                                                    data-title="<?= esc($paper['title']) ?>"
                                                                    title="Reject">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                        
                                                        <button type="button" class="btn <?= $paper['is_active'] ? 'btn-secondary' : 'btn-success' ?> toggle-btn" 
                                                                data-id="<?= $paper['id'] ?>" 
                                                                data-title="<?= esc($paper['title']) ?>" 
                                                                data-status="<?= $paper['is_active'] ?>"
                                                                title="<?= $paper['is_active'] ? 'Deactivate' : 'Activate' ?>">
                                                            <i class="fas <?= $paper['is_active'] ? 'fa-eye-slash' : 'fa-eye' ?>"></i>
                                                        </button>
                                                        
                                                        <button type="button" class="btn btn-danger delete-btn" 
                                                                data-id="<?= $paper['id'] ?>" 
                                                                data-title="<?= esc($paper['title']) ?>"
                                                                title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="15" class="text-center py-5">
                                                <i class="fas fa-inbox fa-4x text-muted mb-3 d-block"></i>
                                                <h5 class="text-muted">No past papers found</h5>
                                                <p class="text-muted">Try adjusting your filters or add a new paper.</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="text-muted small">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Showing <strong><?= count($pastPapers ?? []) ?></strong> of <strong><?= $total ?? 0 ?></strong> papers
                                    <?php if(isset($pager)): ?>
                                        (Page <strong><?= $currentPage ?? 1 ?></strong> of <strong><?= $pager->getPageCount() ?></strong>)
                                    <?php endif; ?>
                                </div>
                                <?php if(isset($pager)): ?>
                                    <?= $pager->links() ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
       </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addPaperModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>Add New Past Paper</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/pastpapers/add') ?>" method="POST" id="addForm">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label required">Paper Title</label>
                            <input type="text" name="title" class="form-control" placeholder="Enter paper title" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Course ID</label>
                            <input type="number" name="course_id" class="form-control" placeholder="Enter course ID" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Semester ID</label>
                            <input type="number" name="semester_id" class="form-control" placeholder="Enter semester ID" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Subject ID</label>
                            <input type="number" name="subject_id" class="form-control" placeholder="Enter subject ID" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Exam Type ID</label>
                            <input type="number" name="exam_type_id" class="form-control" placeholder="Enter exam type ID" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Year</label>
                            <select name="year" class="form-select" required>
                                <option value="">Select Year</option>
                                <?php for($i = date('Y'); $i >= 2010; $i--): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Month</label>
                            <select name="month" class="form-select" required>
                                <option value="">Select Month</option>
                                <option value="January">January</option>
                                <option value="February">February</option>
                                <option value="March">March</option>
                                <option value="April">April</option>
                                <option value="May">May</option>
                                <option value="June">June</option>
                                <option value="July">July</option>
                                <option value="August">August</option>
                                <option value="September">September</option>
                                <option value="October">October</option>
                                <option value="November">November</option>
                                <option value="December">December</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label required">Google Drive Link</label>
                            <input type="url" name="drive_link" class="form-control" placeholder="https://drive.google.com/..." required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Uploader ID</label>
                            <input type="number" name="uploader_id" class="form-control" placeholder="Enter uploader ID" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check mt-4">
                                <input type="checkbox" name="is_verified" value="1" class="form-check-input" id="addVerified">
                                <label class="form-check-label" for="addVerified">Mark as Verified</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="addActive" checked>
                                <label class="form-check-label" for="addActive">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Save Paper
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editPaperModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Past Paper</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/pastpapers/update') ?>" method="POST" id="editForm">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label required">Paper Title</label>
                            <input type="text" name="title" id="edit_title" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Course ID</label>
                            <input type="number" name="course_id" id="edit_course" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Semester ID</label>
                            <input type="number" name="semester_id" id="edit_semester" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Subject ID</label>
                            <input type="number" name="subject_id" id="edit_subject" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Exam Type ID</label>
                            <input type="number" name="exam_type_id" id="edit_examtype" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Year</label>
                            <select name="year" id="edit_year" class="form-select" required>
                                <?php for($i = date('Y'); $i >= 2010; $i--): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Month</label>
                            <select name="month" id="edit_month" class="form-select" required>
                                <option value="01" <?= (isset($filters['month']) && $filters['month'] == '01') ? 'selected' : '' ?>>January</option>
                                <option value="02" <?= (isset($filters['month']) && $filters['month'] == '02') ? 'selected' : '' ?>>February</option>
                                <option value="03" <?= (isset($filters['month']) && $filters['month'] == '03') ? 'selected' : '' ?>>March</option>
                                <option value="04" <?= (isset($filters['month']) && $filters['month'] == '04') ? 'selected' : '' ?>>April</option>
                                <option value="05" <?= (isset($filters['month']) && $filters['month'] == '05') ? 'selected' : '' ?>>May</option>
                                <option value="06" <?= (isset($filters['month']) && $filters['month'] == '06') ? 'selected' : '' ?>>June</option>
                                <option value="07" <?= (isset($filters['month']) && $filters['month'] == '07') ? 'selected' : '' ?>>July</option>
                                <option value="08" <?= (isset($filters['month']) && $filters['month'] == '08') ? 'selected' : '' ?>>August</option>
                                <option value="09" <?= (isset($filters['month']) && $filters['month'] == '09') ? 'selected' : '' ?>>September</option>
                                <option value="10" <?= (isset($filters['month']) && $filters['month'] == '10') ? 'selected' : '' ?>>October</option>
                                <option value="11" <?= (isset($filters['month']) && $filters['month'] == '11') ? 'selected' : '' ?>>November</option>
                                <option value="12" <?= (isset($filters['month']) && $filters['month'] == '12') ? 'selected' : '' ?>>December</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label required">Google Drive Link</label>
                            <input type="url" name="drive_link" id="edit_drive" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Uploader ID</label>
                            <input type="number" name="uploader_id" id="edit_uploader" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-check mt-4">
                                <input type="checkbox" name="is_verified" value="1" class="form-check-input" id="editVerified">
                                <label class="form-check-label" for="editVerified">Mark as Verified</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="editActive">
                                <label class="form-check-label" for="editActive">Active</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update Paper
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/pastpapers/delete') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="delete_id">
                <div class="modal-body">
                    <p>Are you sure you want to delete this past paper?</p>
                    <p><strong>Title:</strong> <span id="delete_title" class="text-primary"></span></p>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        This action cannot be undone!
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Edit button
    $('.edit-btn').click(function() {
        $('#edit_id').val($(this).data('id'));
        $('#edit_title').val($(this).data('title'));
        $('#edit_course').val($(this).data('course'));
        $('#edit_semester').val($(this).data('semester'));
        $('#edit_subject').val($(this).data('subject'));
        $('#edit_examtype').val($(this).data('examtype'));
        $('#edit_year').val($(this).data('year'));
        $('#edit_month').val($(this).data('month'));
        $('#edit_drive').val($(this).data('drive'));
        $('#edit_uploader').val($(this).data('uploader'));
        $('#editVerified').prop('checked', $(this).data('verified') == 1);
        $('#editActive').prop('checked', $(this).data('active') == 1);
        $('#editPaperModal').modal('show');
    });

    // Approve button
    $('.approve-btn').click(function() {
        let id = $(this).data('id');
        let title = $(this).data('title');
        Swal.fire({
            title: 'Approve Paper?',
            html: `Are you sure you want to approve <strong>"${title}"</strong>?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#dc3545',
            confirmButtonText: 'Yes, approve it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `<?= base_url('admin/pastpapers/approve') ?>/${id}`;
            }
        });
    });

    // Reject button
    $('.reject-btn').click(function() {
        let id = $(this).data('id');
        let title = $(this).data('title');
        Swal.fire({
            title: 'Reject Paper?',
            html: `Are you sure you want to reject <strong>"${title}"</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#dc3545',
            confirmButtonText: 'Yes, reject it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `<?= base_url('admin/pastpapers/reject') ?>/${id}`;
            }
        });
    });

    // Toggle status button
    $('.toggle-btn').click(function() {
        let id = $(this).data('id');
        let title = $(this).data('title');
        let status = $(this).data('status');
        let action = status == 1 ? 'deactivate' : 'activate';
        let confirmColor = status == 1 ? '#dc3545' : '#28a745';
        
        Swal.fire({
            title: `${action.charAt(0).toUpperCase() + action.slice(1)} Paper?`,
            html: `Are you sure you want to ${action} <strong>"${title}"</strong>?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: confirmColor,
            cancelButtonColor: '#6c757d',
            confirmButtonText: `Yes, ${action} it!`,
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `<?= base_url('admin/pastpapers/toggleStatus') ?>/${id}`;
            }
        });
    });

    // Delete button
    $('.delete-btn').click(function() {
        $('#delete_id').val($(this).data('id'));
        $('#delete_title').text($(this).data('title'));
        $('#deleteModal').modal('show');
    });

    // Auto-hide alerts
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
});

// Apply sorting
function applySort() {
    var sortBy = document.getElementById('sortBy').value;
    var sortOrder = document.getElementById('sortOrder').value;
    var currentUrl = new URL(window.location.href);
    currentUrl.searchParams.set('sort_by', sortBy);
    currentUrl.searchParams.set('sort_order', sortOrder);
    window.location.href = currentUrl.href;
}

// Filter table by clicking stat cards
function filterTable(type) {
    var currentUrl = new URL(window.location.href);
    currentUrl.searchParams.delete('verified');
    currentUrl.searchParams.delete('active');
    currentUrl.searchParams.delete('search');
    
    if (type === 'verified') {
        currentUrl.searchParams.set('verified', '1');
    } else if (type === 'pending') {
        currentUrl.searchParams.set('verified', '0');
    } else if (type === 'active') {
        currentUrl.searchParams.set('active', '1');
    }
    
    window.location.href = currentUrl.href;
}

// Bulk actions
function toggleAll(master) {
    $('.row-checkbox').prop('checked', $(master).prop('checked'));
    updateBulkActions();
}

function updateBulkActions() {
    let checked = $('.row-checkbox:checked').length;
    $('#selectedCount').text(checked + ' selected');
    if (checked > 0) {
        $('#bulkActions').slideDown(300);
    } else {
        $('#bulkActions').slideUp(300);
    }
}

function clearSelection() {
    $('.row-checkbox').prop('checked', false);
    $('#selectAll').prop('checked', false);
    updateBulkActions();
}

function bulkApprove() {
    let ids = $('.row-checkbox:checked').map(function() { return $(this).val(); }).get();
    if (ids.length === 0) {
        Swal.fire('Error', 'Please select at least one paper.', 'error');
        return;
    }
    Swal.fire({
        title: 'Bulk Approve?',
        html: `Are you sure you want to approve <strong>${ids.length}</strong> paper(s)?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#dc3545',
        confirmButtonText: 'Yes, approve all!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url('admin/pastpapers/bulkApprove') ?>',
                type: 'POST',
                data: { ids: ids },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Success!', response.message, 'success')
                            .then(() => location.reload());
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                }
            });
        }
    });
}

function bulkDelete() {
    let ids = $('.row-checkbox:checked').map(function() { return $(this).val(); }).get();
    if (ids.length === 0) {
        Swal.fire('Error', 'Please select at least one paper.', 'error');
        return;
    }
    Swal.fire({
        title: 'Bulk Delete?',
        html: `Are you sure you want to delete <strong>${ids.length}</strong> paper(s)?<br><span class="text-danger">This cannot be undone!</span>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete all!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url('admin/pastpapers/bulkDelete') ?>',
                type: 'POST',
                data: { ids: ids },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Deleted!', response.message, 'success')
                            .then(() => location.reload());
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                }
            });
        }
    });
}
</script>

<style>
    .required::after {
        content: " *";
        color: #dc3545;
        font-weight: bold;
    }
    .stat-card {
        transition: transform 0.2s;
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
    }
    .bulk-actions {
        display: none;
    }
    .content-side {
        padding: 20px;
    }
    .table th {
        background-color: #f8f9fa;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #dee2e6;
    }
    .table td {
        vertical-align: middle;
        font-size: 0.9rem;
    }
    .pagination {
        margin-bottom: 0;
    }
    .page-link {
        color: #0d6efd;
    }
    .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
    }
</style>

<?= view('includes/footer'); ?>