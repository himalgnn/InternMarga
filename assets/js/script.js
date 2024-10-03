// Form Validation

function emailValid(){
    let email = document.getElementById("email");
    let emailError = document.getElementById("emailError");
    let emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
    if(email.value.match(emailPattern)){
        emailError.innerHTML = "";
        email.style="border: 1px solid #ccc";
        return true;
    }else{
        emailError.style.display="block";
        email.style="border: 1px solid red";
        emailError.innerHTML = "Invalid email address";
        return false;
    }
}

function passwordValid(){
    let password = document.getElementById("password");
    let passwordError = document.getElementById("passwordError");
    let passwordPattern = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/;
    if(password.value.match(passwordPattern)){
        passwordError.innerHTML = "";
        password.style="border: 1px solid #ccc";
        return true;
    }else{
        passwordError.style.display="block";
        password.style="border: 1px solid red";
        passwordError.innerHTML = "Password must contain at least 8 characters, including uppercase, lowercase letters and numbers";
        return false;
    }
}

function confirmPasswordValid(){
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm-password");
    let confirmPasswordError = document.getElementById("confirmPasswordError");
    if(password === confirmPassword.value){
        confirmPasswordError.innerHTML = "";
        confirmPassword.style="border: 1px solid #ccc";
        console.log("Passwords match");

        return true;
    } else{
        confirmPasswordError.style.display="block";
        confirmPasswordError.innerHTML = "Passwords do not match";
        confirmPassword.style="border: 1px solid red";
        console.log("Passwords do not match");
        return false;
    }
}

function termsAndConditionsValid(){
    let termsAndConditions = document.getElementById("termsAndConditions");
    let termsAndConditionsError = document.getElementById("termsAndConditionsError");
    if(termsAndConditions.checked){
        termsAndConditionsError.innerHTML = "";
        return true;
    }else{
        termsAndConditionsError.style.display="block";
        termsAndConditionsError.innerHTML = "You must agree to the terms and conditions";
        return false;
    }
}
function isEmpty(){
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm-password").value;
    let termsAndConditions = document.getElementById("termsAndConditions");
    let isEmptyError = document.getElementById("isEmptyError");
    if(email === "" || password === "" || confirmPassword === "" || !termsAndConditions.checked){
        isEmptyError.style.display="block";
        isEmptyError.innerHTML = "All fields are required";

        return false;
    }else{
        
        isEmptyError.innerHTML = "";
        return true;
    }
}

function checkForm(){
    let isValid = true;  // Assume everything is valid initially
    
    // Run each validation, set isValid to false if any validation fails
    if(!emailValid()){
        isValid = false;
    } 
    if(!passwordValid()){
        isValid = false;
    } 
    if(!confirmPasswordValid()){
        isValid = false;
    }
    if(!termsAndConditionsValid()){
        isValid = false;
    }
    if(!isEmpty()){
        isValid = false;
    }
    
    // Return false if any validation failed
    console.log("Validation check",isValid);
    return isValid;
}

function checkLoginForm(){
    let isValid = true;  // Assume everything is valid initially
    
    // Run each validation, set isValid to false if any validation fails
    if(!emailValid()){
        isValid = false;
    } 
    if(!passwordValid()){
        isValid = false;
    } 

    function userTypeCheck(){
        let userTypeIntern = document.getElementsByName('userType')[0].checked;
        let userTypeCompany = document.getElementsByName('userType')[1].checked;
        let userTypeError = document.getElementById('userTypeError');
        if(userTypeIntern || userTypeCompany){
            userTypeError.innerHTML = "";
        }else{
            isValid = false;
            userTypeError.innerHTML = "Please select login user type!";
        }
    };


    return isValid;
}

// Navbar toggle
const navmenu_ul = document.getElementsByClassName("navmenu-ul")[0];
const loginBtn = document.getElementsByClassName("loginBtn")[0];
const registerDropdown = document.getElementsByClassName("registerDropdown")[0];
const navtoggle = document.getElementsByClassName("navtoggle")[0];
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
        if(registerDropdown){
            registerDropdown.classList.toggle("visible");
        }

        document.addEventListener('click', function(event) {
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
navtoggle.addEventListener("click", toggleMenu);
navtoggle2.addEventListener("click", toggleMenu);


//For Registration Dropdown
// RegisterBtn Toggle
function toggleRegister() {
    const dropdown = document.getElementsByClassName("dropdown-content")[0];
    dropdown.classList.toggle("visible"); // Toggle visibility of dropdown

    // Close dropdown if clicked outside
    document.addEventListener('click', function(event) {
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
    if(which === 1){
        passwordField = document.getElementsByName("password")[0];
        iconUse = document.querySelector("#toggleIcon1 use");
    }else{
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
