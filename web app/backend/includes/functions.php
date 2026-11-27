<?php
require_once __DIR__ . '/../config/database.php';

function getStudents(): array
{
    return Database::fetchAll(
        'SELECT s.student_id AS id,
                s.admission_no,
                s.first_name,
                s.last_name,
                CONCAT(s.first_name, " ", s.last_name) AS name,
                CONCAT(s.first_name, " ", s.last_name) AS student_name,
                s.date_of_birth,
                s.gender,
                s.school_level,
                s.class_id,
                c.class_name AS class_name,
                c.class_name AS class,
                s.status
         FROM students s
         LEFT JOIN classes c ON c.class_id = s.class_id
         ORDER BY s.first_name ASC, s.last_name ASC'
    );
}

function getClasses(): array
{
    return Database::fetchAll(
        'SELECT class_id, class_id AS id, class_name, stream, school_level, class_teacher, capacity
         FROM classes
         ORDER BY school_level, class_name'
    );
}

function getSponsors(): array
{
    return Database::fetchAll(
        'SELECT s.sponsor_id AS id, s.sponsor_name, s.contact_person, s.phone, s.email,
                s.agreement_details, s.created_at,
                (SELECT COUNT(*) FROM student_sponsorships ss WHERE ss.sponsor_id = s.sponsor_id) AS sponsored_students
         FROM sponsors s
         ORDER BY s.sponsor_name'
    );
}

function getFeeStructures(): array
{
    return Database::fetchAll(
        'SELECT fs.structure_id AS id, fs.class_id, c.class_name, c.stream,
                fs.term_id, t.academic_year, t.term_name, fs.item_id, fi.item_name,
                fs.amount, fs.boarding_status, fs.created_at
         FROM fee_structures fs
         INNER JOIN classes c ON c.class_id = fs.class_id
         INNER JOIN terms t ON t.term_id = fs.term_id
         INNER JOIN fee_items fi ON fi.item_id = fs.item_id
         ORDER BY t.academic_year DESC, t.term_id DESC, c.class_name, fi.item_name'
    );
}

function getDiscounts(): array
{
    return Database::fetchAll(
        'SELECT d.discount_id AS id, d.student_id,
                CONCAT(s.first_name, " ", s.last_name) AS student_name,
                d.term_id, t.academic_year, t.term_name, d.discount_type,
                d.amount, d.percentage, d.approved_by,
                u.full_name AS approved_by_name, d.created_at
         FROM discounts d
         INNER JOIN students s ON s.student_id = d.student_id
         INNER JOIN terms t ON t.term_id = d.term_id
         LEFT JOIN users u ON u.user_id = d.approved_by
         ORDER BY d.created_at DESC, d.discount_id DESC'
    );
}

function getBankAccounts(): array
{
    return Database::fetchAll(
        'SELECT account_id AS id, bank_name, account_name, account_number, purpose, current_balance, created_at
         FROM bank_accounts ORDER BY bank_name, account_name'
    );
}

function getExpenseCategories(): array
{
    return Database::fetchAll(
        'SELECT ec.category_id AS id, ec.category_name, ec.budget_amount,
                (SELECT COUNT(*) FROM expenses e WHERE e.category_id = ec.category_id) AS expense_count
         FROM expense_categories ec
         ORDER BY ec.category_name'
    );
}

function getFeeItems(): array
{
    return Database::fetchAll(
        'SELECT item_id AS id, item_name, item_type, is_recurring, description, created_at
         FROM fee_items ORDER BY item_name'
    );
}

function getInvoiceLines(): array
{
    return Database::fetchAll(
        'SELECT il.line_id AS id, il.invoice_id, i.invoice_no,
                il.item_id, fi.item_name, il.amount, il.remarks, il.created_at
         FROM invoice_lines il
         INNER JOIN invoices i ON i.invoice_id = il.invoice_id
         INNER JOIN fee_items fi ON fi.item_id = il.item_id
         ORDER BY il.created_at DESC, il.line_id DESC'
    );
}

function getStudentSponsorships(): array
{
    return Database::fetchAll(
        'SELECT ss.sponsorship_id AS id, ss.student_id,
                CONCAT(st.first_name, " ", st.last_name) AS student_name,
                ss.sponsor_id, sp.sponsor_name, ss.percentage_covered,
                ss.start_term_id, start_term.academic_year AS start_year,
                start_term.term_name AS start_term,
                ss.end_term_id, end_term.academic_year AS end_year,
                end_term.term_name AS end_term
         FROM student_sponsorships ss
         INNER JOIN students st ON st.student_id = ss.student_id
         INNER JOIN sponsors sp ON sp.sponsor_id = ss.sponsor_id
         LEFT JOIN terms start_term ON start_term.term_id = ss.start_term_id
         LEFT JOIN terms end_term ON end_term.term_id = ss.end_term_id
         ORDER BY sp.sponsor_name, st.first_name, st.last_name'
    );
}

function getTerms(): array
{
    return Database::fetchAll(
        'SELECT term_id AS id, academic_year, term_name, start_date, end_date, is_current
         FROM terms ORDER BY academic_year DESC, term_id DESC'
    );
}

function getManagedUsers(): array
{
    return Database::fetchAll(
        'SELECT user_id AS id, username, full_name, email, role, linked_id, is_active, last_login, created_at
         FROM users ORDER BY full_name'
    );
}

function getAuditLogs(): array
{
    return Database::fetchAll(
        'SELECT al.log_id AS id, al.user_id, u.full_name AS user_name,
                al.action, al.table_affected, al.record_id, al.details, al.action_time
         FROM audit_log al
         LEFT JOIN users u ON u.user_id = al.user_id
         ORDER BY al.action_time DESC, al.log_id DESC
         LIMIT 500'
    );
}

function getInvoices(): array
{
    return Database::fetchAll(
        'SELECT i.invoice_id AS id,
                i.invoice_no,
                CONCAT(s.first_name, " ", s.last_name) AS student_name,
                CONCAT(s.first_name, " ", s.last_name) AS student,
                t.term_name AS term_name,
                t.term_name AS term,
                i.total_amount AS amount,
                i.status,
                i.created_at
         FROM invoices i
         LEFT JOIN students s ON s.student_id = i.student_id
         LEFT JOIN terms t ON t.term_id = i.term_id
         ORDER BY i.created_at DESC'
    );
}

function getPayments(): array
{
    return Database::fetchAll(
        'SELECT p.payment_id AS id,
                CONCAT(s.first_name, " ", s.last_name) AS student_name,
                CONCAT(s.first_name, " ", s.last_name) AS student,
                p.method,
                p.amount,
                p.payment_date AS paid_at,
                p.payment_date AS date
         FROM payments p
         LEFT JOIN students s ON s.student_id = p.student_id
         ORDER BY p.payment_date DESC'
    );
}

function getExpenses(): array
{
    return Database::fetchAll(
        'SELECT e.expense_id AS id,
                ec.category_name AS category,
                COALESCE(ec.budget_amount, 0.00) AS budget,
                e.amount AS spent,
                COALESCE(ec.budget_amount, 0.00) - e.amount AS remaining,
                e.expense_date AS created_at
         FROM expenses e
         INNER JOIN expense_categories ec ON ec.category_id = e.category_id
         ORDER BY e.expense_date DESC'
    );
}

