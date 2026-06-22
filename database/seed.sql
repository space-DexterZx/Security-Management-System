-- Sample data for development & testing
USE ngs_security_ops;

-- Clients
INSERT INTO clients (name, contact_person, contact_phone, contact_email, address) VALUES
('Lyceum International School', 'Ms. Sithumini Pradeepika', '011-1234567', 'admin@lyceum.lk', 'Nugegoda'),
('Ariya Foods (Pvt) Ltd', 'Operations Manager', '077-9876543', 'ops@ariyafoods.lk', 'Katunayake Area'),
('LFC - LKU Site', 'Site Admin', NULL, NULL, 'Colombo');

-- Sites
INSERT INTO sites (client_id, name, short_code, location) VALUES
(1, 'Lyceum Nugegoda (LNNB)', 'LNNB', 'Nugegoda'),
(1, 'Lyceum - Other Branch', 'LFC', 'Colombo'),
(2, 'Ariya Foods Main Factory', 'ARIYA', 'Katunayake'),
(3, 'LFC:LKU Combined', 'LKU', 'Colombo Region');

-- Users (passwords are "officer123", "supervisor123", "admin123")
-- Note: In real app we will use PHP password_hash(). These are dev placeholders.
-- You can reset via PHP later.
INSERT INTO users (username, password_hash, full_name, role, phone, default_site_id, is_active) VALUES
('officer1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'K. Perera (Officer)', 'officer', '077-1112222', 1, 1),
('supervisor1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'S. Fernando (OIC)', 'supervisor', '077-3334444', 1, 1),
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Admin', 'admin', NULL, NULL, 1),
('viewer1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Client Viewer - Lyceum', 'client_viewer', NULL, 1, 1);

-- Assign users to sites (officer + supervisor to LNNB)
INSERT INTO user_sites (user_id, site_id) VALUES
(1,1), (1,2),
(2,1), (2,2), (2,3),
(3,1),(3,2),(3,3),(3,4),
(4,1);

-- Management users (full visibility across all sites)
INSERT INTO users (username, password_hash, full_name, role, phone, default_site_id, is_active) VALUES
('chairman', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mr. Chairman', 'chairman', '077-0000001', NULL, 1),
('deputy', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Deputy Manager', 'deputy_manager', '077-0000002', NULL, 1),
('hr_manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'HR Manager', 'hr_manager', '077-0000003', NULL, 1);

-- Sample Daily Occurrence
INSERT INTO daily_occurrence_logs 
(site_id, officer_user_id, log_date, shift, weather, observations, has_incident, incident_summary, signed_off, signed_off_at, signed_by_user_id) 
VALUES 
(1, 1, CURDATE(), 'day', 'Sunny', 
'07:45 - Shift started. All gates normal. No unusual activity.\n08:30 - School bus arrived late by 12 mins. Students dropped safely.\n09:15 - Parent visitor for admission inquiry (details in visitor book).\n11:40 - Minor argument between two students near main gate. Separated, no injuries. Parents informed.',
0, NULL, 1, NOW(), 1);

INSERT INTO daily_occurrence_logs 
(site_id, officer_user_id, log_date, shift, weather, observations, has_incident, incident_summary, signed_off) 
VALUES 
(1, 1, CURDATE() - INTERVAL 1 DAY, 'evening', 'Rainy', 
'Shift handover from morning complete. All equipment checked.\n17:20 - Delivery van (NP-XXXX) entered for canteen supplies. Checked and logged.\n19:05 - Power fluctuation in Block B. Maintenance team notified.',
1, 'Small water leak noticed near bike parking after heavy rain. Reported to supervisor.', 1);

-- Sample Mail / Parcel
INSERT INTO mail_parcel_logs 
(site_id, logged_by_user_id, log_type, direction, serial_number, log_datetime, sender_recipient, contact_phone, description, tracking_number, security_check, disposition) 
VALUES
(1, 1, 'mail', 'in', '2025-06-0042', '2025-06-22 09:45:00', 'Lyceum Head Office', '011-2223334', 'Official letter regarding upcoming sports meet', 'LK-784521', 'Cleared - visual check', 'Delivered to admin office'),
(1, 2, 'parcel', 'in', '2025-06-0043', '2025-06-22 11:20:00', 'DHL - Ariya Foods sample box', '077-5556667', 'Box containing promotional materials (15kg)', 'DHL-99381234', 'Cleared', 'Held in secure room - awaiting collection'),
(2, 1, 'mail', 'out', '2025-06-0015', '2025-06-21 16:30:00', 'Client Accounts - Ariya Foods', NULL, 'Monthly attendance summary + invoice copy', NULL, 'Sealed', 'Dispatched via courier');

-- Sample attachment placeholder (you will upload real files later)
INSERT INTO attachments (related_type, related_id, original_filename, stored_filename, mime_type, file_size, file_path, uploaded_by_user_id) VALUES
('daily_occurrence', 2, 'leak-photo.jpg', '20250622_190512_leak-photo.jpg', 'image/jpeg', 245678, 'daily_occurrence/20250622_190512_leak-photo.jpg', 1);

-- Extra incident flagged logs (visible to management)
INSERT INTO daily_occurrence_logs 
(site_id, officer_user_id, log_date, shift, weather, observations, has_incident, incident_summary, signed_off) 
VALUES 
(2, 1, CURDATE() - INTERVAL 2 DAY, 'night', 'Clear', 
'22:40 - Suspicious person loitering near perimeter. Challenged and left area.\n23:10 - Minor altercation between two guards over shift duties.', 
1, 'Altercation between guards - HR notified', 1),
(3, 2, CURDATE() - INTERVAL 3 DAY, 'day', 'Cloudy', 
'Complaint received from client staff about rude behaviour by security officer at main entrance.',
1, 'Client complaint - rude behaviour by officer', 1);

-- Sample Complaints (for management visibility)
INSERT INTO complaints (site_id, reported_by_user_id, complainant_name, complainant_phone, complaint_date, category, description, priority, status, assigned_to_user_id) VALUES
(1, 1, 'Parent of Student - K. Silva', '077-1234567', CURDATE() - INTERVAL 1 DAY, 'Guard Behaviour', 
'A security officer was rude when parent tried to enter for a meeting. Did not allow proper explanation.', 'high', 'investigating', 2),
(2, 2, 'Factory Supervisor - Ariya Foods', '077-9876543', CURDATE() - INTERVAL 4 DAY, 'Theft / Loss', 
'Two laptops reported missing from admin block. No entry logged in visitor book. Request full investigation.', 'critical', 'open', 3),
(1, 1, 'Anonymous Staff', NULL, CURDATE() - INTERVAL 5 DAY, 'Facility', 
'Main gate CCTV camera has been non-functional for 3 days. No action taken yet.', 'medium', 'open', NULL),
(3, NULL, 'Client HR - LFC', '011-4455667', CURDATE() - INTERVAL 2 DAY, 'Other', 
'Complaint about inconsistent shift handover procedures between guards.', 'medium', 'resolved', 2);

-- Update final message
SELECT 'Seed data inserted successfully. Dev passwords: officer123, supervisor123, admin123, chairman, deputy, hr_manager' AS message;
