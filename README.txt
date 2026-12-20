RAJEEV INSTITUTE OF TECHNOLOGY - MULTI-PAGE ADMISSION WEBSITE

PAGES
- index.php: Home page
- college.php: College information
- facilities.php: Campus facilities
- programs.php: Engineering programmes
- admission.php: Extended online admission registration form
- confirmation.php: Application confirmation
- admin/login.php and admin/dashboard.php: Admin portal

REQUIREMENTS
- PHP 8.0+ recommended
- Apache server through XAMPP/WAMP/LAMP, or PHP built-in server
- Internet connection for Google Fonts and jQuery CDN (site layout and form still render without fonts)

RUN USING XAMPP
1. Extract the ZIP file.
2. Copy the folder rit_college_admission into C:\xampp\htdocs\
3. Start Apache in XAMPP.
4. Open http://localhost/rit_college_admission/
5. Open the Admission portal and submit a test application.
6. Admin page: http://localhost/rit_college_admission/admin/login.php

DEMO ADMIN LOGIN
Username: admin
Password: RIT@2026

IMPORTANT
- Change the demo admin credentials before publishing.
- The admission form saves submissions to data/applications.csv. Ensure PHP can write to the data folder.
- The CSV contains personal information. Do not expose the data folder publicly; deny direct web access to it and use HTTPS on hosting.
- This is an academic demo portal, not a live official admission system. Confirm actual eligibility, fees, approvals, intake and programme availability with the college.
- No real college facts beyond the details already present in the supplied project have been independently verified.
