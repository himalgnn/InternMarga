// Form Validation

function emailValid() {
    let email = document.getElementById("email");
    let emailError = document.getElementById("emailError");
    let emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
    if (email.value.match(emailPattern)) {
        emailError.innerHTML = "";
        email.style = "border: 1px solid #ccc";
        return true;
    } else {
        emailError.style.display = "block";
        email.style = "border: 1px solid red";
        emailError.innerHTML = "Invalid email address";
        return false;
    }
}

function passwordValid() {
    let password = document.getElementById("password");
    let passwordError = document.getElementById("passwordError");
    let passwordPattern = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/;
    if (password.value.match(passwordPattern)) {
        passwordError.innerHTML = "";
        password.style = "border: 1px solid #ccc";
        return true;
    } else {
        passwordError.style.display = "block";
        password.style = "border: 1px solid red";
        passwordError.innerHTML = "Password must contain at least 8 characters, including uppercase, lowercase letters and numbers";
        return false;
    }
}

function confirmPasswordValid() {
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm-password");
    let confirmPasswordError = document.getElementById("confirmPasswordError");
    if (password === confirmPassword.value) {
        confirmPasswordError.innerHTML = "";
        confirmPassword.style = "border: 1px solid #ccc";
        console.log("Passwords match");

        return true;
    } else {
        confirmPasswordError.style.display = "block";
        confirmPasswordError.innerHTML = "Passwords do not match";
        confirmPassword.style = "border: 1px solid red";
        console.log("Passwords do not match");
        return false;
    }
}

function termsAndConditionsValid() {
    let termsAndConditions = document.getElementById("termsAndConditions");
    let termsAndConditionsError = document.getElementById("termsAndConditionsError");
    if (termsAndConditions.checked) {
        termsAndConditionsError.innerHTML = "";
        return true;
    } else {
        termsAndConditionsError.style.display = "block";
        termsAndConditionsError.innerHTML = "You must agree to the terms and conditions";
        return false;
    }
}
function isEmpty() {
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm-password").value;
    let termsAndConditions = document.getElementById("termsAndConditions");
    let isEmptyError = document.getElementById("isEmptyError");
    if (email === "" || password === "" || confirmPassword === "" || !termsAndConditions.checked) {
        isEmptyError.style.display = "block";
        isEmptyError.innerHTML = "All fields are required";

        return false;
    } else {

        isEmptyError.innerHTML = "";
        return true;
    }
}

function checkForm() {
    let isValid = true;  // Assume everything is valid initially

    // Run each validation, set isValid to false if any validation fails
    if (!emailValid()) {
        isValid = false;
    }
    if (!passwordValid()) {
        isValid = false;
    }
    if (!confirmPasswordValid()) {
        isValid = false;
    }
    if (!termsAndConditionsValid()) {
        isValid = false;
    }
    if (!isEmpty()) {
        isValid = false;
    }

    // Return false if any validation failed
    console.log("Validation check", isValid);
    return isValid;
}

function checkLoginForm() {
    let isValid = true;  // Assume everything is valid initially

    // Run each validation, set isValid to false if any validation fails
    if (!emailValid()) {
        isValid = false;
    }
    if (!passwordValid()) {
        isValid = false;
    }

    function userTypeCheck() {
        let userTypeIntern = document.getElementsByName('userType')[0].checked;
        let userTypeCompany = document.getElementsByName('userType')[1].checked;
        let userTypeError = document.getElementById('userTypeError');
        if (userTypeIntern || userTypeCompany) {
            userTypeError.innerHTML = "";
        } else {
            isValid = false;
            userTypeError.innerHTML = "Please select login user type!";
        }
    };


    return isValid;
}

// Navbar toggle
const navmenu_ul = document.getElementsByClassName("navmenu-ul")[0];
const loginBtn = document.getElementsByClassName("loginBtn")[0];
const logoutBtn = document.getElementsByClassName("logoutBtn")[0];
const registerDropdown = document.getElementsByClassName("registerDropdown")[0];
const navtoggle = document.getElementById("navtoggle");
const navtoggle2 = document.getElementById("closeToggle");

// Function to update UI based on screen size
function toggleMenu() {
    // const isSmallScreen = window.matchMedia("(max-width: 680px)").matches;
    const isLargeScreen = window.matchMedia("(min-width: 880px)").matches;

    if (isLargeScreen) {
        // Always visible on screens larger than 880px
        navmenu_ul.classList.remove("visible");
        navmenu_ul.style.opacity = "1";
        navmenu_ul.style.visibility = "visible";

    } else {
        // For screens smaller than 880px toggle menu based on current state
        navmenu_ul.classList.toggle("visible");
        loginBtn.classList.toggle("visible");
        logoutBtn.classList.toggle("visible");
        if (registerDropdown) {
            registerDropdown.classList.toggle("visible");
        }

        document.addEventListener('click', function (event) {
            // If click is outside menu and toggle button, hide the menu
            if (!navmenu_ul.contains(event.target) && !navtoggle.contains(event.target) && !registerDropdown.contains(event.target)) {
                navmenu_ul.classList.remove("visible");
                loginBtn.classList.remove("visible");
                registerDropdown.classList.remove("visible");
            }
        });
    }
}

