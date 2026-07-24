Full Prompt for Amazon Q AI

PROMPT TO COPY:

Title:
Design and Implementation of SMS-Based Water Billing System using HTML, CSS, JavaScript, Bootstrap, PHP, and MySQL (XAMPP Environment)

Prompt Instruction for Amazon Q:

Build me a complete and functional SMS-Based Water Billing System using HTML, CSS, JavaScript, Bootstrap, PHP (with PDO) and MySQL, designed to run on XAMPP localhost.

🧱 General Description

The system should manage water billing operations digitally. It should allow the admin to manage customers, meters, and readings, automatically generate monthly bills, and send SMS notifications to customers. The project must be fully responsive, attractive, and professional-looking with a mature color scheme that matches the water utility theme (light blue, navy, and gray tones).

⚙️ Functional Requirements
👨‍💼 Admin Features

Dashboard — show:

Total Customers

Total Active Meters

Total Bills Generated

Pending (Unpaid) Bills

Paid Bills
Include beautiful Bootstrap cards and charts.

Add Customer — register new customers with:

Account Number

Name

Phone Number

Address

Add Meter — assign a meter to a customer with:

Meter Number

Installation Date

Status (Active/Inactive)

Add Meter Reading — record meter readings by date.

Generate Bills — automatically calculate water consumption based on meter readings and create monthly bills.

Send SMS Notification — notify customers of their bill via an integrated SMS API (e.g., Twilio or Termii).
Message example:
“Hello [CustomerName], your water bill for [Month] is ₦[Amount]. Please pay before [DueDate].”

View Bills — show all bills with filters for paid/unpaid.

Mark Bill as Paid — update bill status and record payment date.

Logout Functionality

👤 Customer (Optional)

Customers can log in with their account number to:

View current and past bills

Check payment status

Update profile information

🧰 Technical Setup

Backend: PHP 8+ with PDO (MySQL)

Database: MySQL (local XAMPP phpMyAdmin)

Frontend: HTML5, CSS3, JavaScript, Bootstrap 5

SMS API: Twilio or Termii integration

Server: Localhost (XAMPP)

Security:

Use password_hash() for admin login

Use prepared statements (PDO)

Basic session management

💾 Database Tables

Use these tables and fields (you can include relationships in code but no foreign key constraints required):

customers
Field	Type	Description
customer_id	INT (PK, Auto)	Unique ID
account_number	VARCHAR(50)	Unique
name	VARCHAR(150)	Customer name
phone	VARCHAR(20)	For SMS
address	TEXT	Address
created_at	TIMESTAMP	Default current time
meters
Field	Type	Description
meter_id	INT (PK, Auto)	Unique ID
customer_id	INT	Customer linked
meter_number	VARCHAR(50)	Unique
installation_date	DATE	Date installed
status	ENUM('active','inactive')	Meter status
meter_readings
Field	Type	Description
reading_id	INT (PK, Auto)	Unique ID
meter_id	INT	Linked meter
reading_date	DATE	Reading date
reading_value	BIGINT	Value on that day
recorded_at	TIMESTAMP	Auto current
bills
Field	Type	Description
bill_id	INT (PK, Auto)	Unique ID
customer_id	INT	Linked customer
meter_id	INT	Linked meter
period_start	DATE	Billing start
period_end	DATE	Billing end
consumption	BIGINT	Units used
amount_due	DECIMAL(10,2)	Total bill
due_date	DATE	Payment due
status	ENUM('unpaid','paid','overdue')	Bill status
generated_at	TIMESTAMP	Creation time
sms_logs
Field	Type	Description
sms_id	INT (PK, Auto)	Unique
phone	VARCHAR(20)	Customer number
message	TEXT	Sent text
status	VARCHAR(50)	Success/Failed
sent_at	TIMESTAMP	Auto current
🧩 Design & UI Requirements

The system should be beautiful, responsive, and professional.

Use Bootstrap 5 components (cards, modals, alerts, and tables).

Apply the following style rules globally:

@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap');

body {
    font-family: 'Montserrat', sans-serif;
    font-size: 14px;
    background-color: #f7f9fc;
    color: #333;
}

h4, h5, h6 {
    font-family: 'Montserrat', sans-serif;
    color: #1a237e;
}

.card {
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.btn-primary {
    background-color: #1565c0;
    border-color: #1565c0;
}

.btn-primary:hover {
    background-color: #0d47a1;
}


Use only h4 to h6 tags for headings (no h1–h3).

Font sizes across the system must only be 13px, 14px, 15px, or 16px.

Dashboard should include modern, minimal charts (use Chart.js or similar).

Color scheme should reflect mature, professional water utility design:

Primary: #1565c0 (deep blue)

Secondary: #64b5f6 (light blue)

Background: #f7f9fc

Accent: #43a047 (green for success)

Ensure all pages are mobile-responsive using Bootstrap grid.

🧭 Navigation Structure

Admin Sidebar Links:

Dashboard

Customers

Meters

Meter Readings

Bills

Send SMS

Reports

Logout

Each section should open in a card layout with action buttons and tables.

🧮 Billing Logic

Consumption = End Reading − Start Reading

Amount = Consumption × Unit Price (₦50 per m³ default)

Due date = 14 days after bill generation

After due date → automatically mark as “Overdue”

🕹️ Extras

Include example Cron Job script to generate bills monthly.

Add search and filter options on data tables.

Use alerts and modals for feedback (success, error).

Save SMS logs to the database after sending.

Include comments in code for easy understanding.

Final Deliverable:
A complete, production-ready SMS-Based Water Billing System project folder (compatible with XAMPP) containing:

All PHP, HTML, JS, and CSS files

SQL file for database setup

Functional SMS sending feature

Responsive and elegant admin dashboard

✅ Important Final Styling Rules Summary:

Font family: Montserrat (@import from Google Fonts)

Font sizes allowed: 13px, 14px, 15px, 16px

Headings: h4, h5, h6 only

Professional color theme (blue/gray/white)

Responsive design with Bootstrap

Clean, mature look and modern dashboard style