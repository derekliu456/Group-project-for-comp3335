-- enter mysql client 
FLUSH PRIVILEGES;	

CREATE ROLE 'LabStaff';
CREATE ROLE 'Secretaries';
CREATE ROLE 'Patients';

-- Role Secretaries
GRANT SELECT, INSERT, UPDATE ON MY_DATABASE.Appointments TO 'Secretaries';
GRANT SELECT, INSERT, UPDATE ON MY_DATABASE.Orders TO 'Secretaries';
GRANT SELECT, INSERT, UPDATE(insurance_claim_status, payment_status) ON MY_DATABASE.Billing TO 'Secretaries';
GRANT SELECT ON MY_DATABASE.Results TO 'Secretaries';
GRANT SELECT, UPDATE(username, password) ON MY_DATABASE.LoginCredential TO 'Secretaries';
GRANT SELECT(patient_id, name, date_of_birth, phone) ON MY_DATABASE.Patients TO 'Secretaries';
GRANT SELECT, INSERT, UPDATE ON MY_DATABASE.InsuranceCompany TO 'Secretaries';
GRANT SELECT, INSERT, UPDATE ON MY_DATABASE.InsurancePlan TO 'Secretaries';
GRANT SELECT ON MY_DATABASE.TestsCatalog TO 'Secretaries';
GRANT SELECT ON MY_DATABASE.StaffDashboard TO 'Secretaries';

-- Role Patients
GRANT SELECT ON MY_DATABASE.Appointments TO 'Patients';
GRANT SELECT ON MY_DATABASE.Orders TO 'Patients';
GRANT SELECT ON MY_DATABASE.Billing TO 'Patients';
GRANT SELECT ON MY_DATABASE.Results TO 'Patients';
GRANT SELECT, UPDATE(username, password) ON MY_DATABASE.LoginCredential TO 'Patients';
GRANT SELECT ON MY_DATABASE.Patients TO 'Patients';
GRANT SELECT ON MY_DATABASE.InsuranceCompany TO 'Patients';
GRANT SELECT ON MY_DATABASE.InsurancePlan TO 'Patients';
GRANT SELECT(name, test_code, description) ON MY_DATABASE.TestsCatalog TO 'Patients';

-- Role LabStaff
GRANT SELECT ON MY_DATABASE.Orders TO 'LabStaff';
GRANT SELECT, INSERT, UPDATE ON MY_DATABASE.Results TO 'LabStaff';
GRANT SELECT, UPDATE(username, password) ON MY_DATABASE.LoginCredential TO 'LabStaff';
GRANT SELECT(patient_id, name) ON MY_DATABASE.Patients TO 'LabStaff';
GRANT SELECT, INSERT, UPDATE ON MY_DATABASE.TestsCatalog TO 'LabStaff';
GRANT SELECT ON MY_DATABASE.ResultView TO 'LabStaff';

CREATE USER 'user1' IDENTIFIED BY 'password';
CREATE USER 'user2' IDENTIFIED BY 'password';
CREATE USER 'user3' IDENTIFIED BY 'password';

GRANT 'LabStaff' TO 'user1';
GRANT 'Secretaries' TO 'user2';
GRANT 'Patients' TO 'user3';

SET DEFAULT ROLE 'LabStaff' TO 'user1';
SET DEFAULT ROLE 'Secretaries' TO 'user2';
SET DEFAULT ROLE 'Patients' TO 'user3';
