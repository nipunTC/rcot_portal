<?= view('includes/header'); ?>
<?= view('includes/navigation'); ?>
<div class="main-content">
    <div class="container-fluid">
       <div class="row">
            <?= view('admin/inc/sidebar'); ?>
            <div class="content-side col-sm-10">
                <div class="dashboard-overview">
                    <div class="row">
                        <div class="card">
                            <h4>Pending Approval Papers</h4>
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
                                                <?php if(isset($pendingPapers) && !empty($pendingPapers)): ?>
                                                    <?php foreach($pendingPapers as $paper): ?>
                                                        <tr id="row-<?= $paper['id'] ?>" 
                                                            data-verified="<?= $paper['is_verified'] ?>" 
                                                            data-active="<?= $paper['is_active'] ?>">
                                                            <td>
                                                                <input type="checkbox" class="row-checkbox form-check-input" value="<?= $paper['id'] ?>" onclick="updateBulkActions()">
                                                            </td>
                                                            <td><strong><?= $paper['id'] ?></strong></td>
                                                            <td>
                                                                <?php
                                                                $getCourse = new \App\Models\CourseModel();
                                                                $course = $getCourse->find($paper['course_id']);
                                                                echo $course ? esc($course['course_name']) : 'Unknown';
                                                                ?>
                                                            </td>
                                                            <td><?= esc($paper['semester_id']) ?></td>
                                                            <td>
                                                                <?php
                                                                $getSubject = new \App\Models\SubjectModel();
                                                                $subject = $getSubject->find($paper['subject_id']);
                                                                echo $subject ? esc($subject['subject_name']) : 'Unknown';
                                                                ?>
                                                            </td>
                                                            <td>
                                                                <?php
                                                                   if($paper['exam_type_id'] == 1) {
                                                                       echo 'Theory';
                                                                   } elseif($paper['exam_type_id'] == 2) {
                                                                       echo 'Practical';
                                                                   } else {
                                                                       echo 'Unknown';
                                                                   }
                                                                ?>
                                                            </td>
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
                                                                    <button type="button" class="btn btn-success approve-btn" 
                                                                            data-id="<?= $paper['id'] ?>" 
                                                                            data-title="<?= esc($paper['title']) ?>"
                                                                            title="Approve">
                                                                        <i class="fas fa-check"></i> Mark as Approved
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
                        </div>
                    </div>
                </div>
            </div>
       </div>
    </div>
</div>
<?= view('includes/footer'); ?>