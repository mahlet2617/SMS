USE sms;

INSERT INTO roles (name, description) VALUES
('admin', 'System administrator'),
('instructor', 'Course instructor'),
('student', 'University student');

INSERT INTO permissions (name, description) VALUES
('manage_users','Manage users and roles'),
('manage_students','Manage student records'),
('manage_instructors','Manage instructors'),
('manage_departments','Manage departments'),
('manage_courses','Manage courses'),
('manage_enrollments','Manage enrollments'),
('manage_grades','Manage grades'),
('manage_attendance','Manage attendance'),
('view_reports','View reports'),
('view_audit_logs','View audit logs');

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r CROSS JOIN permissions p WHERE r.name='admin';

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p ON p.name IN ('manage_grades','manage_attendance','view_reports')
WHERE r.name='instructor';

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id FROM roles r JOIN permissions p ON p.name='view_reports'
WHERE r.name='student';

INSERT INTO users (role_id,name,email,password_hash,status)
SELECT id,'System Administrator','admin@sms.local','$2y$12$38bDp3psWH.h286YprBvreMguw8Xtk7ECaIMRVPG1eUB7RGGzeqn6',1
FROM roles WHERE name='admin';

INSERT INTO departments (name,code,description,status)
VALUES ('Computer Science','CS','Computing and software engineering',1),
       ('Information Systems','IS','Information systems and business technology',1);

INSERT INTO academic_years (name,start_date,end_date,status)
VALUES ('2026-2027','2026-09-01','2027-06-30',1);

INSERT INTO semesters (academic_year_id,name,start_date,end_date,status)
SELECT id,'Fall','2026-09-01','2027-01-31',1 FROM academic_years WHERE name='2026-2027';

INSERT INTO grading_rules (name,min_score,max_score,letter,grade_points,status) VALUES
('A',90,100,'A',4.00,1),
('B',80,89.99,'B',3.00,1),
('C',70,79.99,'C',2.00,1),
('D',60,69.99,'D',1.00,1),
('F',0,59.99,'F',0.00,1);

INSERT INTO system_settings (setting_key,setting_value)
VALUES ('site_name','University Student Management System'),('default_course_capacity','40');
