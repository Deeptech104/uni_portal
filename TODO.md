# TODO: Implement PHP Backend for Uni Portal

## Step 1: Create API Directory Structure
- [ ] Create api/ folder
- [ ] Create api/config.php (database configuration)
- [ ] Create api/register.php (student registration endpoint)
- [ ] Create api/login.php (student login endpoint)
- [ ] Create api/me.php (get student profile endpoint)
- [ ] Create api/idcard.php (download ID card PDF endpoint)
- [ ] Create api/chat.php (chatbot endpoint)

## Step 2: Update Frontend
- [ ] Update app.js to change API URL to "http://localhost/uni_portal/api/"

## Step 3: Database Setup
- [ ] Create MySQL database 'uni_portal'
- [ ] Create 'students' table with columns: id, full_name, email, password, department, roll_no, token
- [ ] Run SQL to create tables

## Step 4: Install Dependencies (if needed)
- [ ] Ensure FPDF library is available for PDF generation (download and place in api/fpdf/)

## Step 5: Test and Verify
- [ ] Start XAMPP (Apache and MySQL)
- [ ] Test endpoints with Postman or browser
- [ ] Verify frontend-backend integration
- [ ] Handle any CORS or errors