function getDashboardStats(): array
{
    $studentCount = (int) (Database::fetchOne('SELECT COUNT(*) AS total FROM students')['total'] ?? 0);
    $collections = (float) (Database::fetchOne('SELECT COALESCE(SUM(amount), 0) AS total FROM payments')['total'] ?? 0);
    $pendingInvoices = (int) (Database::fetchOne(
        "SELECT COUNT(*) AS total FROM invoices WHERE status IN ('Unpaid', 'Part Paid', 'Cancelled')"
    )['total'] ?? 0);
    $expenses = (float) (Database::fetchOne('SELECT COALESCE(SUM(amount), 0) AS total FROM expenses')['total'] ?? 0);

    return [
        ['label' => 'Total students', 'value' => number_format($studentCount), 'delta' => 'Current enrollment', 'kind' => 'positive', 'icon' => 'icon-blue', 'emoji' => '👥'],
        ['label' => 'Fee collection', 'value' => '$' . number_format($collections, 2), 'delta' => 'Recorded payments', 'kind' => 'positive', 'icon' => 'icon-green', 'emoji' => '💰'],
        ['label' => 'Pending invoices', 'value' => number_format($pendingInvoices), 'delta' => 'Unpaid or partially paid', 'kind' => 'negative', 'icon' => 'icon-orange', 'emoji' => '🧾'],
        ['label' => 'Operating cost', 'value' => '$' . number_format($expenses, 2), 'delta' => 'Recorded expenses', 'kind' => 'negative', 'icon' => 'icon-red', 'emoji' => '📉'],
    ];
}

function getDashboardTransactions(): array
{
    return Database::fetchAll(
        'SELECT CONCAT(s.first_name, " ", s.last_name) AS student,
                "Invoice" AS type,
                i.total_amount AS amount,
                i.status,
                LOWER(i.status) AS status_class
         FROM invoices i
         LEFT JOIN students s ON s.student_id = i.student_id
         ORDER BY i.created_at DESC LIMIT 5'
    );
}

function getRecentActivities(): array
{
    $invoices = Database::fetchAll(
        'SELECT CONCAT("Invoice ", i.invoice_no) AS title,
                CONCAT(s.first_name, " ", s.last_name, " - ", i.status) AS detail
         FROM invoices i
         LEFT JOIN students s ON s.student_id = i.student_id
         WHERE i.status IN ("Unpaid", "Part Paid")
         ORDER BY i.created_at DESC LIMIT 5'
    );

    return $invoices;
}

function getRecord(string $resource, int $id): ?array
{
    $tables = [
        'students' => ['students', 'student_id'],
        'classes' => ['classes', 'class_id'],
        'sponsors' => ['sponsors', 'sponsor_id'],
        'fee_structures' => ['fee_structures', 'structure_id'],
        'discounts' => ['discounts', 'discount_id'],
        'bank_accounts' => ['bank_accounts', 'account_id'],
        'expense_categories' => ['expense_categories', 'category_id'],
        'fee_items' => ['fee_items', 'item_id'],
        'invoice_lines' => ['invoice_lines', 'line_id'],
        'student_sponsorships' => ['student_sponsorships', 'sponsorship_id'],
        'terms' => ['terms', 'term_id'],
        'users' => ['users', 'user_id'],
        'audit_log' => ['audit_log', 'log_id'],
        'invoices' => ['invoices', 'invoice_id'],
        'payments' => ['payments', 'payment_id'],
        'expenses' => ['expenses', 'expense_id'],
    ];

    if (!isset($tables[$resource]) || $id < 1) {
        throw new InvalidArgumentException('Invalid record requested.');
    }

    [$table, $keyField] = $tables[$resource];
    if ($resource === 'users') {
        return Database::fetchOne(
            'SELECT user_id AS id, user_id, username, full_name, email, role, linked_id,
                    is_active, last_login, created_at, updated_at
             FROM users WHERE user_id = :id',
            [':id' => $id]
        );
    }

    return Database::fetchOne("SELECT * FROM {$table} WHERE {$keyField} = :id", [':id' => $id]);
}

function saveClass(array $input, ?int $id = null): void
{
    $className = requiredText($input, 'class_name', 30);
    $stream = optionalText($input, 'stream', 20);
    $schoolLevel = validChoice($input, 'school_level', ['Nursery', 'Primary', 'Secondary']);
    $classTeacher = optionalText($input, 'class_teacher', 100);
    $capacityValue = $input['capacity'] ?? '';
    $capacity = null;
    if ($capacityValue !== '' && $capacityValue !== null) {
        $capacity = filter_var($capacityValue, FILTER_VALIDATE_INT);
        if (!is_int($capacity) || $capacity < 1 || $capacity > 100000) {
            throw new InvalidArgumentException('Enter a valid class capacity.');
        }
    }

    $duplicate = Database::fetchOne(
        'SELECT class_id FROM classes
         WHERE class_name = :class_name AND stream <=> :stream AND school_level = :school_level
           AND class_id != :id LIMIT 1',
        [
            ':class_name' => $className,
            ':stream' => $stream,
            ':school_level' => $schoolLevel,
            ':id' => $id ?? 0,
        ]
    );
    if ($duplicate !== null) {
        throw new InvalidArgumentException('That class and stream already exist for this school level.');
    }

    $params = [
        ':class_name' => $className,
        ':stream' => $stream,
        ':school_level' => $schoolLevel,
        ':class_teacher' => $classTeacher,
        ':capacity' => $capacity,
    ];

    if ($id === null) {
        Database::execute(
            'INSERT INTO classes (class_name, stream, school_level, class_teacher, capacity)
             VALUES (:class_name, :stream, :school_level, :class_teacher, :capacity)',
            $params
        );
        return;
    }

    requireRecord('classes', $id);
    Database::execute(
        'UPDATE classes SET class_name = :class_name, stream = :stream, school_level = :school_level,
         class_teacher = :class_teacher, capacity = :capacity, updated_at = NOW()
         WHERE class_id = :id',
        $params + [':id' => $id]
    );
}

