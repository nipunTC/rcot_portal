<!-- add course modal -->
<div class="modal fade" id="addCourseModal" tabindex="-1" aria-labelledby="addCourseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCourseModalLabel">Add New Course</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post" action="<?= site_url('admin/add-course/') ?>">
                <!-- csrf token -->
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="course_code" class="form-label">Course Code <span class="required">*</span></label>
                        <input type="text" class="form-control" id="course_code" name="course_code" required>
                    </div>
                    <div class="mb-3">
                        <label for="course_name" class="form-label">Course Name <span class="required">*</span></label>
                        <input type="text" class="form-control" id="course_name" name="course_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="total_semesters" class="form-label">Total Semesters <span class="required">*</span></label>
                        <input type="number" class="form-control" id="total_semesters" name="total_semesters" required>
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
                    <button type="submit" class="btn btn-success"><i class="bi bi-plus-lg"></i> Add Course</button>
                    <button type="reset" class="btn btn-warning"><i class="bi bi-arrow-clockwise"></i> Reset Form</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i> Close</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- edit course modal -->
<?php if(isset($courses)): ?>
    <?php foreach($courses as $course): ?>
        <div class="modal fade" id="editCourse<?=$course['id'] ?>" tabindex="-1" aria-labelledby="editCourseModalLabel<?=$course['id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editCourseModalLabel<?=$course['id'] ?>">Edit Course</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="<?= site_url('admin/editCourse/').$course['id'] ?>">
                        <!-- csrf token -->
                        <?= csrf_field() ?>
                        <div class="modal-body">
                            <input type="hidden" id="edit_course_id" name="course_id" value="<?= esc($course['id']) ?>">
                            <div class="mb-3">
                                <label for="edit_course_code" class="form-label">Course Code <span class="required">*</span></label>
                                <input type="text" class="form-control" id="edit_course_code" value="<?= esc($course['course_code']) ?>" name="course_code" required>
                            </div>  
                            <div class="mb-3">
                                <label for="edit_course_name" class="form-label">Course Name <span class="required">*</span></label>
                                <input type="text" class="form-control" id="edit_course_name" value="<?= esc($course['course_name']) ?>" name="course_name" required>
                            </div>  
                                <div class="mb-3">
                                    <label for="edit_total_semesters" class="form-label">Total Semesters <span class="required">*</span></label>
                                    <input type="number" class="form-control" id="edit_total_semesters" value="<?= esc($course['total_semesters']) ?>" name="total_semesters" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_description" class="form-label">Description</label>
                                <textarea class="form-control" id="edit_description" name="description"><?= esc($course['description']) ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="edit_is_active" class="form-label">Is Active <span class="required">*</span></label>
                                <select class="form-select" id="edit_is_active" name="is_active" required>
                                    <option value="1" <?= $course['is_active'] == 1 ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= $course['is_active'] == 0 ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success">Save Changes</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
