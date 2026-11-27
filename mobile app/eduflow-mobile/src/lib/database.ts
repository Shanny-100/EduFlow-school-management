import * as SQLite from 'expo-sqlite';

const db = SQLite.openDatabaseSync('eduflow.db');

type UserRow = {
  user_id: number;
  username: string;
  password_hash: string;
  full_name: string;
  role: string;
  linked_id: number | null;
  is_active: number;
  last_login: string | null;
  created_at: string;
  updated_at: string | null;
  email: string;
};

function ensureSchema() {
  db.execSync(`
    CREATE TABLE IF NOT EXISTS users (
      user_id INTEGER PRIMARY KEY,
      username TEXT NOT NULL,
      password_hash TEXT NOT NULL,
      full_name TEXT NOT NULL,
      role TEXT NOT NULL,
      linked_id INTEGER,
      is_active INTEGER NOT NULL DEFAULT 1,
      last_login TEXT,
      created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
      updated_at TEXT,
      email TEXT NOT NULL UNIQUE
    );

    CREATE TABLE IF NOT EXISTS classes (
      class_id INTEGER PRIMARY KEY,
      class_name TEXT NOT NULL,
      stream TEXT,
      school_level TEXT NOT NULL,
      class_teacher TEXT,
      capacity INTEGER,
      created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
      updated_at TEXT
    );

    CREATE TABLE IF NOT EXISTS students (
      student_id INTEGER PRIMARY KEY,
      admission_no TEXT NOT NULL,
      first_name TEXT NOT NULL,
      last_name TEXT NOT NULL,
      date_of_birth TEXT NOT NULL,
      gender TEXT NOT NULL,
      school_level TEXT NOT NULL,
      class_id INTEGER,
      status TEXT NOT NULL DEFAULT 'Active',
      created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
      updated_at TEXT
    );

    CREATE TABLE IF NOT EXISTS invoices (
      invoice_id INTEGER PRIMARY KEY,
      invoice_no TEXT NOT NULL,
      student_id INTEGER NOT NULL,
      term_id INTEGER NOT NULL,
      invoice_date TEXT NOT NULL,
      due_date TEXT NOT NULL,
      brought_forward REAL NOT NULL DEFAULT 0,
      total_amount REAL NOT NULL,
      status TEXT NOT NULL DEFAULT 'Unpaid',
      created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
      updated_at TEXT
    );

    CREATE TABLE IF NOT EXISTS payments (
      payment_id INTEGER PRIMARY KEY,
      receipt_no TEXT NOT NULL,
      student_id INTEGER NOT NULL,
      invoice_id INTEGER,
      amount REAL NOT NULL,
      payment_date TEXT NOT NULL,
      method TEXT NOT NULL,
      reference_no TEXT,
      payer_name TEXT,
      received_by INTEGER,
      created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
      updated_at TEXT
    );

    DELETE FROM users;
    DELETE FROM classes;
    DELETE FROM students;
    DELETE FROM invoices;
    DELETE FROM payments;

    INSERT OR IGNORE INTO users (user_id, username, password_hash, full_name, role, linked_id, is_active, last_login, created_at, updated_at, email) VALUES
      (1, 'admin', '$2y$12$HQssfWqS/XMnMxzEcaLV1.rxnEvXxAM8VIBcZx.CA/yd0h042w0Nu', 'Namanya Shanitah', 'Administrator', NULL, 1, NULL, '2026-10-08 15:52:50', NULL, 'admin@eduflow.edu'),
      (2, 'bursar', '$2y$12$LlJWu79MygmEV8u6Sooi/Op5igm3rNdYuJI2Jejxl3FvB7kq6dtd2', 'Miriam Kyalimpa', 'Bursar', NULL, 1, NULL, '2026-10-08 15:52:50', NULL, 'bursar@eduflow.edu'),
      (3, 'cashier', '$2y$12$NrdZkE.zJjmhhfl2Cbpp9e1zwFysoGdi5us9LC3kucfs/KXoWp.82', 'John Ssenyonga', 'Cashier', NULL, 1, NULL, '2026-10-08 15:52:50', NULL, 'cashier@eduflow.edu'),
      (4, 'headteacher', '$2y$12$/soKmdB.7JEZE64/E7xCAuS86DeGvSUOHKCaEuZ9QV6JCtibiLWvO', 'Grace Tendo', 'Head Teacher', NULL, 1, NULL, '2026-10-08 15:52:50', NULL, 'headteacher@eduflow.edu'),
      (5, 'auditor', '$2y$12$7k/qYXLtFFaYNPSHoUepJeZISKNZAS9WIqHsFA6uwllqCu6auT792', 'Peter Masaba', 'Auditor', NULL, 1, NULL, '2026-10-08 15:52:50', NULL, 'auditor@eduflow.edu');

    INSERT OR IGNORE INTO classes (class_id, class_name, stream, school_level, class_teacher, capacity, created_at, updated_at) VALUES
      (1, 'Nursery 1', 'Sunrise', 'Nursery', 'Mrs. Nalubega', 35, '2026-10-08 15:20:09', NULL),
      (2, 'Nursery 2', 'Rainbow', 'Nursery', 'Mrs. Kintu', 38, '2026-10-08 15:20:09', NULL),
      (3, 'Primary 1', 'Red', 'Primary', 'Mr. Mukiibi', 40, '2026-10-08 15:20:09', NULL),
      (4, 'Primary 4', 'Blue', 'Primary', 'Mrs. Nansubuga', 42, '2026-10-08 15:20:09', NULL),
      (5, 'Primary 6', 'Green', 'Primary', 'Mr. Otim', 45, '2026-10-08 15:20:09', NULL),
      (6, 'Junior Secondary 1', 'Science', 'Secondary', 'Mrs. Achieng', 38, '2026-10-08 15:20:09', NULL),
      (7, 'Junior Secondary 2', 'Arts', 'Secondary', 'Mr. Kasozi', 36, '2026-10-08 15:20:09', NULL),
      (8, 'Senior Secondary 1', 'Commercial', 'Secondary', 'Mrs. Ssembuusi', 40, '2026-10-08 15:20:09', NULL),
      (9, 'Senior Secondary 2', 'Science', 'Secondary', 'Mr. Mukama', 34, '2026-10-08 15:20:09', NULL),
      (10, 'Senior Secondary 3', 'Humanities', 'Secondary', 'Mrs. Wamala', 32, '2026-10-08 15:20:09', NULL);

    INSERT OR IGNORE INTO students (student_id, admission_no, first_name, last_name, date_of_birth, gender, school_level, class_id, status, created_at, updated_at) VALUES
      (1, 'ADM-2024-001', 'Aisha', 'Mugisha', '2013-05-12', 'Female', 'Primary', 4, 'Active', '2026-10-08 15:20:09', NULL),
      (2, 'ADM-2024-002', 'Daniel', 'Kato', '2012-11-08', 'Male', 'Primary', 5, 'Active', '2026-10-08 15:20:09', NULL),
      (3, 'ADM-2024-003', 'Sarah', 'Nabwire', '2010-02-18', 'Female', 'Secondary', 7, 'Active', '2026-10-08 15:20:09', NULL),
      (4, 'ADM-2024-004', 'Joel', 'Nabeta', '2009-09-15', 'Male', 'Secondary', 8, 'Transferred', '2026-10-08 15:20:09', NULL),
      (5, 'ADM-2024-005', 'Faith', 'Kansiime', '2015-07-10', 'Female', 'Nursery', 1, 'Active', '2026-10-08 15:20:09', NULL),
      (6, 'ADM-2024-006', 'Brian', 'Okello', '2011-03-21', 'Male', 'Primary', 3, 'Active', '2026-10-08 15:20:09', NULL),
      (7, 'ADM-2024-007', 'Mercy', 'Atukunda', '2010-12-27', 'Female', 'Secondary', 9, 'Active', '2026-10-08 15:20:09', NULL),
      (8, 'ADM-2024-008', 'Joseph', 'Ssemakula', '2008-06-05', 'Male', 'Secondary', 10, 'Graduated', '2026-10-08 15:20:09', NULL),
      (9, 'ADM-2024-009', 'Ruth', 'Namukasa', '2014-01-30', 'Female', 'Nursery', 2, 'Active', '2026-10-08 15:20:09', NULL),
      (10, 'ADM-2024-010', 'Isaac', 'Wabwire', '2011-08-14', 'Male', 'Primary', 4, 'Withdrawn', '2026-10-08 15:20:09', NULL);

    INSERT OR IGNORE INTO invoices (invoice_id, invoice_no, student_id, term_id, invoice_date, due_date, brought_forward, total_amount, status, created_at, updated_at) VALUES
      (1, 'INV-2024-001', 1, 1, '2024-09-05', '2024-09-25', 0.00, 220000.00, 'Paid', '2026-10-08 15:20:09', NULL),
      (2, 'INV-2024-002', 2, 1, '2024-09-06', '2024-09-26', 0.00, 260000.00, 'Part Paid', '2026-10-08 15:20:09', NULL),
      (3, 'INV-2024-003', 3, 1, '2024-09-04', '2024-09-24', 0.00, 420000.00, 'Unpaid', '2026-10-08 15:20:09', NULL),
      (4, 'INV-2024-004', 4, 1, '2024-09-03', '2024-09-23', 0.00, 650000.00, 'Paid', '2026-10-08 15:20:09', NULL),
      (5, 'INV-2024-005', 5, 1, '2024-09-08', '2024-09-28', 0.00, 150000.00, 'Paid', '2026-10-08 15:20:09', NULL),
      (6, 'INV-2024-006', 6, 2, '2025-01-10', '2025-01-30', 0.00, 180000.00, 'Unpaid', '2026-10-08 15:20:09', NULL),
      (7, 'INV-2024-007', 7, 2, '2025-01-12', '2025-02-01', 0.00, 245000.00, 'Part Paid', '2026-10-08 15:20:09', NULL),
      (8, 'INV-2024-008', 8, 3, '2025-04-14', '2025-05-04', 0.00, 520000.00, 'Cancelled', '2026-10-08 15:20:09', NULL),
      (9, 'INV-2024-009', 9, 1, '2024-09-07', '2024-09-27', 0.00, 170000.00, 'Paid', '2026-10-08 15:20:09', NULL),
      (10, 'INV-2024-010', 10, 1, '2024-09-09', '2024-09-29', 0.00, 220000.00, 'Unpaid', '2026-10-08 15:20:09', NULL);

    INSERT OR IGNORE INTO payments (payment_id, receipt_no, student_id, invoice_id, amount, payment_date, method, reference_no, payer_name, received_by, created_at, updated_at) VALUES
      (1, 'RCPT-1001', 1, 1, 220000.00, '2024-09-15', 'Bank Deposit', 'BTR-90011', 'Aisha Mugisha', 2, '2026-10-08 16:18:56', NULL),
      (2, 'RCPT-1002', 2, 2, 150000.00, '2024-09-20', 'Mobile Money', 'MM-4452', 'Daniel Kato', 3, '2026-10-08 16:18:56', NULL),
      (3, 'RCPT-1003', 4, 4, 650000.00, '2024-09-18', 'Cash', 'CASH-887', 'Joel Nabeta', 2, '2026-10-08 16:18:56', NULL),
      (4, 'RCPT-1004', 5, 5, 150000.00, '2024-09-19', 'Cash', 'CASH-214', 'Faith Kansiime', 1, '2026-10-08 16:18:56', NULL),
      (5, 'RCPT-1005', 7, 7, 120000.00, '2025-01-15', 'Bank Deposit', 'BTR-91012', 'Mercy Atukunda', 3, '2026-10-08 16:18:56', NULL),
      (6, 'RCPT-1006', 3, 3, 180000.00, '2024-09-21', 'Mobile Money', 'MM-1188', 'Sarah Nabwire', 2, '2026-10-08 16:18:56', NULL),
      (7, 'RCPT-1007', 9, 9, 170000.00, '2024-09-22', 'Cash', 'CASH-902', 'Ruth Namukasa', 1, '2026-10-08 16:18:56', NULL),
      (8, 'RCPT-1008', 6, 6, 90000.00, '2025-01-18', 'Bank Deposit', 'BTR-91977', 'Brian Okello', 4, '2026-10-08 16:18:56', NULL),
      (9, 'RCPT-1009', 10, 10, 80000.00, '2024-09-24', 'Mobile Money', 'MM-7716', 'Isaac Wabwire', 5, '2026-10-08 16:18:56', NULL),
      (10, 'RCPT-1010', 1, 1, 50000.00, '2024-09-25', 'Cash', 'CASH-1002', 'Aisha Mugisha', 2, '2026-10-08 16:18:56', NULL);
  `);
}