function saveSponsor(array $input, ?int $id = null): void
{
    $sponsorName = requiredText($input, 'sponsor_name', 100);
    $contactPerson = optionalText($input, 'contact_person', 100);
    $phone = optionalText($input, 'phone', 20);
    $email = optionalText($input, 'email', 100);
    $agreementDetails = optionalText($input, 'agreement_details', 255);
    if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Enter a valid sponsor email address.');
    }

    $duplicate = Database::fetchOne(
        'SELECT sponsor_id FROM sponsors WHERE sponsor_name = :sponsor_name AND sponsor_id != :id LIMIT 1',
        [':sponsor_name' => $sponsorName, ':id' => $id ?? 0]
    );
    if ($duplicate !== null) {
        throw new InvalidArgumentException('A sponsor with that name already exists.');
    }

    $params = [
        ':sponsor_name' => $sponsorName,
        ':contact_person' => $contactPerson,
        ':phone' => $phone,
        ':email' => $email,
        ':agreement_details' => $agreementDetails,
    ];
    if ($id === null) {
        Database::execute(
            'INSERT INTO sponsors (sponsor_name, contact_person, phone, email, agreement_details)
             VALUES (:sponsor_name, :contact_person, :phone, :email, :agreement_details)',
            $params
        );
        return;
    }

    requireRecord('sponsors', $id);
    Database::execute(
        'UPDATE sponsors SET sponsor_name = :sponsor_name, contact_person = :contact_person,
         phone = :phone, email = :email, agreement_details = :agreement_details, updated_at = NOW()
         WHERE sponsor_id = :id',
        $params + [':id' => $id]
    );
}

function saveFeeStructure(array $input, ?int $id = null): void
{
    $classId = filter_var($input['class_id'] ?? null, FILTER_VALIDATE_INT);
    $termId = filter_var($input['term_id'] ?? null, FILTER_VALIDATE_INT);
    $itemId = filter_var($input['item_id'] ?? null, FILTER_VALIDATE_INT);
    if (!is_int($classId) || $classId < 1 || !is_int($termId) || $termId < 1
        || !is_int($itemId) || $itemId < 1) {
        throw new InvalidArgumentException('Choose a valid class, term, and fee item.');
    }
    if (Database::fetchOne('SELECT class_id FROM classes WHERE class_id = :id', [':id' => $classId]) === null
        || Database::fetchOne('SELECT term_id FROM terms WHERE term_id = :id', [':id' => $termId]) === null
        || Database::fetchOne('SELECT item_id FROM fee_items WHERE item_id = :id', [':id' => $itemId]) === null) {
        throw new InvalidArgumentException('Choose existing class, term, and fee item records.');
    }

    $amount = validAmount($input, 'amount');
    $boardingStatus = validChoice($input, 'boarding_status', ['Day', 'Boarding', 'All']);
    $duplicate = Database::fetchOne(
        'SELECT structure_id FROM fee_structures
         WHERE class_id = :class_id AND term_id = :term_id AND item_id = :item_id
           AND boarding_status = :boarding_status AND structure_id != :id LIMIT 1',
        [
            ':class_id' => $classId,
            ':term_id' => $termId,
            ':item_id' => $itemId,
            ':boarding_status' => $boardingStatus,
            ':id' => $id ?? 0,
        ]
    );
    if ($duplicate !== null) {
        throw new InvalidArgumentException('A fee structure already exists for that class, term, item, and boarding status.');
    }

    $params = [
        ':class_id' => $classId,
        ':term_id' => $termId,
        ':item_id' => $itemId,
        ':amount' => $amount,
        ':boarding_status' => $boardingStatus,
    ];
    if ($id === null) {
        Database::execute(
            'INSERT INTO fee_structures (class_id, term_id, item_id, amount, boarding_status)
             VALUES (:class_id, :term_id, :item_id, :amount, :boarding_status)',
            $params
        );
        return;
    }

    requireRecord('fee_structures', $id);
    Database::execute(
        'UPDATE fee_structures SET class_id = :class_id, term_id = :term_id, item_id = :item_id,
         amount = :amount, boarding_status = :boarding_status, updated_at = NOW()
         WHERE structure_id = :id',
        $params + [':id' => $id]
    );
}

function saveDiscount(array $input, ?int $id = null): void
{
    $studentId = filter_var($input['student_id'] ?? null, FILTER_VALIDATE_INT);
    $termId = filter_var($input['term_id'] ?? null, FILTER_VALIDATE_INT);
    if (!is_int($studentId) || $studentId < 1 || !is_int($termId) || $termId < 1
        || Database::fetchOne('SELECT student_id FROM students WHERE student_id = :id', [':id' => $studentId]) === null
        || Database::fetchOne('SELECT term_id FROM terms WHERE term_id = :id', [':id' => $termId]) === null) {
        throw new InvalidArgumentException('Choose an existing student and term.');
    }
    $discountType = validChoice($input, 'discount_type', ['Sibling', 'Staff Child', 'Bursary', 'Scholarship', 'Management']);
    $amountInput = $input['amount'] ?? '';
    $percentageInput = $input['percentage'] ?? '';
    $amount = null;
    $percentage = null;
    if ($amountInput !== '' && $amountInput !== null) {
        $amount = validAmount(['amount' => $amountInput], 'amount');
    }
    if ($percentageInput !== '' && $percentageInput !== null) {
        if (!is_numeric($percentageInput) || !is_finite((float) $percentageInput)
            || (float) $percentageInput <= 0 || (float) $percentageInput > 100) {
            throw new InvalidArgumentException('Enter a discount percentage greater than 0 and no more than 100.');
        }
        $percentage = round((float) $percentageInput, 2);
    }
    if (($amount === null) === ($percentage === null)) {
        throw new InvalidArgumentException('Provide either a discount amount or a percentage, but not both.');
    }

    $user = currentUser();
    $params = [
        ':student_id' => $studentId,
        ':term_id' => $termId,
        ':discount_type' => $discountType,
        ':amount' => $amount,
        ':percentage' => $percentage,
        ':approved_by' => $user['id'] ?? null,
    ];
    if ($id === null) {
        Database::execute(
            'INSERT INTO discounts (student_id, term_id, discount_type, amount, percentage, approved_by)
             VALUES (:student_id, :term_id, :discount_type, :amount, :percentage, :approved_by)',
            $params
        );
        return;
    }

    requireRecord('discounts', $id);
    Database::execute(
        'UPDATE discounts SET student_id = :student_id, term_id = :term_id, discount_type = :discount_type,
         amount = :amount, percentage = :percentage, approved_by = :approved_by, updated_at = NOW()
         WHERE discount_id = :id',
        $params + [':id' => $id]
    );
}

function saveBankAccount(array $input, ?int $id = null): void
{
    $params = [
        ':bank_name' => requiredText($input, 'bank_name', 80),
        ':account_name' => requiredText($input, 'account_name', 100),
        ':account_number' => requiredText($input, 'account_number', 40),
        ':purpose' => optionalText($input, 'purpose', 80),
        ':current_balance' => validAmount($input, 'current_balance', true),
    ];
    if ($id === null) {
        Database::execute(
            'INSERT INTO bank_accounts (bank_name, account_name, account_number, purpose, current_balance)
             VALUES (:bank_name, :account_name, :account_number, :purpose, :current_balance)',
            $params
        );
        return;
    }
    requireRecord('bank_accounts', $id);
    Database::execute(
        'UPDATE bank_accounts SET bank_name = :bank_name, account_name = :account_name,
         account_number = :account_number, purpose = :purpose, current_balance = :current_balance,
         updated_at = NOW() WHERE account_id = :id',
        $params + [':id' => $id]
    );
}

