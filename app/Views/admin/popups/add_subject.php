<!-- add subject modal -->
<div class="modal fade" id="addSubjectModel" tabindex="-1" aria-labelledby="addSubjectModelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addSubjectModelLabel">Add New Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="<?= site_url('admin/add-subject/') ?>">
                <!-- csrf token -->
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="course_id" class="form-label">Select Subject Related Course <span class="required">*</span></label>
                        <select class="form-select" id="course_id" name="course_id" required>
                            <option value="">Select Course</option>
                            <?php if (!empty($courses) && is_array($courses)): ?>
                                <?php foreach ($courses as $course): ?>
                                    <option value="<?= esc($course['id']) ?>"><?= esc($course['course_name']) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="subject_name" class="form-label">Subject Name <span class="required">*</span></label>
                        <input type="text" class="form-control" id="subject_name" name="subject_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="semester" class="form-label">Select Semester <span class="required">*</span></label>
                        <select class="form-select" id="semester" name="semester" disabled required>
                            <option value="">Select Semester</option>
                            <?php for ($i = 1; $i <= 12; $i++): ?>
                                <option value="<?= $i ?>">Semester <?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="subject_code" class="form-label">Subject Code <span class="required">*</span></label>
                        <input type="text" class="form-control" id="subject_code" name="subject_code" required>
                    </div>
                    <div class="mb-3">
                        <label for="is_active" class="form-label">Is Active <span class="required">*</span></label>
                        <select class="form-select" id="is_active" name="is_active" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer justify-content-start d-flex">
                    <button type="submit" class="btn btn-success"><i class="bi bi-plus-lg"></i> Add Subject</button>
                    <button type="reset" class="btn btn-warning"><i class="bi bi-arrow-clockwise"></i> Reset Form</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i> Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
