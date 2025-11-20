const API = "http://localhost/uni_portal/api";

function showPage(id) {
    document.querySelectorAll(".page").forEach(p => p.classList.remove("active"));
    document.getElementById(id).classList.add("active");
}

/* REGISTER */
function register() {
    let data = {
        full_name: document.getElementById("reg_name").value,
        email: document.getElementById("reg_email").value,
        password: document.getElementById("reg_pass").value
    };

    fetch(API + "/register.php", {
        method: "POST",
        headers: {"Content-Type":"application/json"},
        body: JSON.stringify(data)
    })
    .then(r => r.json().then(res => ({ok: r.ok, status: r.status, body: res})))
    .then(({ok, body}) => {
        if (ok) {
            alert("Account Created!");
            showPage('login');
        } else {
            alert(body.error || "Registration failed");
        }
    })
    .catch(err => {
        alert("Network error: " + err.message);
    });
}

/* LOGIN */
function login() {
    let data = {
        email: document.getElementById("login_email").value,
        password: document.getElementById("login_pass").value
    };

    fetch(API + "/login.php", {
        method: "POST",
        headers: {"Content-Type":"application/json"},
        body: JSON.stringify(data)
    })
    .then(r => r.json().then(res => ({ok: r.ok, status: r.status, body: res})))
    .then(({ok, body}) => {
        if (ok && body.access_token) {
            localStorage.setItem("token", body.access_token);
            alert("Login Successful!");
            showPage('dashboard');
            loadProfile();
            updateMenu(true);
        } else {
            alert(body.error || "Invalid Login");
        }
    })
    .catch(err => {
        alert("Network error: " + err.message);
    });
}

/* PROFILE */
function loadProfile() {
    fetch(API + "/me.php")
    .then(r => r.json())
    .then(res => {
        let s = res.student;
        document.getElementById("profile").innerHTML = `
            <p><b>Name:</b> ${s.full_name}</p>
            <p><b>Email:</b> ${s.email}</p>
            <p><b>Department:</b> ${s.department || "N/A"}</p>
            <p><b>Roll No:</b> ${s.roll_no || "N/A"}</p>
        `;
    })
    .catch(err => {
        alert("Error loading profile: " + err.message);
    });
}

/* ID CARD */
function downloadIDCard() {
    fetch(API + "/idcard.php")
    .then(r => r.blob())
    .then(blob => {
        let url = URL.createObjectURL(blob);
        let a = document.createElement("a");
        a.href = url;
        a.download = "idcard.pdf";
        a.click();
    });
}

/* CHATBOT */
function askBot() {
    let q = document.getElementById("chat_input").value;

    fetch(API + "/chat.php", {
        method: "POST",
        headers: {"Content-Type":"application/json"},
        body: JSON.stringify({question: q})
    })
    .then(r => r.json())
    .then(res => {
        document.getElementById("chat-area").innerHTML +=
            `<p><b>You:</b> ${q}</p><p><b>Bot:</b> ${res.answer}</p>`;
        document.getElementById("chat_input").value = "";
    });
}

/* LOAD NOTICES */
function loadNotices() {
    fetch(API + "/notices.php")
    .then(r => r.json())
    .then(res => {
        let html = "";
        res.notices.forEach(n => {
            html += `<div class="notice"><h3>${n.title}</h3><p>${n.content}</p></div>`;
        });
        document.getElementById("notice-list").innerHTML = html;
    });
}

/* LOAD DEPARTMENTS */
let departmentsData = [];
function loadDepartments() {
    fetch(API + "/departments.php")
    .then(r => r.json())
    .then(res => {
        departmentsData = res.departments;
        buildAccordion();
    });
}

/* BUILD ACCORDION */
function buildAccordion() {
    let container = document.getElementById("dept-accordion");
    container.innerHTML = "";

    departmentsData.forEach(dept => {
        let item = `
            <div class="accordion-item">
                <div class="accordion-header" onclick="toggleAccordion('${dept.id}')">
                    ${dept.name}
                </div>
                <div class="accordion-content" id="content-${dept.id}">
                    <p>${dept.description}</p>
                    <h3>Teachers</h3>
                    <div id="teachers-${dept.id}"></div>
                </div>
            </div>
        `;
        container.innerHTML += item;
        loadTeachersForDept(dept.id);
    });
}