function saveExpenseCategory(array $input, ?int $id = null): void
{
    $name = requiredText($input, 'category_name', 60);
    $budgetInput = $input['budget_amount'] ?? '';
    $budget = $budgetInput === '' || $budgetInput === null
        ? null
        : validAmount(['budget_amount' => $budgetInput], 'budget_amount', true);
    $duplicate = Database::fetchOne(
        'SELECT category_id FROM expense_categories
         WHERE category_name = :name AND category_id != :id LIMIT 1',
        [':name' => $name, ':id' => $id ?? 0]
    );
    if ($duplicate !== null) {
        throw new InvalidArgumentException('An expense category with that name already exists.');
    }
    $params = [':category_name' => $name, ':budget_amount' => $budget];
    if ($id === null) {
        Database::execute(
            'INSERT INTO expense_categories (category_name, budget_amount) VALUES (:category_name, :budget_amount)',
            $params
        );
        return;
    }
    requireRecord('expense_categories', $id);
    Database::execute(
        'UPDATE expense_categories SET category_name = :category_name, budget_amount = :budget_amount,
         updated_at = NOW() WHERE category_id = :id',
        $params + [':id' => $id]
    );
}

function saveFeeItem(array $input, ?int $id = null): void
{
    $name = requiredText($input, 'item_name', 60);
    $type = validChoice($input, 'item_type', ['Mandatory', 'Optional']);
    $recurring = filter_var($input['is_recurring'] ?? null, FILTER_VALIDATE_INT);
    if (!in_array($recurring, [0, 1], true)) {
        throw new InvalidArgumentException('Choose whether the fee item recurs.');
    }
    $description = optionalText($input, 'description', 200);
    $duplicate = Database::fetchOne(
        'SELECT item_id FROM fee_items WHERE item_name = :name AND item_id != :id LIMIT 1',
        [':name' => $name, ':id' => $id ?? 0]
    );
    if ($duplicate !== null) {
        throw new InvalidArgumentException('A fee item with that name already exists.');
    }
    $params = [':item_name' => $name, ':item_type' => $type, ':is_recurring' => $recurring, ':description' => $description];
    if ($id === null) {
        Database::execute(
            'INSERT INTO fee_items (item_name, item_type, is_recurring, description)
             VALUES (:item_name, :item_type, :is_recurring, :description)',
            $params
        );
        return;
    }
    requireRecord('fee_items', $id);
    Database::execute(
        'UPDATE fee_items SET item_name = :item_name, item_type = :item_type,
         is_recurring = :is_recurring, description = :description, updated_at = NOW()
         WHERE item_id = :id',
        $params + [':id' => $id]
    );
}

function saveInvoiceLine(array $input, ?int $id = null): void
{
    $invoiceId = filter_var($input['invoice_id'] ?? null, FILTER_VALIDATE_INT);
    $itemId = filter_var($input['item_id'] ?? null, FILTER_VALIDATE_INT);
    if (!is_int($invoiceId) || $invoiceId < 1 || !is_int($itemId) || $itemId < 1
        || Database::fetchOne('SELECT invoice_id FROM invoices WHERE invoice_id = :id', [':id' => $invoiceId]) === null
        || Database::fetchOne('SELECT item_id FROM fee_items WHERE item_id = :id', [':id' => $itemId]) === null) {
        throw new InvalidArgumentException('Choose an existing invoice and fee item.');
    }
    $params = [
        ':invoice_id' => $invoiceId,
        ':item_id' => $itemId,
        ':amount' => validAmount($input, 'amount'),
        ':remarks' => optionalText($input, 'remarks', 150),
    ];
    if ($id === null) {
        Database::execute(
            'INSERT INTO invoice_lines (invoice_id, item_id, amount, remarks)
             VALUES (:invoice_id, :item_id, :amount, :remarks)',
            $params
        );
        return;
    }
    requireRecord('invoice_lines', $id);
    Database::execute(
        'UPDATE invoice_lines SET invoice_id = :invoice_id, item_id = :item_id, amount = :amount,
         remarks = :remarks, updated_at = NOW() WHERE line_id = :id',
        $params + [':id' => $id]
    );
}

function saveStudentSponsorship(array $input, ?int $id = null): void
{
    $studentId = filter_var($input['student_id'] ?? null, FILTER_VALIDATE_INT);
    $sponsorId = filter_var($input['sponsor_id'] ?? null, FILTER_VALIDATE_INT);
    if (!is_int($studentId) || $studentId < 1 || !is_int($sponsorId) || $sponsorId < 1
        || Database::fetchOne('SELECT student_id FROM students WHERE student_id = :id', [':id' => $studentId]) === null
        || Database::fetchOne('SELECT sponsor_id FROM sponsors WHERE sponsor_id = :id', [':id' => $sponsorId]) === null) {
        throw new InvalidArgumentException('Choose an existing student and sponsor.');
    }
    $percentage = $input['percentage_covered'] ?? null;
    if (!is_numeric($percentage) || !is_finite((float) $percentage)
        || (float) $percentage <= 0 || (float) $percentage > 100) {
        throw new InvalidArgumentException('Enter a coverage percentage greater than 0 and no more than 100.');
    }
    $parseTerm = static function (mixed $value): ?int {
        if ($value === '' || $value === null) {
            return null;
        }
        $termId = filter_var($value, FILTER_VALIDATE_INT);
        if (!is_int($termId) || $termId < 1
            || Database::fetchOne('SELECT term_id FROM terms WHERE term_id = :id', [':id' => $termId]) === null) {
            throw new InvalidArgumentException('Choose existing sponsorship terms.');
        }
        return $termId;
    };
    $startTerm = $parseTerm($input['start_term_id'] ?? null);
    $endTerm = $parseTerm($input['end_term_id'] ?? null);
    if ($startTerm !== null && $endTerm !== null && $endTerm < $startTerm) {
        throw new InvalidArgumentException('The end term cannot be earlier than the start term.');
    }
    $params = [
        ':student_id' => $studentId,
        ':sponsor_id' => $sponsorId,
        ':percentage_covered' => round((float) $percentage, 2),
        ':start_term_id' => $startTerm,
        ':end_term_id' => $endTerm,
    ];
    if ($id === null) {
        Database::execute(
            'INSERT INTO student_sponsorships (student_id, sponsor_id, percentage_covered, start_term_id, end_term_id)
             VALUES (:student_id, :sponsor_id, :percentage_covered, :start_term_id, :end_term_id)',
            $params
        );
        return;
    }
    requireRecord('student_sponsorships', $id);
    Database::execute(
        'UPDATE student_sponsorships SET student_id = :student_id, sponsor_id = :sponsor_id,
         percentage_covered = :percentage_covered, start_term_id = :start_term_id,
         end_term_id = :end_term_id, updated_at = NOW() WHERE sponsorship_id = :id',
        $params + [':id' => $id]
    );
}

