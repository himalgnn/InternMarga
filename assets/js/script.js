// Form Validation

function emailValid(){
    let email = document.getElementById("email").value;
    let emailError = document.getElementById("emailError");
    let emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
    if(email.match(emailPattern)){
        emailError.innerHTML = "";
        return true;
    }else{
        emailError.innerHTML = "Invalid email address";
        return false;
    }
}

function passwordValid(){
    let password = document.getElementById("password").value;
    let passwordError = document.getElementById("passwordError");
    let passwordPattern = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/;
    if(password.match(passwordPattern)){
        passwordError.innerHTML = "";
        return true;
    }else{
        passwordError.innerHTML = "Password must contain at least 8 characters, including uppercase, lowercase letters and numbers";
        return false;
    }
}

function confirmPasswordValid(){
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm-password").value;
    let confirmPasswordError = document.getElementById("confirmPasswordError");
    if(password === confirmPassword){
        confirmPasswordError.innerHTML = "";
        console.log("Passwords match");
        return true;
    } else{
        confirmPasswordError.innerHTML = "Passwords do not match";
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

    (function userTypeCheck(){
        let userTypeIntern = document.getElementsByName('userType')[0].checked;
        let userTypeCompany = document.getElementsByName('userType')[1].checked;
        let userTypeError = document.getElementById('userTypeError');
        if(userTypeIntern || userTypeCompany){
            userTypeError.innerHTML = "";
        }else{
            isValid = false;
            userTypeError.innerHTML = "Please select login user type!";
        }
    })();


    return isValid;
}

// Navbar toggle
// Navbar toggle
const navmenu_ul = document.getElementsByClassName("navmenu-ul")[0];
const loginBtn = document.getElementsByClassName("loginBtn")[0];
const registerDropdown = document.getElementsByClassName("registerDropdown")[0];
const navtoggle = document.getElementsByClassName("navtoggle")[0];
const navtoggle2 = document.getElementById("closeToggle");

// Function to update UI based on screen size
function toggleMenu() {
    const isSmallScreen = window.matchMedia("(max-width: 680px)").matches;
    const isLargeScreen = window.matchMedia("(min-width: 880px)").matches;

    if (isLargeScreen) {
        // Always visible on screens larger than 880px
        navmenu_ul.classList.remove("visible");
        navmenu_ul.style.opacity = "1";
        navmenu_ul.style.visibility = "visible";
        loginBtn.style.display = "inline-block";
        registerDropdown.style.display = "inline-block";
    } else if (isSmallScreen) {
        // On screens smaller than 680px, toggle elements
        if (navmenu_ul.classList.contains("visible")) {
            navmenu_ul.classList.remove("visible");
            loginBtn.style.display = "none";
            registerDropdown.style.display = "none";
        } else {
            navmenu_ul.classList.add("visible");
            loginBtn.style.display = "inline-block";
            registerDropdown.style.display = "inline-block";
        }
    } else {
        // Screens between 680px and 880px, toggle menu based on current state
        if (navmenu_ul.classList.contains("visible")) {
            navmenu_ul.classList.remove("visible");
        } else {
            navmenu_ul.classList.add("visible");
        }
        loginBtn.style.display = "inline-block";
        registerDropdown.style.display = "inline-block";
    }
}

// Add event listeners for toggle buttons
navtoggle.addEventListener("click", toggleMenu);
navtoggle2.addEventListener("click", toggleMenu);