ensureSchema();

export function findUserByEmail(email: string): UserRow | null {
  const normalized = email.trim().toLowerCase();
  const row = db.getFirstSync(
    `SELECT * FROM users WHERE LOWER(email) = ? LIMIT 1`,
    [normalized],
  ) as UserRow | null;

  return row;
}

export function getStudents(): Array<Record<string, any>> {
  return db.getAllSync(
    `SELECT s.*, c.class_name, c.stream, c.school_level AS class_school_level
     FROM students s
     LEFT JOIN classes c ON c.class_id = s.class_id
     ORDER BY s.first_name ASC`,
  ) as Array<Record<string, any>>;
}

export function getClasses(): Array<Record<string, any>> {
  return db.getAllSync(
    `SELECT c.*, COUNT(s.student_id) AS student_count
     FROM classes c
     LEFT JOIN students s ON s.class_id = c.class_id
     GROUP BY c.class_id
     ORDER BY c.class_name ASC`,
  ) as Array<Record<string, any>>;
}

export function getDashboardSummary(): Record<string, number> {
  const totalStudents = db.getFirstSync('SELECT COUNT(*) AS total FROM students') as { total: number } | null;
  const activeStudents = db.getFirstSync("SELECT COUNT(*) AS total FROM students WHERE status = 'Active'") as { total: number } | null;
  const totalCollected = db.getFirstSync('SELECT COALESCE(SUM(amount), 0) AS total FROM payments') as { total: number } | null;
  const outstandingInvoices = db.getFirstSync("SELECT COUNT(*) AS total FROM invoices WHERE status IN ('Unpaid', 'Part Paid')") as { total: number } | null;

  return {
    totalStudents: Number(totalStudents?.total ?? 0),
    activeStudents: Number(activeStudents?.total ?? 0),
    totalCollected: Number(totalCollected?.total ?? 0),
    outstandingInvoices: Number(outstandingInvoices?.total ?? 0),
  };
}

export function getRecentPayments(): Array<Record<string, any>> {
  return db.getAllSync(
    `SELECT p.*, s.first_name, s.last_name, c.class_name, c.stream
     FROM payments p
     LEFT JOIN students s ON s.student_id = p.student_id
     LEFT JOIN classes c ON c.class_id = s.class_id
     ORDER BY p.payment_date DESC
     LIMIT 5`,
  ) as Array<Record<string, any>>;
}

export function getUserDisplayName(email: string): string {
  const user = findUserByEmail(email);
  return user?.full_name?.split(' ')[0] ?? 'School Admin';
}