function saveTerm(array $input, ?int $id = null): void
{
    $academicYear = requiredText($input, 'academic_year', 9);
    if (!preg_match('/^\d{4}-\d{4}$/', $academicYear)) {
        throw new InvalidArgumentException('Enter the academic year in YYYY-YYYY format.');
    }
    $termName = validChoice($input, 'term_name', ['Term 1', 'Term 2', 'Term 3']);
    $startDate = requiredText($input, 'start_date', 10);
    $endDate = requiredText($input, 'end_date', 10);
    foreach ([$startDate, $endDate] as $dateValue) {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dateValue);
        if ($date === false || $date->format('Y-m-d') !== $dateValue) {
            throw new InvalidArgumentException('Enter valid term start and end dates.');
        }
    }
    if ($endDate < $startDate) {
        throw new InvalidArgumentException('The term end date cannot be before its start date.');
    }
    $current = filter_var($input['is_current'] ?? 0, FILTER_VALIDATE_INT);
    if (!in_array($current, [0, 1], true)) {
        throw new InvalidArgumentException('Choose a valid current term setting.');
    }
    $duplicate = Database::fetchOne(
        'SELECT term_id FROM terms WHERE academic_year = :year AND term_name = :name AND term_id != :id LIMIT 1',
        [':year' => $academicYear, ':name' => $termName, ':id' => $id ?? 0]
    );
    if ($duplicate !== null) {
        throw new InvalidArgumentException('That term already exists for the selected academic year.');
    }
    $params = [
        ':academic_year' => $academicYear, ':term_name' => $termName,
        ':start_date' => $startDate, ':end_date' => $endDate, ':is_current' => $current,
    ];
    $connection = Database::getInstance()->getConnection();
    $connection->begin_transaction();
    try {
        if ($current === 1) {
            Database::execute('UPDATE terms SET is_current = 0');
        }
        if ($id === null) {
            Database::execute(
                'INSERT INTO terms (academic_year, term_name, start_date, end_date, is_current)
                 VALUES (:academic_year, :term_name, :start_date, :end_date, :is_current)',
                $params
            );
        } else {
            requireRecord('terms', $id);
            Database::execute(
                'UPDATE terms SET academic_year = :academic_year, term_name = :term_name,
                 start_date = :start_date, end_date = :end_date, is_current = :is_current,
                 updated_at = NOW() WHERE term_id = :id',
                $params + [':id' => $id]
            );
        }
        $connection->commit();
    } catch (Throwable $e) {
        $connection->rollback();
        throw $e;
    }
}

function saveManagedUser(array $input, ?int $id = null): void
{
    $username = requiredText($input, 'username', 50);
    $fullName = requiredText($input, 'full_name', 100);
    $email = strtolower(requiredText($input, 'email', 256));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Enter a valid user email address.');
    }
    $role = validChoice($input, 'role', availableUserRoles());
    $active = filter_var($input['is_active'] ?? null, FILTER_VALIDATE_INT);
    if (!in_array($active, [0, 1], true)) {
        throw new InvalidArgumentException('Choose whether this account is active.');
    }
    $currentUser = currentUser();
    if ($id !== null && (int) ($currentUser['id'] ?? 0) === $id && $active !== 1) {
        throw new InvalidArgumentException('You cannot deactivate your own account.');
    }
    $linkedValue = $input['linked_id'] ?? '';
    $linkedId = $linkedValue === '' || $linkedValue === null ? null : filter_var($linkedValue, FILTER_VALIDATE_INT);
    if ($linkedValue !== '' && $linkedValue !== null && (!is_int($linkedId) || $linkedId < 1)) {
        throw new InvalidArgumentException('Enter a valid linked record ID.');
    }
    $duplicate = Database::fetchOne(
        'SELECT user_id FROM users WHERE (username = :username OR email = :email) AND user_id != :id LIMIT 1',
        [':username' => $username, ':email' => $email, ':id' => $id ?? 0]
    );
    if ($duplicate !== null) {
        throw new InvalidArgumentException('That username or email address is already in use.');
    }
    $password = $input['password'] ?? '';
    if (!is_string($password) || ($id === null && strlen($password) < 8)
        || ($password !== '' && strlen($password) < 8)) {
        throw new InvalidArgumentException('Enter a password of at least 8 characters.');
    }
    $params = [
        ':username' => $username, ':full_name' => $fullName, ':email' => $email,
        ':role' => $role, ':is_active' => $active, ':linked_id' => $linkedId,
    ];
    if ($id === null) {
        Database::execute(
            'INSERT INTO users (username, password_hash, full_name, email, role, linked_id, is_active)
             VALUES (:username, :password_hash, :full_name, :email, :role, :linked_id, :is_active)',
            $params + [':password_hash' => password_hash($password, PASSWORD_DEFAULT)]
        );
        return;
    }
    requireRecord('users', $id);
    $sql = 'UPDATE users SET username = :username, full_name = :full_name, email = :email,
            role = :role, linked_id = :linked_id, is_active = :is_active, updated_at = NOW()';
    if ($password !== '') {
        $sql .= ', password_hash = :password_hash';
        $params[':password_hash'] = password_hash($password, PASSWORD_DEFAULT);
    }
    Database::execute($sql . ' WHERE user_id = :id', $params + [':id' => $id]);
}

function saveStudent(array $input, ?int $id = null): void
{
    $admissionNo = optionalText($input, 'admission_no', 20);
    $firstName = requiredText($input, 'first_name', 50);
    $lastName = requiredText($input, 'last_name', 50);
    $dateOfBirth = requiredText($input, 'date_of_birth', 10);
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dateOfBirth);
    if ($date === false || $date->format('Y-m-d') !== $dateOfBirth || $date > new DateTimeImmutable('today')) {
        throw new InvalidArgumentException('Enter a valid date of birth that is not in the future.');
    }

    $gender = validChoice($input, 'gender', ['Male', 'Female']);
    $classId = filter_var($input['class_id'] ?? null, FILTER_VALIDATE_INT);
    if (!is_int($classId) || $classId < 1) {
        throw new InvalidArgumentException('Choose a valid class.');
    }
    $class = Database::fetchOne(
        'SELECT school_level FROM classes WHERE class_id = :id',
        [':id' => $classId]
    );
    if ($class === null) {
        throw new InvalidArgumentException('Choose an existing class.');
    }
    $status = validChoice($input, 'status', ['Active', 'Transferred', 'Graduated', 'Withdrawn']);

    if ($admissionNo === null) {
        do {
            $admissionNo = 'ADM-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $duplicate = Database::fetchOne(
                'SELECT student_id FROM students WHERE admission_no = :admission_no LIMIT 1',
                [':admission_no' => $admissionNo]
            );
        } while ($duplicate !== null);
    } else {
        $duplicate = Database::fetchOne(
            'SELECT student_id FROM students WHERE admission_no = :admission_no AND student_id != :id LIMIT 1',
            [':admission_no' => $admissionNo, ':id' => $id ?? 0]
        );
        if ($duplicate !== null) {
            throw new InvalidArgumentException('That admission number is already in use.');
        }
    }

    $params = [
        ':admission_no' => $admissionNo,
        ':first_name' => $firstName,
        ':last_name' => $lastName,
        ':date_of_birth' => $dateOfBirth,
        ':gender' => $gender,
        ':school_level' => $class['school_level'],
        ':class_id' => $classId,
        ':status' => $status,
    ];

    if ($id === null) {
        Database::execute(
            'INSERT INTO students (admission_no, first_name, last_name, date_of_birth, gender, school_level, class_id, status)
             VALUES (:admission_no, :first_name, :last_name, :date_of_birth, :gender, :school_level, :class_id, :status)',
            $params
        );
        return;
    }

    requireRecord('students', $id);
    $params[':id'] = $id;
    Database::execute(
        'UPDATE students SET admission_no = :admission_no, first_name = :first_name, last_name = :last_name,
         date_of_birth = :date_of_birth, gender = :gender, school_level = :school_level,
         class_id = :class_id, status = :status, updated_at = NOW()
         WHERE student_id = :id',
        $params
    );
}