/* LOAD TEACHERS FOR DEPT */
function loadTeachersForDept(deptId) {
    fetch(API + "/teachers.php?department_id=" + deptId)
    .then(r => r.json())
    .then(res => {
        let html = "";
        res.teachers.forEach(t => {
            html += `<div class="teacher-card"><div class="teacher-name">${t.name}</div><div>${t.email}</div><div><b>Subjects:</b> ${t.subjects}</div></div>`;
        });
        document.getElementById("teachers-" + deptId).innerHTML = html;
    });
}

/* TOGGLE ACCORDION */
function toggleAccordion(id) {
    let content = document.getElementById("content-" + id);
    content.style.display = content.style.display === "block" ? "none" : "block";
}

/* FILTER SEARCH */
function filterDepartments() {
    let input = document.getElementById("deptSearch").value.toLowerCase();
    let container = document.getElementById("dept-accordion");
    container.innerHTML = "";

    departmentsData.forEach(dept => {
        if (dept.name.toLowerCase().includes(input)) {
            let item = `
                <div class="accordion-item">
                    <div class="accordion-header" onclick="toggleAccordion('${dept.id}')">
                        ${dept.name}
                    </div>
                    <div class="accordion-content" id="content-${dept.id}">
                        <p>${dept.description}</p>
                        <h3>Teachers</h3>
                        <div id="teachers-${dept.id}"></div>
                    </div>
                </div>
            `;
            container.innerHTML += item;
            loadTeachersForDept(dept.id);
        }
    });
}

/* LOAD FEES */
function loadFees() {
    fetch(API + "/fees.php")
    .then(r => r.json())
    .then(res => {
        let html = "<h3>Your Fees</h3>";
        res.fees.forEach(f => {
            html += `<div class="fee-item"><p>Amount: ${f.amount}</p><p>Due: ${f.due_date}</p><p>Status: ${f.status}</p></div>`;
        });
        document.getElementById("fees").innerHTML = html;
    });
}

/* LOAD SCHOLARSHIPS */
function loadScholarships() {
    fetch(API + "/scholarships.php")
    .then(r => r.json())
    .then(res => {
        let html = "<h3>Scholarships</h3>";
        res.scholarships.forEach(s => {
            html += `<div class="scholarship-item"><h4>${s.name}</h4><p>${s.description}</p><p>Eligibility: ${s.eligibility}</p><p>Deadline: ${s.deadline}</p></div>`;
        });
        document.getElementById("scholarship").innerHTML = html;
    });
}

/* LOGOUT */
function logout() {
    fetch("logout.php")
    .then(() => {
        alert("Logged out successfully!");
        showPage('home');
        updateMenu(false);
    });
}

/* UPDATE MENU BASED ON LOGIN STATUS */
function updateMenu(loggedIn) {
    document.getElementById("loginBtn").style.display = loggedIn ? "none" : "inline-block";
    document.getElementById("registerBtn").style.display = loggedIn ? "none" : "inline-block";
    document.getElementById("dashboardBtn").style.display = loggedIn ? "inline-block" : "none";
    document.getElementById("logoutBtn").style.display = loggedIn ? "inline-block" : "none";
}

/* CHECK LOGIN ON LOAD */
function checkLoginStatus() {
    fetch(API + "/check_session.php")
    .then(r => r.json())
    .then(res => {
        if (res.logged_in) {
            updateMenu(true);
            if (window.location.hash === "#dashboard") {
                showPage('dashboard');
                loadProfile();
            }
        } else {
            updateMenu(false);
        }
    });
}

/* ON LOAD */
window.onload = function() {
    checkLoginStatus();
    loadNotices();
    loadDepartments();
    loadFees();
    loadScholarships();
};
