A complete digital solution for adding patients, generating QR codes, scanning patients via QR, and filling/viewing blood reports.

Features
 1. Authentication & User Roles
          Secure session-based login system
          Password hashing using password_hash()
          Role-based access control:
          Admin
          QR Generator
          Report Manager

 2. Admin Module
          Add new system users
          Assign roles (Admin, QR Generator, Report Manager)
          View all users
          Edit user details
          Delete users
          Search user by username

 3. QR Generator Module
          Add new patient (Name, Age, Phone)
          Automatically generate unique QR code using phpqrcode
          QR links to patient’s report page
          Update patient details
          Delete patient records
          Prevent duplicate phone entry
          Print QR code directly
          View all registered patients

 4. Report Manager Module
          Scan QR code to fetch patient details
          Add blood test details:
          Hemoglobin
          RBC, WBC
          Platelets
          Sugar
          And other parameters
          Update existing medical reports
          View all reports of a patient

 Tech Stack
🔧 Backend
    Core PHP (no framework)
    PHP Sessions for authentication
    phpqrcode library for QR code generation

🗄 Database
    MySQL / MariaDB
    PDO-based secure database interaction

🎨 Frontend
    HTML5, CSS3
    JavaScript
    Custom dashboard UI

🖥 Server
    Apache (XAMPP / WAMP)
    Localhost environment for development  

  Project File Structure
  Blood_Report/
│
├── admin/             # Admin module
│
├── assets/
│   └── css/           # Stylesheets
│
├── auth/              # Authentication-related files
│
├── includes/          # Common includes (db, navbar, libraries)
│
├── public_view/       # Public facing pages (if any)
│
├── qr/                # QR Generator module
│
├── qrcodes/           # Generated QR images stored here
│
├── reporter/          # Report Manager module
│
├── vendor/            # Composer dependencies
│
├── composer.json      # Composer config file
├── composer.lock      # Composer lock file
│
├── index.php          # Main index file
├── init_admin.php     # Initializes first admin
├── login.php          # Login page
├── process_login.php  # Handles login authentication
├── route_qr.php       # Handles QR scan routing
│
└── README.md          # Documentation file



Deploying on AWS Elastic Beanstalk (Short Guide)

1️⃣ Prepare the Project
    Remove local config values from db.php
    Ensure db.php uses environment variables:
    
        $host     = getenv('DB_HOST');
        $dbname   = getenv('DB_NAME');
        $username = getenv('DB_USER');
        $password = getenv('DB_PASS');
    
   Zip the entire project folder (except /vendor if large).

2️⃣ Create Elastic Beanstalk Environment
    Open AWS Console → Elastic Beanstalk
    Click Create Application
    Choose:
      Platform: PHP
      Platform version: Latest
    Upload your ZIP file.
    Elastic Beanstalk will automatically:
    Create EC2 instance
    Install PHP runtime
    Set up a load balancer (optional)
    Serve your application

3️⃣ Configure Environment Variables
    Go to:
    Elastic Beanstalk → Configuration → Software
    Add these variables:

      DB_HOST = your-rds-endpoint
      DB_NAME = blood_report
      DB_USER = admin
      DB_PASS = ********
      
      S3_BUCKET = blood-report-qr-storage
      AWS_REGION = ap-south-1
      APP_BASE_URL = https://your-eb-domain/Blood_Report

Click Apply.

4️⃣ Database Setup (AWS RDS)
      Create MySQL RDS instance
      Import your SQL into the database
      Ensure EC2 security group can access RDS (port 3306)

5️⃣ S3 Bucket Setup (Optional for QR Storage)
      Create bucket: blood-report-qr-storage
      Enable public access (if QR images need to open directly)
      Allow CORS

6️⃣ Deploy Updates
      When you update code:
        Create a new ZIP
        Go to Elastic Beanstalk → Upload & Deploy
      EB automatically handles:
        Deployment
        Rollback
      Environment health checks

7️⃣ Access Your Application
      Get your public EB URL:
          http://your-env-name.ap-south-1.elasticbeanstalk.com/login.php