function deleteStudent(int $id): void
{
    requireRecord('students', $id);
    $dependents = Database::fetchOne(
        'SELECT
            (SELECT COUNT(*) FROM invoices WHERE student_id = :invoice_student) +
            (SELECT COUNT(*) FROM payments WHERE student_id = :payment_student) +
            (SELECT COUNT(*) FROM discounts WHERE student_id = :discount_student) +
            (SELECT COUNT(*) FROM student_sponsorships WHERE student_id = :sponsorship_student) AS total',
        [
            ':invoice_student' => $id,
            ':payment_student' => $id,
            ':discount_student' => $id,
            ':sponsorship_student' => $id,
        ]
    );

    if ((int) ($dependents['total'] ?? 0) > 0) {
        throw new InvalidArgumentException('This student has linked invoices, payments, discounts, or sponsorships and cannot be deleted.');
    }

    Database::execute('DELETE FROM students WHERE student_id = :id', [':id' => $id]);
}

function saveInvoice(array $input, ?int $id = null): void
{
    $invoiceNo = requiredText($input, 'invoice_no', 25);
    $studentId = filter_var($input['student_id'] ?? null, FILTER_VALIDATE_INT);
    $termId = filter_var($input['term_id'] ?? null, FILTER_VALIDATE_INT);
    if (!is_int($studentId) || !is_int($termId) || $studentId < 1 || $termId < 1) {
        throw new InvalidArgumentException('Choose a valid student and term.');
    }
    if (Database::fetchOne('SELECT student_id FROM students WHERE student_id = :id', [':id' => $studentId]) === null
        || Database::fetchOne('SELECT term_id FROM terms WHERE term_id = :id', [':id' => $termId]) === null) {
        throw new InvalidArgumentException('Choose an existing student and term.');
    }
    $invoiceDate = requiredText($input, 'invoice_date', 10);
    $dueDate = requiredText($input, 'due_date', 10);
    foreach ([$invoiceDate, $dueDate] as $dateValue) {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dateValue);
        if ($date === false || $date->format('Y-m-d') !== $dateValue) {
            throw new InvalidArgumentException('Enter valid invoice and due dates.');
        }
    }
    if ($dueDate < $invoiceDate) {
        throw new InvalidArgumentException('The due date cannot be before the invoice date.');
    }
    $broughtForward = validAmount($input, 'brought_forward', true);
    $totalAmount = validAmount($input, 'total_amount');
    $status = validChoice($input, 'status', ['Unpaid', 'Part Paid', 'Paid', 'Cancelled']);
    $params = [
        ':invoice_no' => $invoiceNo,
        ':student_id' => $studentId,
        ':term_id' => $termId,
        ':invoice_date' => $invoiceDate,
        ':due_date' => $dueDate,
        ':brought_forward' => $broughtForward,
        ':total_amount' => $totalAmount,
        ':status' => $status,
    ];

    if ($id === null) {
        Database::execute(
            'INSERT INTO invoices (invoice_no, student_id, term_id, invoice_date, due_date, brought_forward, total_amount, status)
             VALUES (:invoice_no, :student_id, :term_id, :invoice_date, :due_date, :brought_forward, :total_amount, :status)',
            $params
        );
        return;
    }

    requireRecord('invoices', $id);
    $params[':id'] = $id;
    Database::execute(
        'UPDATE invoices SET invoice_no = :invoice_no, student_id = :student_id, term_id = :term_id,
         invoice_date = :invoice_date, due_date = :due_date, brought_forward = :brought_forward,
         total_amount = :total_amount, status = :status, updated_at = NOW()
         WHERE invoice_id = :id',
        $params
    );
}

function savePayment(array $input, ?int $id = null): void
{
    $studentId = filter_var($input['student_id'] ?? null, FILTER_VALIDATE_INT);
    if (!is_int($studentId) || $studentId < 1
        || Database::fetchOne('SELECT student_id FROM students WHERE student_id = :id', [':id' => $studentId]) === null) {
        throw new InvalidArgumentException('Choose an existing student.');
    }
    $method = validChoice($input, 'method', ['Cash', 'Bank Deposit', 'Cheque', 'Mobile Money', 'Bursary']);
    $amount = validAmount($input, 'amount');
    $paymentDate = requiredText($input, 'payment_date', 10);
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $paymentDate);
    if ($date === false || $date->format('Y-m-d') !== $paymentDate) {
        throw new InvalidArgumentException('Enter a valid payment date.');
    }
    $invoiceValue = $input['invoice_id'] ?? '';
    $invoiceId = $invoiceValue === '' ? null : filter_var($invoiceValue, FILTER_VALIDATE_INT);
    if ($invoiceValue !== '' && (!is_int($invoiceId) || $invoiceId < 1)) {
        throw new InvalidArgumentException('Choose a valid invoice.');
    }
    if ($invoiceId !== null) {
        $invoice = Database::fetchOne(
            'SELECT invoice_id FROM invoices WHERE invoice_id = :invoice_id AND student_id = :student_id',
            [':invoice_id' => $invoiceId, ':student_id' => $studentId]
        );
        if ($invoice === null) {
            throw new InvalidArgumentException('Choose an invoice belonging to the selected student.');
        }
    }
    $referenceNo = optionalText($input, 'reference_no', 50);
    $payerName = optionalText($input, 'payer_name', 100);
    $params = [
        ':student_id' => $studentId,
        ':invoice_id' => $invoiceId,
        ':method' => $method,
        ':amount' => $amount,
        ':payment_date' => $paymentDate,
        ':reference_no' => $referenceNo,
        ':payer_name' => $payerName,
    ];

    if ($id === null) {
        $receiptNo = 'RCPT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
        $user = currentUser();
        Database::execute(
            'INSERT INTO payments (receipt_no, student_id, invoice_id, amount, payment_date, method, reference_no, payer_name, received_by)
             VALUES (:receipt_no, :student_id, :invoice_id, :amount, :payment_date, :method, :reference_no, :payer_name, :received_by)',
            $params + [':receipt_no' => $receiptNo, ':received_by' => $user['id'] ?? null]
        );
        return;
    }

    requireRecord('payments', $id);
    $params[':id'] = $id;
    Database::execute(
        'UPDATE payments SET student_id = :student_id, invoice_id = :invoice_id, method = :method,
         amount = :amount, payment_date = :payment_date, reference_no = :reference_no,
         payer_name = :payer_name, updated_at = NOW()
         WHERE payment_id = :id',
        $params
    );
}