// Add event listeners for toggle menu buttons
if(navtoggle){
    navtoggle.addEventListener("click", toggleMenu);
}
if(navtoggle2){
    navtoggle2.addEventListener("click", toggleMenu);
}

function toggleNotifications(){
    const notifications = document.getElementsByClassName("nav-notifications")[0];
    notifications.classList.toggle("visible");
    
    document.addEventListener('click', function (event) {
        const notificationsBtn = document.getElementById("nav-notification-btn");
        // If click is outside menu and toggle button, hide the menu
        if (!notifications.contains(event.target) && !notificationsBtn.contains(event.target)) {
            notifications.classList.remove("visible");
        }
    });
}
function toggleProfile(){
    const profile = document.getElementsByClassName("nav-profile-dropdown")[0];
    profile.classList.toggle("visible");
    
    document.addEventListener('click', function (event) {
        const profileBtn = document.getElementById("nav-profile");
        // If click is outside menu and toggle button, hide the menu
        if (!profile.contains(event.target) && !profileBtn.contains(event.target)) {
            profile.classList.remove("visible");
        }
    });
}

//For Registration Dropdown
// RegisterBtn Toggle
function toggleRegister() {
    const dropdown = document.getElementsByClassName("dropdown-content")[0];
    dropdown.classList.toggle("visible"); // Toggle visibility of dropdown

    // Close dropdown if clicked outside
    document.addEventListener('click', function (event) {
        const registerBtn = document.getElementsByClassName("registerBtn")[0];

        // If click is outside dropdown and register button, hide the dropdown
        if (!dropdown.contains(event.target) && !registerBtn.contains(event.target)) {
            dropdown.classList.remove("visible");
        }
    });
}



//SHow/hide password in input field
function togglePassword(which) {
    let passwordField;
    let iconUse;
    if (which === 1) {
        passwordField = document.getElementsByName("password")[0];
        iconUse = document.querySelector("#toggleIcon1 use");
    } else {
        passwordField = document.getElementsByName("confirm-password")[0];
        iconUse = document.querySelector("#toggleIcon2 use");
    }

    if (passwordField.type === "password") {
        passwordField.type = "text";
        iconUse.setAttribute("xlink:href", "#icon-passwordShow");
    } else {
        passwordField.type = "password";
        iconUse.setAttribute("xlink:href", "#icon-passwordHide");
    }
}


function toggleDashNav(closed=false){
    const dashNav = document.getElementsByClassName("dlabnav")[0];
    const brandlogo = document.getElementsByClassName("image-brand")[0];
    const content_body = document.getElementsByClassName("content-body")[0];
    const nav_control = document.getElementsByClassName("nav-control")[0];
    const header = document.getElementsByClassName("header")[0];
    const hamburger = document.getElementsByClassName("hamburger")[0];
    const isLargeScreen = window.matchMedia("(min-width: 1100px)").matches;
    const nav_header = document.getElementsByClassName("nav-header")[0];
    if(closed){
        // dashNav.classList.add("none");
        dashNav.classList.add("slide-out");
        brandlogo.src = "/internmarga/assets/img/internmarga-logo-small.png";
        content_body.classList.add("ml-0");
        nav_control.style.right = '';
        nav_control.classList.add("rightleftfix");
        header.classList.add("pl-5");
        nav_header.classList.add("w-6");

    }else{
        // dashNav.classList.toggle("none");
        dashNav.classList.toggle("slide-out");
        // dashNav.classList.toggle("slide-in");

        nav_header.classList.remove("w-6");
        if(brandlogo.src.includes('logo.png') || !isLargeScreen){
            brandlogo.src = "/internmarga/assets/img/internmarga-logo-small.png";
            brandlogo.style="width: 48px; height: 48px;";
        }else{
            brandlogo.src = "/internmarga/assets/img/logo.png";
            brandlogo.style="width: 216px; height: 43.2px;";
        }
        content_body.classList.toggle("ml-0");
        if (nav_control.style.right == '-4rem' || !isLargeScreen) {
            // Reset the right property (remove it)
            nav_control.style.right = '';
        }else{
            nav_control.style.right = '-4rem';
        }

        if(!isLargeScreen){
            nav_control.classList.add("rightleftfix");
            header.classList.add("pl-5");
            hamburger.classList.toggle("is-active");
        }else{
            nav_control.classList.toggle("rightleftfix");
            
            header.classList.toggle("pl-5");
        
            hamburger.classList.toggle("is-active");

        }

    }
    
    
    
    
}

if(document.getElementsByClassName("dlabnav")[0]){
    const isLargeScreen = window.matchMedia("(min-width: 1100px)").matches;
    if(!isLargeScreen){
        toggleDashNav(true);
    }
    window.addEventListener("resize", function(){
        if(window.innerWidth < 1100){
            toggleDashNav(true);
        }
    });

}