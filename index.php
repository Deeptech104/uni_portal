<!DOCTYPE html>
<html>
<head>
    <title>Student Portal (GCUH)</title>

    <!-- LINK CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<div class="navbar">
    <img src="image.png" alt="University Logo" class="logo">
    <h2>Student Portal (GCUH)</h2>
</div>

<!-- MENU -->
<div class="menu">
    <button onclick="showPage('home')">Home</button>
    <button onclick="showPage('login')" id="loginBtn">Login</button>
    <button onclick="showPage('register')" id="registerBtn">Register</button>
    <button onclick="showPage('dashboard')" id="dashboardBtn" style="display:none;">Dashboard</button>
    <a href="notice br.html" id="noticesLink" style="display:none;">Notices</a>
    <a href="fees.html" id="feesLink" style="display:none;">Fees</a>
    <button onclick="showPage('departments')" id="departmentsBtn" style="display:none;">Departments</button>
    <a href="t bio .html" id="teachersLink" style="display:none;">Teachers</a>
    <button onclick="showPage('scholarship')" id="scholarshipBtn" style="display:none;">Scholarship</button>
    <button onclick="showPage('chatbot')" id="chatbotBtn" style="display:none;">AI Chatbot</button>
    <button onclick="logout()" id="logoutBtn" style="display:none;">Logout</button>
</div>

<!-- ⭐⭐ HOME PAGE ⭐⭐ -->
<div class="page active" id="home">
    <div class="home-hero">
        <img src="image.png" alt="University Logo" class="hero-logo">
        <div class="hero-title">Student Portal (GCUH)</div>
        <div class="hero-sub">Modern · Smart · Fast — Powered by AI</div>

        <div class="hero-buttons">
            <button class="btn-login-home" onclick="showPage('login')">Login</button>
            <button class="btn-register-home" onclick="showPage('register')">Register</button>
        </div>
    </div>

    <div class="features">
        <div class="features-title">Portal Features</div>

        <div class="feature-grid">
            <div class="feature-card"><div class="feature-icon">👤</div><div class="feature-name">Student Dashboard</div></div>
            <div class="feature-card"><div class="feature-icon">📢</div><div class="feature-name">AI Notice Summary</div></div>
            <div class="feature-card"><div class="feature-icon">💳</div><div class="feature-name">Fees Challan</div></div>
            <div class="feature-card"><div class="feature-icon">🏫</div><div class="feature-name">Departments</div></div>
            <div class="feature-card"><div class="feature-icon">👨‍🏫</div><div class="feature-name">Teachers Info</div></div>
            <div class="feature-card"><div class="feature-icon">🎓</div><div class="feature-name">Scholarships</div></div>
            <div class="feature-card"><div class="feature-icon">🤖</div><div class="feature-name">AI Chatbot</div></div>
        </div>
    </div>

    <div class="about-section">
        <h3>About The Portal</h3>
        <p>
            This university portal is built using advanced technologies like Python, Flask,
            MySQL, and Artificial Intelligence. Students can access dashboards, results,
            notices, challans, scholarships, and an AI-based chatbot for help.
        </p>
    </div>
</div>

<!-- ⭐ ADVANCED LOGIN PAGE ⭐ -->
<div class="page" id="login">
    <div class="login-bg">
        <div class="login-card">
            <img src="image.png" alt="University Logo" class="login-logo">
            <h2>Student Login</h2>
            <input id="login_email" type="email" placeholder="Enter Email">
            <input id="login_pass" type="password" placeholder="Enter Password">

            <button onclick="login()">Login</button>

            <p>Don't have an account?
                <a onclick="showPage('register')">Create Account</a>
            </p>
        </div>
    </div>
</div>

<!-- REGISTER -->
<div class="page" id="register">
    <div class="form-box">
        <img src="image.png" alt="University Logo" class="register-logo">
        <h3>Create Account</h3>
        <input id="reg_name" type="text" placeholder="Full Name">
        <input id="reg_email" type="email" placeholder="Email">
        <input id="reg_pass" type="password" placeholder="Password">
        <button onclick="register()">Register</button>
    </div>
</div>

<!-- DASHBOARD -->
<div class="page" id="dashboard">
    <img src="image.png" alt="University Logo" class="dashboard-logo">
    <h2>Your Profile</h2>
    <div id="profile"></div>
    <br>
    <button onclick="downloadIDCard()">Download Marksheet</button>
    <br><br>
    <a href="id card.html" class="btn-id-card">View ID Card</a>
</div>

<!-- PAGES -->
<div class="page" id="notices"><h2>Latest Notices</h2><div id="notice-list"></div></div>
<div class="page" id="fees"><h2>Fees Challan</h2></div>
<div class="page" id="marksheet"><h2>Marksheet</h2></div>
<!-- ADVANCED DEPARTMENTS ACCORDION MENU -->
<div class="page" id="departments">
    <h2>Departments</h2>

    <input type="text" id="deptSearch" placeholder="Search Department (e.g. Computer Science)"
           onkeyup="filterDepartments()" class="dept-search">

    <div id="dept-accordion"></div>
</div>
<div class="page" id="teachers"><h2>Teachers Page</h2></div>
<div class="page" id="scholarship"><h2>Scholarship Programs</h2></div>

<!-- CHATBOT -->
<div class="page" id="chatbot">
    <h2>AI Chatbot</h2>
    <div id="chat-area"></div>
    <input id="chat_input" type="text" placeholder="Ask something..." style="width:80%">
    <button onclick="askBot()">Send</button>
</div>

<!-- JS FILE -->
<script src="app.js"></script>

</body>
</html>