function saveExpense(array $input, ?int $id = null): void
{
    $category = requiredText($input, 'category', 60);
    $budget = validAmount($input, 'budget', true);
    $spent = validAmount($input, 'spent', true);
    $connection = Database::getInstance()->getConnection();
    $connection->begin_transaction();

    try {
        $categoryRecord = Database::fetchOne(
            'SELECT category_id FROM expense_categories WHERE category_name = :category LIMIT 1',
            [':category' => $category]
        );

        if ($categoryRecord === null) {
            Database::execute(
                'INSERT INTO expense_categories (category_name, budget_amount)
                 VALUES (:category, :budget)',
                [':category' => $category, ':budget' => $budget]
            );
            $categoryId = Database::lastInsertId();
        } else {
            $categoryId = (int) $categoryRecord['category_id'];
            Database::execute(
                'UPDATE expense_categories SET budget_amount = :budget WHERE category_id = :id',
                [':budget' => $budget, ':id' => $categoryId]
            );
        }

        if ($id === null) {
            $term = Database::fetchOne('SELECT term_id FROM terms WHERE is_current = 1 ORDER BY term_id DESC LIMIT 1');
            $termId = $term === null ? null : (int) $term['term_id'];
            $voucherNo = 'EXP-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(5)));
            $user = currentUser();

            Database::execute(
                'INSERT INTO expenses (voucher_no, category_id, term_id, payee, description, amount, expense_date, approved_by)
                 VALUES (:voucher_no, :category_id, :term_id, :payee, :description, :amount, CURRENT_DATE(), :approved_by)',
                [
                    ':voucher_no' => $voucherNo,
                    ':category_id' => $categoryId,
                    ':term_id' => $termId,
                    ':payee' => $user['name'] ?? 'School',
                    ':description' => $category,
                    ':amount' => $spent,
                    ':approved_by' => $user['id'] ?? null,
                ]
            );
        } else {
            requireRecord('expenses', $id);
            Database::execute(
                'UPDATE expenses SET category_id = :category_id, amount = :amount, updated_at = NOW()
                 WHERE expense_id = :id',
                [':category_id' => $categoryId, ':amount' => $spent, ':id' => $id]
            );
        }

        $connection->commit();
    } catch (Throwable $e) {
        $connection->rollback();
        throw $e;
    }
}

function deleteRecord(string $resource, int $id): void
{
    if ($resource === 'students') {
        deleteStudent($id);
        return;
    }

    if ($resource === 'classes') {
        requireRecord('classes', $id);
        $dependents = Database::fetchOne(
            'SELECT
                (SELECT COUNT(*) FROM students WHERE class_id = :student_class) +
                (SELECT COUNT(*) FROM fee_structures WHERE class_id = :fee_class) AS total',
            [':student_class' => $id, ':fee_class' => $id]
        );
        if ((int) ($dependents['total'] ?? 0) > 0) {
            throw new InvalidArgumentException('This class is linked to students or fee structures and cannot be deleted.');
        }
        Database::execute('DELETE FROM classes WHERE class_id = :id', [':id' => $id]);
        return;
    }

    if ($resource === 'sponsors') {
        requireRecord('sponsors', $id);
        $sponsorship = Database::fetchOne(
            'SELECT sponsorship_id FROM student_sponsorships WHERE sponsor_id = :id LIMIT 1',
            [':id' => $id]
        );
        if ($sponsorship !== null) {
            throw new InvalidArgumentException('This sponsor has linked student sponsorships and cannot be deleted.');
        }
        Database::execute('DELETE FROM sponsors WHERE sponsor_id = :id', [':id' => $id]);
        return;
    }

    if ($resource === 'expense_categories') {
        requireRecord('expense_categories', $id);
        $dependent = Database::fetchOne('SELECT expense_id FROM expenses WHERE category_id = :id LIMIT 1', [':id' => $id]);
        if ($dependent !== null) {
            throw new InvalidArgumentException('This category is used by expenses and cannot be deleted.');
        }
        Database::execute('DELETE FROM expense_categories WHERE category_id = :id', [':id' => $id]);
        return;
    }

    if ($resource === 'fee_items') {
        requireRecord('fee_items', $id);
        $dependent = Database::fetchOne(
            'SELECT item_id FROM fee_structures WHERE item_id = :structure_item
             UNION SELECT item_id FROM invoice_lines WHERE item_id = :line_item LIMIT 1',
            [':structure_item' => $id, ':line_item' => $id]
        );
        if ($dependent !== null) {
            throw new InvalidArgumentException('This fee item is used by fee structures or invoice lines and cannot be deleted.');
        }
        Database::execute('DELETE FROM fee_items WHERE item_id = :id', [':id' => $id]);
        return;
    }

    if ($resource === 'terms') {
        requireRecord('terms', $id);
        $dependent = Database::fetchOne(
            'SELECT term_id FROM invoices WHERE term_id = :invoice_term
             UNION SELECT term_id FROM discounts WHERE term_id = :discount_term
             UNION SELECT term_id FROM fee_structures WHERE term_id = :structure_term
             UNION SELECT start_term_id AS term_id FROM student_sponsorships WHERE start_term_id = :start_term
             UNION SELECT end_term_id AS term_id FROM student_sponsorships WHERE end_term_id = :end_term
             LIMIT 1',
            [
                ':invoice_term' => $id, ':discount_term' => $id, ':structure_term' => $id,
                ':start_term' => $id, ':end_term' => $id,
            ]
        );
        if ($dependent !== null) {
            throw new InvalidArgumentException('This term is referenced by invoices, discounts, fee structures, or sponsorships and cannot be deleted.');
        }
        Database::execute('DELETE FROM terms WHERE term_id = :id', [':id' => $id]);
        return;
    }

    if ($resource === 'users') {
        $user = requireRecord('users', $id);
        $currentUser = currentUser();
        if ((int) $user['user_id'] === (int) ($currentUser['id'] ?? 0)) {
            throw new InvalidArgumentException('You cannot delete your own account.');
        }
        $dependent = Database::fetchOne(
            'SELECT log_id FROM audit_log WHERE user_id = :audit_user
             UNION SELECT payment_id AS log_id FROM payments WHERE received_by = :payment_user
             UNION SELECT expense_id AS log_id FROM expenses WHERE approved_by = :expense_user
             UNION SELECT discount_id AS log_id FROM discounts WHERE approved_by = :discount_user
             LIMIT 1',
            [
                ':audit_user' => $id, ':payment_user' => $id,
                ':expense_user' => $id, ':discount_user' => $id,
            ]
        );
        if ($dependent !== null) {
            throw new InvalidArgumentException('This account is referenced by system or financial records and cannot be deleted. Deactivate it instead.');
        }
        Database::execute('DELETE FROM users WHERE user_id = :id', [':id' => $id]);
        return;
    }

    if ($resource === 'audit_log') {
        throw new InvalidArgumentException('Audit log entries are read-only.');
    }

    $tables = [
        'bank_accounts' => ['bank_accounts', 'account_id'],
        'invoice_lines' => ['invoice_lines', 'line_id'],
        'student_sponsorships' => ['student_sponsorships', 'sponsorship_id'],
        'fee_structures' => ['fee_structures', 'structure_id'],
        'discounts' => ['discounts', 'discount_id'],
        'invoices' => ['invoices', 'invoice_id'],
        'payments' => ['payments', 'payment_id'],
        'expenses' => ['expenses', 'expense_id'],
    ];
    if (!isset($tables[$resource])) {
        throw new InvalidArgumentException('Invalid record type.');
    }

    [$table, $keyField] = $tables[$resource];
    requireRecord($resource, $id);
    Database::execute("DELETE FROM {$table} WHERE {$keyField} = :id", [':id' => $id]);
}

