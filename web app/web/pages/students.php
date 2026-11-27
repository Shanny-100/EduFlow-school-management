<?php
require_once __DIR__ . '/../../backend/includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../../backend/config/config.php';
require_once __DIR__ . '/../../backend/includes/functions.php';

requireAuth();
requirePageAccess('students.php');

// The shared handler checks CSRF, validates fields, and persists create/edit/delete actions.
$formError = processPageCrud('students', 'students.php');
$message = $formError;
if ($formError === null) {
    $message = consumeFlashMessage();
}
$loadError = null;
$students = loadPageRecords('getStudents', $loadError);
$classesError = null;
$classes = loadPageRecords('getClasses', $classesError);
$message = $message !== '' ? $message : (string) $loadError;
$message = $message !== '' ? $message : (string) $classesError;
$messageType = $formError !== null || $loadError !== null || $classesError !== null ? 'error' : 'success';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlow | Students</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/crud.js" defer></script>
</head>
<body data-theme="light">
    <div class="page-shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">E</div>
                <span>EduFlow</span>
            </div>

            <?php renderUserSidebar('students.php'); ?>
        </aside>

        <main class="content" data-api-resource="students">
            <header class="topbar">
                <div>
                    <p class="eyebrow">Student records</p>
                    <h1>Students</h1>
                </div>
                <div class="header-actions">
                    <a class="btn btn-primary" href="#add-student">Add student</a>
                </div>
            </header>

            <?php if ($message !== ''): ?>
                <div class="alert <?= $messageType ?>"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <section class="card" id="add-student">
                <div class="panel-header"><h2>Add student</h2></div>
                <form method="post" action="students.php" class="record-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="crud_action" value="create">
                    <div class="form-grid">
                        <label class="form-row">Admission number (optional)<input name="admission_no" maxlength="20" placeholder="Generated automatically if blank"></label>
                        <label class="form-row">First name<input name="first_name" maxlength="50" required></label>
                        <label class="form-row">Last name<input name="last_name" maxlength="50" required></label>
                        <label class="form-row">Date of birth<input name="date_of_birth" type="date" required></label>
                        <label class="form-row">Gender<select name="gender" required><option value="" selected disabled>Choose gender</option><option>Male</option><option>Female</option></select></label>
                        <label class="form-row">Class<select name="class_id" required><option value="" selected disabled>Choose class</option><?php foreach ($classes as $class): ?><option value="<?= (int) $class['class_id'] ?>"><?= htmlspecialchars($class['class_name'] . ' (' . $class['school_level'] . ')', ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></label>
                        <label class="form-row">Status<select name="status" required><option>Active</option><option>Transferred</option><option>Graduated</option><option>Withdrawn</option></select></label>
                    </div>
                    <button class="btn btn-primary" type="submit">Save student</button>
                </form>
            </section>

            <section class="card">
                <div class="panel-header">
                    <h2>Student directory</h2>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Admission no.</th>
                                <th>Name</th>
                                <th>Class</th>
                                <th>Date of birth</th>
                                <th>Gender</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?= htmlspecialchars($student['admission_no'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($student['class'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($student['date_of_birth'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($student['gender'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="badge <?= strtolower(htmlspecialchars($student['status'], ENT_QUOTES, 'UTF-8')) ?>"><?= htmlspecialchars($student['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td class="record-actions">
                                        <a class="btn btn-light" href="edit-record.php?type=students&amp;id=<?= (int) $student['id'] ?>">Edit</a>
                                        <form method="post" action="students.php" onsubmit="return confirm('Delete this student? Students with invoices or payments cannot be deleted.');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="crud_action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">
                                            <button class="btn btn-danger" type="submit">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if ($students === []): ?>
                                <tr><td colspan="7" class="muted">No student records found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
