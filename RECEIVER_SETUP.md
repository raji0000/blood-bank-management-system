# Receiver Portal Setup Instructions

## Database Tables Required

You need to create the following tables in your database to support the receiver login and dashboard functionality.

### 1. Create tblreceivers table

```sql
CREATE TABLE IF NOT EXISTS tblreceivers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  FullName VARCHAR(100) NOT NULL,
  MobileNumber VARCHAR(10) NOT NULL,
  EmailId VARCHAR(100) UNIQUE NOT NULL,
  Age INT,
  Gender VARCHAR(10),
  BloodGroup VARCHAR(5) NOT NULL,
  Address TEXT,
  ReasonForBlood TEXT,
  status INT DEFAULT 1,
  Password VARCHAR(255) NOT NULL,
  CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UpdatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX (EmailId),
  INDEX (BloodGroup),
  INDEX (status)
);
```

### 2. Create tblbloodrequests table

```sql
CREATE TABLE IF NOT EXISTS tblbloodrequests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ReceiverID INT NOT NULL,
  DonorID INT NOT NULL,
  BloodGroup VARCHAR(5) NOT NULL,
  Status VARCHAR(20) DEFAULT 'Pending' COMMENT 'Pending, Approved, Rejected, Completed',
  Message TEXT,
  CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UpdatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (ReceiverID) REFERENCES tblreceivers(id) ON DELETE CASCADE,
  FOREIGN KEY (DonorID) REFERENCES tblblooddonars(id) ON DELETE CASCADE,
  INDEX (ReceiverID),
  INDEX (DonorID),
  INDEX (Status),
  INDEX (BloodGroup)
);
```

## Files Created

### 1. **Login & Authentication**
- `login.php` - Main login page with choice between Donor and Receiver
- `login-receiver.php` - Receiver login form
- `login-donor.php` - Donor login form (redirects to index.php)
- `sign-up-receiver.php` - Receiver registration form
- `receiver-logout.php` - Receiver logout handler

### 2. **Receiver Dashboard**
- `receiver-dashboard.php` - Main receiver dashboard showing statistics and available donors
- `receiver-profile.php` - Edit receiver profile
- `receiver-change-password.php` - Change receiver password

### 3. **Donor Search & Contact**
- `search-blood-donors.php` - Search for blood donors by blood group
- `donor-details.php` - View individual donor profile
- `contact-donor.php` - Send blood request to a donor

### 4. **Header Navigation Update**
- Updated `includes/header.php` - Added receiver account menu and dynamic navigation based on user type

## Features Implemented

### Receiver Dashboard Features:
✅ **Statistics Cards**
  - Total blood requests made
  - Receiver's blood group
  - Available donors count
  - Receiver's age

✅ **Profile Section**
  - View complete profile information
  - Edit profile button
  - Change password option
  - Blood group requirement display
  - Reason for blood requirement

✅ **Donor Management**
  - Search donors by blood group
  - Quick access to donors with matching blood group
  - View available donors (5 most recent)
  - Access to full donor list

✅ **Blood Request Management**
  - View history of blood requests
  - See request status (Pending, Approved, Rejected, Completed)
  - Make new requests to donors

### Search & Contact Features:
✅ **Donor Search**
  - Search by blood group
  - View donor profiles
  - See donor availability status

✅ **Contact Donors**
  - Pre-filled receiver information
  - Message template for blood requests
  - Request tracking

## Session Variables

**Donor Session:**
- `$_SESSION['bbdmsdid']` - Donor ID
- `$_SESSION['login']` - Donor email
- `$_SESSION['usertype']` - Set to 'donor'

**Receiver Session:**
- `$_SESSION['receivid']` - Receiver ID
- `$_SESSION['login']` - Receiver email
- `$_SESSION['usertype']` - Set to 'receiver'

## Color Scheme

- **Donor Interface**: Red (#e74c3c)
- **Receiver Interface**: Green (#27ae60)
- **Accent**: Dark Green (#229954)

## Navigation Paths

**Receiver Login Flow:**
1. `login.php` (Main login page) → Choose "Receiver Login"
2. `login-receiver.php` (Receiver login) → Enter credentials
3. `receiver-dashboard.php` (Receiver dashboard) - Main hub
4. From dashboard: Can access profile, change password, or search donors

**Donor Search Flow (as Receiver):**
1. Dashboard → "Search Donor" button
2. `search-blood-donors.php` → Filter by blood group
3. `donor-details.php` → View donor profile
4. `contact-donor.php` → Send request

## Important Notes

1. Make sure to run the SQL scripts to create the required tables
2. The receiver receives a new session variable `$_SESSION['receivid']` instead of `$_SESSION['bbdmsdid']`
3. The header navigation automatically updates based on logged-in user type
4. All passwords are MD5 hashed (you may want to upgrade to bcrypt or password_hash in the future)
5. The system maintains separate dashboards for donors and receivers
6. Blood requests are stored in the `tblbloodrequests` table for tracking

## Testing

To test the system:

1. Create a test receiver account via `sign-up-receiver.php`
2. Login as receiver at `login-receiver.php`
3. Access the receiver dashboard
4. Search for donors by blood group
5. View donor profiles and send requests

## Future Enhancements

- SMS/Email notifications for blood requests
- Donor response to requests functionality
- Blood request approval/rejection by donors
- Admin panel for managing blood requests
- Ratings and reviews for donors
- Emergency request feature
