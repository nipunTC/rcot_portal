<?= view('includes/header'); ?>
<?= view('includes/navigation'); ?>

<div class="main-content">
    <div class="container-fluid">
       <div class="row">
            <?= view('admin/inc/sidebar'); ?>
            <div class="content-side col-sm-10">
                <h3 class="mb-2"><?= isset($title) ? $title: ''  ?></h3>
               
                <div class="content-container row">
                    <div class="content-course-list card mb-4 col-sm-8">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-sm-6 d-flex align-items-center">
                                    <h5>Course List</h5>
                                </div>
                                <!-- popup trigger -->
                                <div class="col-sm-6 text-end">
                                    <button class="btn btn-primary site-btn-sm" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                                        <i class="bi bi-plus-lg"></i> Add Course
                                    </button>
                                </div>
                            </div>
                        </div>
                        <table class="table table-bordered" id="coursesTable">
                            <thead>
                                <tr class="table-secondary table-header">
                                    <th>#</th>
                                    <th>Course Code</th>
                                    <th>Course Name</th>
                                    <th>Total Semesters</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($courses) && is_array($courses)): ?>
                                    <?php $i = 1; foreach ($courses as $course): ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= esc($course['course_code']) ?></td>
                                            <td><?= esc($course['course_name']) ?></td>
                                            <td><?= esc($course['total_semesters']) ?></td>
                                            <td class="action-btns">
                                                <div class="button-container d-flex gap-2">
                                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editCourse<?= $course['id'] ?>"><i class="bi bi-pencil-square"></i></button>
                                                    <button class="btn btn-sm btn-danger delete-course-btn" data-id="<?= esc($course['id']) ?>"><i class="bi bi-trash3-fill"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center">No courses found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="content-course-list card mb-4 col-sm-4">
                            <div class="card-header">
                              <div class="row">
                                <div class="col-sm-6 d-flex align-items-center">
                                    <h5>Subject List</h5>
                                </div>
                                <div class="col-sm-6 text-end d-flex align-items-center justify-content-end">
                                    <button class="btn btn-primary site-btn-sm" data-bs-toggle="modal" data-bs-target="#addSubjectModel">
                                         <i class="bi bi-plus-lg"></i> Add Subject
                                    </button>
                                </div>
                              </div>
                            </div>
                            <div class="card-body">
                                <form action="<?= base_url('/admin/add-subject') ?>" method="post" id="addSubjectForm">
                                <label for="CourseSelectForSearch">Select Course to Filter Subjects:</label>
                                <select class="form-select form-select-sm mb-3" aria-label="Large select example">
                                    <option selected>Show All Subjects</option>
                                    <?php foreach ($courses as $course): ?>
                                        <option value="<?= esc($course['id']) ?>"><?= esc($course['course_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                </form>
                                <div class="subject-cardbox-container">
                                    <?php if (!empty($subjects) && is_array($subjects)): ?>
                                        <?php foreach ($subjects as $subject): ?>
                                            <div class="subject-card">
                                                <div class="subject-card-row">
                                                    <div class="left-side">
                                                        <div class="icon-side">
                                                            <i class="bi bi-journal-bookmark"></i>
                                                        </div>
                                                        <div class="text-side">
                                                            <div class="title">
                                                                <?= esc($subject['subject_name']) ?>
                                                            </div>
                                                            <div class="small">
                                                                Semester <?= esc($subject['semester']) ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="right-side">
                                                        <div class="action-btns d-flex gap-2 justify-content-end">
                                                            <button class="btn btn-primary-color btn-sm" data-bs-toggle="modal" data-bs-target="#editSubject<?= $subject['id'] ?>"><i class="bi bi-pencil-square"></i></button>
                                                            <button class="btn btn-sm btn-danger delete-subject-btn" data-id="<?= esc($subject['id']) ?>"><i class="bi bi-trash3-fill"></i></button>    
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                          <!-- pagination -->
                                            <div class="d-flex justify-content-center mt-3">
                                                <?= $pager->links() ?>
                                            </div>
                                    <?php else: ?>
                                        <p>No subjects found.</p>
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
<?= view('admin/popups/add_course'); ?>
<?= view('admin/popups/add_subject'); ?>
<?= view('includes/footer'); ?>