function saveResource(string $resource, array $input, ?int $id = null): void
{
    match ($resource) {
        'students' => saveStudent($input, $id),
        'classes' => saveClass($input, $id),
        'sponsors' => saveSponsor($input, $id),
        'fee_structures' => saveFeeStructure($input, $id),
        'discounts' => saveDiscount($input, $id),
        'bank_accounts' => saveBankAccount($input, $id),
        'expense_categories' => saveExpenseCategory($input, $id),
        'fee_items' => saveFeeItem($input, $id),
        'invoice_lines' => saveInvoiceLine($input, $id),
        'student_sponsorships' => saveStudentSponsorship($input, $id),
        'terms' => saveTerm($input, $id),
        'users' => saveManagedUser($input, $id),
        'invoices' => saveInvoice($input, $id),
        'payments' => savePayment($input, $id),
        'expenses' => saveExpense($input, $id),
        default => throw new InvalidArgumentException('Invalid record type.'),
    };
}

function requiredText(array $input, string $key, int $maxLength): string
{
    $raw = $input[$key] ?? '';
    if (!is_string($raw) && !is_numeric($raw)) {
        throw new InvalidArgumentException("Enter a valid value for {$key}.");
    }
    $value = trim((string) $raw);
    if ($value === '' || mb_strlen($value) > $maxLength) {
        throw new InvalidArgumentException("Enter a value for {$key} of no more than {$maxLength} characters.");
    }

    return $value;
}

function optionalText(array $input, string $key, int $maxLength): ?string
{
    $raw = $input[$key] ?? '';
    if (!is_string($raw) && !is_numeric($raw)) {
        throw new InvalidArgumentException("Enter a valid value for {$key}.");
    }
    $value = trim((string) $raw);
    if (mb_strlen($value) > $maxLength) {
        throw new InvalidArgumentException("The {$key} field is too long.");
    }

    return $value === '' ? null : $value;
}

function validAmount(array $input, string $key, bool $allowZero = false): float
{
    $raw = $input[$key] ?? null;
    if (!is_numeric($raw) || !is_finite((float) $raw)
        || (float) $raw < ($allowZero ? 0 : 0.01) || (float) $raw > 99999999.99) {
        throw new InvalidArgumentException("Enter a valid " . str_replace('_', ' ', $key) . ' amount.');
    }

    return round((float) $raw, 2);
}

function validChoice(array $input, string $key, array $choices): string
{
    $value = $input[$key] ?? '';
    if (!is_string($value)) {
        throw new InvalidArgumentException("Choose a valid {$key}.");
    }
    if (!in_array($value, $choices, true)) {
        throw new InvalidArgumentException("Choose a valid {$key}.");
    }

    return $value;
}

function requireRecord(string $resource, int $id): array
{
    $record = getRecord($resource, $id);
    if ($record === null) {
        throw new InvalidArgumentException('The requested record was not found.');
    }

    return $record;
}

function requireStudentName(string $name): void
{
    $student = Database::fetchOne(
        'SELECT student_id AS id FROM students WHERE CONCAT(first_name, " ", last_name) = :name LIMIT 1',
        [':name' => $name]
    );

    if ($student === null) {
        throw new InvalidArgumentException('Choose an existing student.');
    }
}

function getReportSummary(): array
{
    return [
        'students' => (int) (Database::fetchOne('SELECT COUNT(*) AS total FROM students')['total'] ?? 0),
        'collections' => (float) (Database::fetchOne('SELECT COALESCE(SUM(amount), 0) AS total FROM payments')['total'] ?? 0),
        'expenses' => (float) (Database::fetchOne('SELECT COALESCE(SUM(amount), 0) AS total FROM expenses')['total'] ?? 0),
        'pending_invoices' => (int) (Database::fetchOne(
            "SELECT COUNT(*) AS total FROM invoices WHERE status IN ('Unpaid', 'Part Paid')"
        )['total'] ?? 0),
        'open_balance' => (float) (Database::fetchOne(
            "SELECT COALESCE(SUM(GREATEST(i.total_amount - COALESCE(p.total_paid, 0), 0)), 0) AS total
             FROM invoices i
             LEFT JOIN (
                 SELECT invoice_id, SUM(amount) AS total_paid
                 FROM payments
                 WHERE invoice_id IS NOT NULL
                 GROUP BY invoice_id
             ) p ON p.invoice_id = i.invoice_id
             WHERE i.status IN ('Unpaid', 'Part Paid')"
        )['total'] ?? 0),
    ];
}

function processPageCrud(string $resource, string $returnPath): ?string
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' || !isset($_POST['crud_action'])) {
        return null;
    }

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        return 'Your session could not be verified. Refresh the page and try again.';
    }

    try {
        $action = $_POST['crud_action'];
        if (!is_string($action)) {
            throw new InvalidArgumentException('Invalid action requested.');
        }
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

        if ($action === 'delete') {
            if (!$id || $id < 1) {
                throw new InvalidArgumentException('A valid record id is required.');
            }
            deleteRecord($resource, $id);
        } elseif ($action === 'create') {
            saveResource($resource, $_POST);
        } elseif ($action === 'update') {
            if (!$id || $id < 1) {
                throw new InvalidArgumentException('A valid record id is required.');
            }
            saveResource($resource, $_POST, $id);
        } else {
            throw new InvalidArgumentException('Invalid action requested.');
        }

        $_SESSION['flash_message'] = 'Record ' . ($action === 'delete' ? 'deleted' : ($action === 'create' ? 'created' : 'updated')) . ' successfully.';
        header('Location: ' . $returnPath);
        exit;
    } catch (InvalidArgumentException $e) {
        return $e->getMessage();
    } catch (Throwable $e) {
        error_log("Unable to {$resource} record: " . $e->getMessage());
        return 'The record could not be saved. Please check the details and try again.';
    }
}

function consumeFlashMessage(): string
{
    $message = (string) ($_SESSION['flash_message'] ?? '');
    unset($_SESSION['flash_message']);

    return $message;
}

function loadPageRecords(callable $loader, ?string &$error = null): array
{
    try {
        return $loader();
    } catch (Throwable $e) {
        error_log('Unable to load page records: ' . $e->getMessage());
        $error = 'Records could not be loaded. Please check the database connection.';

        return [];
    }
}
