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
    if (email === "" || password === "" || confirmPassword === "") {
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
    // if (!termsAndConditionsValid()) {
    //     isValid = false;
    // }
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
if (navtoggle) {
    navtoggle.addEventListener("click", toggleMenu);
}
if (navtoggle2) {
    navtoggle2.addEventListener("click", toggleMenu);
}

function toggleNotifications() {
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
function toggleProfile() {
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


function toggleDashNav(closed = false) {
    const dashNav = document.getElementsByClassName("dlabnav")[0];
    const brandlogo = document.getElementsByClassName("image-brand")[0];
    const content_body = document.getElementsByClassName("content-body")[0];
    const nav_control = document.getElementsByClassName("nav-control")[0];
    const header = document.getElementsByClassName("header")[0];
    const hamburger = document.getElementsByClassName("hamburger")[0];
    const isLargeScreen = window.matchMedia("(min-width: 1100px)").matches;
    const nav_header = document.getElementsByClassName("nav-header")[0];
    if (closed) {
        // dashNav.classList.add("none");
        dashNav.classList.add("slide-out");
        brandlogo.src = "/internmarga/assets/img/internmarga-logo-small.png";
        content_body.classList.add("ml-0");
        nav_control.style.right = '';
        nav_control.classList.add("rightleftfix");
        header.classList.add("pl-5");
        nav_header.classList.add("w-6");

    } else {
        // dashNav.classList.toggle("none");
        dashNav.classList.toggle("slide-out");
        // dashNav.classList.toggle("slide-in");

        nav_header.classList.remove("w-6");
        if (brandlogo.src.includes('logo.png') || !isLargeScreen) {
            brandlogo.src = "/internmarga/assets/img/internmarga-logo-small.png";
            brandlogo.style = "width: 48px; height: 48px;";
        } else {
            brandlogo.src = "/internmarga/assets/img/logo.png";
            brandlogo.style = "width: 216px; height: 43.2px;";
        }
        content_body.classList.toggle("ml-0");
        if (nav_control.style.right == '-4rem' || !isLargeScreen) {
            // Reset the right property (remove it)
            nav_control.style.right = '';
        } else {
            nav_control.style.right = '-4rem';
        }

        if (!isLargeScreen) {
            nav_control.classList.add("rightleftfix");
            header.classList.add("pl-5");
            hamburger.classList.toggle("is-active");
        } else {
            nav_control.classList.toggle("rightleftfix");

            header.classList.toggle("pl-5");

            hamburger.classList.toggle("is-active");

        }

    }




}

if (document.getElementsByClassName("dlabnav")[0]) {
    const isLargeScreen = window.matchMedia("(min-width: 1100px)").matches;
    if (!isLargeScreen) {
        toggleDashNav(true);
    }
    window.addEventListener("resize", function () {
        if (window.innerWidth < 1100) {
            toggleDashNav(true);
        }
    });

}

document.addEventListener('DOMContentLoaded', function () {

    document.addEventListener('click', function(event) {
    const buttons = event.target.closest('.update-status');
    if (!buttons) {
        return;
    }

    if(buttons){
            event.preventDefault();

            const userId = buttons.getAttribute('data-id');
            const status = buttons.getAttribute('data-status');

            // Perform AJAX request
            fetch('/internmarga/api/update_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: userId, status: status }),
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // alert('Status updated successfully!');

                        // Update the status in the DOM
                        const statusElement = document.getElementById(`status-${userId}`);
                        if (statusElement) {
                            const colorClass =
                                status === 'pending'
                                    ? 'bg-gray-500'
                                    : status === 'active'
                                        ? 'bg-green-500'
                                        : 'bg-red-500';
                            const newHTML = `
                                <div class="h-2.5 w-2.5 rounded-full ${colorClass} me-2"></div>
                                <span class="capitalize">${status}</span>
                            `;
                            statusElement.innerHTML = newHTML;
                        }

                        // Show or hide "Approve" button dynamically
                        const approveButton = document.getElementById(`approve-btn-${userId}`);
                        if (approveButton) {
                            if (status === 'active') {
                                approveButton.style.display = 'none';
                            } else {
                                approveButton.style.display = 'inline-block';
                            }
                        }
                        // Show or hide "Reject" button dynamically
                        const rejectButton = document.getElementById(`reject-btn-${userId}`);
                        if (rejectButton) {
                            if (status === 'suspended') {
                                rejectButton.style.display = 'none';
                            } else {
                                rejectButton.style.display = 'inline-block';
                            }
                        }
                    } else {
                        alert('Failed to update status: ' + data.error);
                    }
                })
                .catch(error => console.error('Error:', error));
            }
    });


    document.addEventListener('click', function(event) {
    // For company modal
    const viewButtons = event.target.closest('.view-details');
    if (!viewButtons) {
        return;
    }

    // Fetch and display company details
    if(viewButtons){
            event.preventDefault();

            const companyId = viewButtons.getAttribute('data-id');

            // AJAX request to fetch company details
            fetch('/internmarga/api/fetch_company_details.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ company_id: companyId }),
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log("Modal data", data);

                        let companyModal = document.createElement('div');
                        companyModal.setAttribute('id', 'company-modal');
                        companyModal.classList.add(
                            'fixed', 'inset-0', 'z-50', 'flex', 'justify-center', 'items-center', 'flex-col', 'md:flex-col', 'sm:flex-col', 'lg:flex-row', 'xl:flex-row', '2xl:flex-row', 'bg-black', 'bg-black/50', 'transition-opacity', 'opacity-0'
                        );


                        companyModal.innerHTML =
                            `
                        

                          <!-- component -->

        <div class="flex flex-col justify-center items-center h-[100vh]">
        <button style="-webkit-text-stroke: 1px white;text-stroke: 1px white;" class="cursor-pointer absolute z-10 top-0 md:top-0 lg:top-14 xl:top-14 2xl:top-14 right-0 text-5xl sm:text-8xl md:text-8xl lg:text-8xl xl:text-8xl 2xl:text-8xl lg:right-32 xl:right-32 2xl:right-32  text-black hover:text-gray-800" id="close-modal">
                                    &times;
                                </button>
            <div class="relative flex flex-col items-center rounded-[20px] w-[400px] mx-auto p-4 bg-gray-100 bg-clip-border shadow-3xl shadow-shadow-500 dark:!bg-navy-800 dark:!shadow-none">
                <div class="relative flex h-32 w-full justify-center rounded-xl bg-cover" >
                    <img src='/internmarga/assets/img/profile-banner-dashboard.png' class="absolute flex h-32 w-full justify-center rounded-xl bg-cover"> 
                    <div class="absolute -bottom-12 flex h-[87px] w-[87px] items-center justify-center rounded-full border-[4px] border-white bg-pink-200 dark:!border-navy-700">
                        <img class="h-full w-full rounded-full" src='${data.company.logo}' alt="${data.company.name}" />
                    </div>
                </div> 
                <div class="mt-16 flex flex-col items-center">
                    <h4 class="text-xl font-bold text-navy-700">
                    ${data.company.name ? data.company.name : 'Not Set'}
                    </h4>
                    

                </div> 
                <div class="mt-6 mb-3 flex gap-20 md:!gap-20 justify-between">
                    <div class="flex flex-col items-center justify-center">
                    <p class="text-2xl font-bold text-navy-700">${data.company.total_internships}</p>
                    <p class="text-sm font-normal text-gray-600">Internships Posted</p>
                    </div>
                    
                    
                </div>
            </div>  
           
        </div>
   

                        <!-- component -->

        <div class="flex flex-col justify-center items-center h-[100vh]">
            <div class="relative flex flex-col items-center rounded-[20px] w-[500px] md:w-[700px] lg:w-[700px] xl:w-[700px] 2xl:w-[700px] max-w-[95%] mx-auto bg-white bg-clip-border shadow-3xl shadow-shadow-500 dark:!bg-navy-800 dark:!shadow-none p-3">
                <div class="mt-2 mb-8 w-full">
                    <h4 class="px-2 text-xl font-bold text-gray-700">
                    Company Details
                    </h4>
                    <p class="mt-2 px-2 text-base text-gray-600">
                    ${data.company.description ? data.company.description : 'Not Set'}
                    </p>
                </div> 
                <div class="grid grid-cols-2 gap-4 px-2 w-full">
                    <div class="flex flex-col items-start justify-center rounded-2xl bg-white bg-clip-border px-3 py-4 shadow-3xl shadow-shadow-500 ">
                    <p class="text-sm text-gray-600">Phone Number</p>
                    <p class="text-base font-medium text-navy-700">
                        ${data.company.phone ? data.company.phone : 'Not Set'}
                    </p>
                    </div>

                    <div class="flex flex-col justify-center rounded-2xl bg-white bg-clip-border px-3 py-4 shadow-3xl shadow-shadow-500 ">
                    <p class="text-sm text-gray-600">Address</p>
                    <p class="text-base font-medium text-navy-700">
                        ${data.company.address ? data.company.address : 'Not Set'}
                    </p>
                    </div>

                    <div class="flex flex-col items-start justify-center rounded-2xl bg-white bg-clip-border px-3 py-4 shadow-3xl shadow-shadow-500 ">
                    <p class="text-sm text-gray-600">Email Address</p>
                    <p class="text-base font-medium text-navy-700">
                        ${data.company.email ? data.company.email : 'Not Set'}
                    </p>
                    </div>
                    <div class="flex flex-col items-start justify-center rounded-2xl bg-white bg-clip-border px-3 py-4 shadow-3xl shadow-shadow-500 ">
                    <p class="text-sm text-gray-600">CRN (Company Registration Number)</p>
                    <p class="text-base font-medium text-navy-700">
                        ${data.company.crn ? data.company.crn : 'Not Set'}
                    </p>
                    </div>

                    <div class="flex flex-col justify-center rounded-2xl bg-white bg-clip-border px-3 py-4 shadow-3xl shadow-shadow-500">
                    <p class="text-sm text-gray-600">Status</p>
                    <p class="text-base font-medium text-navy-700 capitalize">
                        ${data.company.status}
                    </p>
                    </div>

                    <div class="flex flex-col items-start justify-center rounded-2xl bg-white bg-clip-border px-3 py-4 shadow-3xl shadow-shadow-500">
                    <p class="text-sm text-gray-600">Website</p>
                    <p class="text-base font-medium text-navy-700">
                        <a target="_blank" class="text-blue-700" href="${data.company.website ? data.company.website : '#'}">${data.company.website ? data.company.website : ''}</a>
                    </p>
                    </div>

                </div>
            </div>  
            
        </div>   
                        `;

                        document.body.appendChild(companyModal);

                        // Show modal with animation
                        setTimeout(() => {
                            companyModal.classList.replace('opacity-0', 'opacity-100');
                            companyModal.classList.replace('scale-95', 'scale-100');
                        }, 50);

                        // Close modal
                        const closeModal = () => {
                            companyModal.classList.replace('opacity-100', 'opacity-0');
                            companyModal.classList.replace('scale-100', 'scale-95');
                            setTimeout(() => {
                                companyModal.remove();
                                document.removeEventListener('keydown', handleKeydown);

                            }, 300);
                        };

                        // Close modal when Esc is pressed
                        const handleKeydown = (event) => {
                            if (event.key === 'Escape') {
                                closeModal();
                            }
                        };
                        document.addEventListener('keydown', handleKeydown);

                        document.getElementById('close-modal').addEventListener('click', closeModal);
                        companyModal.addEventListener('click', (e) => {
                            if (e.target === companyModal) closeModal();
                        });
                    } else {
                        alert('Error fetching company details: ' + data.error);
                    }

                })
                .catch(error => console.error('Error:', error));
            }
    });



    // For intern modal - using event delegation
    document.addEventListener('click', function (event) {
        // For intern modal
        const iviewButtons = event.target.closest('.iview-details');
        if (!iviewButtons) {
            return;
        }

        // Fetch and display intern details
        if (iviewButtons) {
            event.preventDefault();

                const internId = iviewButtons.getAttribute('idata-id');

                // AJAX request to fetch intern details
                fetch('/internmarga/api/fetch_intern_details.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ intern_id: internId }),
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            console.log("iModal data", data);

                            let internModal = document.createElement('div');
                            internModal.setAttribute('id', 'company-modal');
                            internModal.classList.add(
                                'fixed', 'inset-0', 'z-50', 'flex', 'justify-center', 'items-center', 'flex-col', 'md:flex-col', 'sm:flex-col', 'lg:flex-row', 'xl:flex-row', '2xl:flex-row', 'bg-black', 'bg-black/50', 'transition-opacity', 'opacity-0'
                            );


                            internModal.innerHTML =
                                `
                        

                          <!-- component -->

                                <div class="flex flex-col justify-center items-center h-[100vh]">
                                <button style="-webkit-text-stroke: 1px white;text-stroke: 1px white;" class="cursor-pointer absolute z-10 top-0 md:top-0 lg:top-14 xl:top-14 2xl:top-14 right-0 text-5xl sm:text-8xl md:text-8xl lg:text-8xl xl:text-8xl 2xl:text-8xl lg:right-32 xl:right-32 2xl:right-32  text-black hover:text-gray-800" id="close-modal">
                                                            &times;
                                                        </button>
                                    <div class="relative flex flex-col items-center rounded-[20px] w-[400px] mx-auto p-4 bg-gray-100 bg-clip-border shadow-3xl shadow-shadow-500 dark:!bg-navy-800 dark:!shadow-none">
                                        <div class="relative flex h-32 w-full justify-center rounded-xl bg-cover" >
                                            <img src='/internmarga/assets/img/profile-banner-dashboard.png' class="absolute flex h-32 w-full justify-center rounded-xl bg-cover"> 
                                            <div class="absolute -bottom-12 flex h-[87px] w-[87px] items-center justify-center rounded-full border-[4px] border-white bg-pink-200 dark:!border-navy-700">
                                                <img class="h-full w-full rounded-full" src='${data.intern.profileImage}' alt="${data.intern.profileImage}" />
                                            </div>
                                        </div> 
                                        <div class="mt-16 flex flex-col items-center">
                                            <h4 class="text-xl font-bold text-navy-700">
                                            ${data.intern.iname ? data.intern.iname : 'Not Set'}
                                            </h4>
                                            

                                        </div> 
                                        <div class="mt-6 mb-3 flex gap-20 md:!gap-20 justify-between">
                                            <div class="flex flex-col items-center justify-center">
                                            <p class="text-2xl font-bold text-navy-700">${data.intern.total_applied_internships}</p>
                                            <p class="text-sm font-normal text-gray-600">Internships Applied</p>
                                            </div>
                                            
                                            
                                        </div>
                                    </div>  
                                
                                </div>
                        

                                                <!-- component -->

                                <div class="flex flex-col justify-center items-center h-[100vh]">
                                    <div class="relative flex flex-col items-center rounded-[20px] w-[500px] md:w-[700px] lg:w-[700px] xl:w-[700px] 2xl:w-[700px] max-w-[95%] mx-auto bg-white bg-clip-border shadow-3xl shadow-shadow-500 dark:!bg-navy-800 dark:!shadow-none p-3">
                                        <div class=" mb-2 w-full">
                                            
                                            <div id="educationDetailsCard" class="bg-white rounded-lg p-4">
                                                <!-- Education details will be displayed here -->
                                            </div>
                                        </div> 
                                        <div class="grid grid-cols-2 gap-4 px-2 w-full">
                                            <div class="flex flex-col items-start justify-center rounded-2xl bg-white bg-clip-border px-3 py-4 shadow-3xl shadow-shadow-500 ">
                                            <p class="text-sm text-gray-600">Phone Number</p>
                                            <p class="text-base font-medium text-navy-700">
                                                ${data.intern.phone ? data.intern.phone : 'Not Set'}
                                            </p>
                                            </div>

                                            <div class="flex flex-col justify-center rounded-2xl bg-white bg-clip-border px-3 py-4 shadow-3xl shadow-shadow-500 ">
                                            <p class="text-sm text-gray-600">Address</p>
                                            <p class="text-base font-medium text-navy-700">
                                                ${data.intern.address ? data.intern.address : 'Not Set'}
                                            </p>
                                            </div>

                                            <div class="flex flex-col items-start justify-center rounded-2xl bg-white bg-clip-border px-3 py-4 shadow-3xl shadow-shadow-500 ">
                                            <p class="text-sm text-gray-600">Email Address</p>
                                            <p class="text-base font-medium text-navy-700">
                                                ${data.intern.email ? data.intern.email : 'Not Set'}
                                            </p>
                                            </div>
                                            <div class="flex flex-col items-start justify-center rounded-2xl bg-white bg-clip-border px-3 py-4 shadow-3xl shadow-shadow-500 ">
                                            <p class="text-sm text-gray-600">Skills</p>
                                            <p id="skillsContainer" class="mt-2 text-base font-medium text-navy-700 flex flex-wrap gap-2">
                                                <!-- Skills will be inserted dynamically here -->
                                            </p>
                                            </div>

                                            <div class="flex flex-col justify-center rounded-2xl bg-white bg-clip-border px-3 py-4 shadow-3xl shadow-shadow-500">
                                            <p class="text-sm text-gray-600">Status</p>
                                            <p class="text-base font-medium text-navy-700 capitalize">
                                                ${data.intern.status}
                                            </p>
                                            </div>

                                            <div class="flex flex-col items-start justify-center rounded-2xl bg-white bg-clip-border px-3 py-4 shadow-3xl shadow-shadow-500">
                                            <p class="text-sm text-gray-600">Resume</p>
                                            <p class="text-base font-medium text-navy-700">
                                                <a target="_blank" class="text-blue-700" href="${data.intern.resume ? data.intern.resume : '#'}">View Resume</a>
                                            </p>
                                            </div>

                                        </div>
                                    </div>  
                                    
                                </div>   
                                                `;



                            document.body.appendChild(internModal);

                            displayEducationDetails(data.intern.education);
                            displaySkills(data.intern.skills);

                            function displayEducationDetails(educationData) {
                                const educationDetailsCard = document.getElementById('educationDetailsCard');

                                if (educationData && educationData !== 'Not Set') {
                                    try {
                                        // Parse JSON string
                                        const educationArray = JSON.parse(educationData);
                                        // Format and display the education details
                                        let formattedDetails = '<h3 class="text-lg font-semibold text-gray-800 mb-4">Education Details</h3>';

                                        educationArray.forEach((edu, index) => {
                                            formattedDetails += `
                                            <div class="bg-gray-50 p-4 rounded-lg mb-4 shadow-sm">
                                                <div class="font-semibold text-gray-800">Education ${index + 1}:</div>
                                                <div class="text-sm text-gray-600">
                                                    <p><strong>Institute:</strong> ${edu.institute}</p>
                                                    <p><strong>Degree:</strong> ${edu.degree}</p>
                                                    <p><strong>Year:</strong> ${edu.year}</p>
                                                </div>
                                            </div>
                                        `;
                                        });

                                        educationDetailsCard.innerHTML = formattedDetails;
                                    } catch (error) {
                                        educationDetailsCard.innerHTML = '<p class="text-red-500">Invalid data format</p>';
                                    }
                                } else {
                                    educationDetailsCard.innerHTML = '<p class="text-gray-500">No Education Details Set</p>';
                                }
                            }


                            function displaySkills(skillsString) {
                                const skillsContainer = document.getElementById("skillsContainer");

                                // Clear existing skills
                                skillsContainer.innerHTML = "";

                                if (!skillsString || skillsString.trim() === "") {
                                    skillsContainer.textContent = "Not Set";
                                    return;
                                }

                                // Split skills by comma, remove extra spaces, and filter out empty values
                                const skills = skillsString
                                    .split(",")
                                    .map(skill => skill.trim().replace(/\s+/g, ' ')) // Ensure only single spaces between words
                                    .filter(skill => skill !== "");

                                // Display each skill as a button-like element
                                skills.forEach(skill => {
                                    let skillElement = document.createElement("span");
                                    skillElement.textContent = skill;
                                    skillElement.className = "bg-red-500 text-white px-3 py-1 rounded-full text-sm shadow-md";
                                    skillsContainer.appendChild(skillElement);
                                });
                            }



                            // Show modal with animation
                            setTimeout(() => {
                                internModal.classList.replace('opacity-0', 'opacity-100');
                                internModal.classList.replace('scale-95', 'scale-100');
                            }, 50);

                            // Close modal
                            const closeModal = () => {
                                internModal.classList.replace('opacity-100', 'opacity-0');
                                internModal.classList.replace('scale-100', 'scale-95');
                                setTimeout(() => {
                                    internModal.remove();
                                    document.removeEventListener('keydown', handleKeydown);

                                }, 300);
                            };

                            // Close modal when Esc is pressed
                            const handleKeydown = (event) => {
                                if (event.key === 'Escape') {
                                    closeModal();
                                }
                            };
                            document.addEventListener('keydown', handleKeydown);

                            document.getElementById('close-modal').addEventListener('click', closeModal);
                            internModal.addEventListener('click', (e) => {
                                if (e.target === internModal) closeModal();
                            });
                        } else {
                            alert('Error fetching intern details: ' + data.error);
                        }

                    })
                    .catch(error => console.error('Error:', error));
            }
    });


    // For application buttons - using event delegation
    document.addEventListener('click', function(event) {
        //For internship details update status
        const applicationbuttons = event.target.closest('.update-application-status');
        if (!applicationbuttons) {
            return;
        }

        if(applicationbuttons)
                event.preventDefault();

                const internId = applicationbuttons.getAttribute("idata-id");
                const applicationId = applicationbuttons.getAttribute("data-id");
                const internshipId = applicationbuttons.getAttribute("internship-id");
                const status = applicationbuttons.getAttribute("data-status");

                // Check if the clicked button is for approving
                if (applicationbuttons.id.includes("approve-btn")) {
                    // Get today's date in YYYY-MM-DD format
                    const today = new Date().toISOString().split("T")[0];

                    // Create and show the modal
                    const modal = document.createElement("div");
                    modal.innerHTML = `
                            <div class="fixed inset-0 flex items-center justify-center bg-gray-600/50 z-[9999]">
                                <div class="bg-white p-6 rounded-lg shadow-lg">
                                    <h2 class="text-lg font-bold mb-4">Select Interview Date</h2>
                                    <input type="date" id="interview-date" class="border rounded p-2 w-full" min="${today}">
                                    <div class="flex justify-end mt-4">
                                        <button id="cancel-btn" class="cursor-pointer hover:bg-gray-500 bg-gray-400 text-white px-4 py-2 rounded mr-2">Cancel</button>
                                        <button id="submit-btn" class="cursor-pointer hover:bg-green-700 bg-green-600 text-white px-4 py-2 rounded">Submit</button>
                                    </div>
                                </div>
                            </div>
                        `;
                    document.body.appendChild(modal);

                    // Handle modal actions
                    document.getElementById("cancel-btn").addEventListener("click", function () {
                        modal.remove();
                    });

                    document.getElementById("submit-btn").addEventListener("click", function () {
                        const interviewDate = document.getElementById("interview-date").value;
                        if (!interviewDate) {
                            alert("Please select an interview date.");
                            return;
                        }

                        // Perform AJAX request
                        fetch("/internmarga/api/update_application_status.php", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                            },
                            body: JSON.stringify({
                                id: applicationId,
                                status: status,
                                intern_id: internId,
                                internship_id: internshipId,
                                interview_date: interviewDate, // Sending interview date
                            }),
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    alert("The selected intern is notified with the interview date!\nKindly respond to the intern if he/she contacts via call.");

                                    // Update status in DOM
                                    updateStatus(applicationId, 'Interview', interviewDate);

                                    // Hide approve button dynamically
                                    const approveButton = document.getElementById(`approve-btn-${applicationId}`);
                                    if (approveButton) approveButton.style.display = "none";

                                    // Hide reject button dynamically
                                    const rejectButton = document.getElementById(`reject-btn-${applicationId}`);
                                    if (rejectButton) rejectButton.style.display = "none";

                                } else {
                                    alert("Failed to update application status: " + data.error);
                                }
                                modal.remove(); // Close modal after submission
                            })
                            .catch(error => console.error("Error:", error));
                    });
                } else {
                    // If it's a reject button, update status directly without modal
                    fetch("/internmarga/api/update_application_status.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                        },
                        body: JSON.stringify({
                            id: applicationId,
                            status: status,
                            intern_id: internId,
                            internship_id: internshipId,
                        }),
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert("Status updated successfully!");

                                // Update the status in the DOM
                                updateStatus(applicationId, status);

                                // Show or hide buttons dynamically
                                const approveButton = document.getElementById(`approve-btn-${applicationId}`);
                                const rejectButton = document.getElementById(`reject-btn-${applicationId}`);
                                if (approveButton) {
                                    if (status === "Interview") {
                                        approveButton.style.display = "none";
                                    } else {
                                        approveButton.style.display = "inline-block";
                                    }
                                }


                                if (rejectButton) {
                                    if (status === "Not Selected") {
                                        rejectButton.style.display = "none";
                                    } else {
                                        rejectButton.style.display = "inline-block";
                                    }
                                }
                            } else {
                                alert("Failed to update application status: " + data.error);
                            }
                        })
                        .catch(error => console.error("Error:", error));
                }
            

    });


    document.addEventListener('click', function(event) {
    //For internship details update status
    const resultsButtons = event.target.closest('.update-results-status');
    if (!resultsButtons) {
        return;
    }

    if(resultsButtons){
            event.preventDefault();

            const internId = resultsButtons.getAttribute("idata-id");
            const applicationId = resultsButtons.getAttribute("data-id");
            const internshipId = resultsButtons.getAttribute("internship-id");
            const status = resultsButtons.getAttribute("data-status");
            const selectedDate = new Date().toISOString().split('T')[0];
            // Check if the clicked button is for approving
            if (resultsButtons.id.includes("approve-btn")) {

                // Perform AJAX request
                fetch("/internmarga/api/update_application_status.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({
                        id: applicationId,
                        status: status,
                        intern_id: internId,
                        internship_id: internshipId,
                        interview_date: selectedDate, // Sending selected date but the same interview_date receiver works in the api for inserting the selected date into remarks column
                    }),
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert("The intern is finally selected after the interview.");

                            // Update status in DOM
                            updateStatus(applicationId, status, selectedDate);

                            // Hide approve button dynamically
                            const approveButton = document.getElementById(`approve-btn-${applicationId}`);
                            if (approveButton) approveButton.style.display = "none";

                            // Hide reject button dynamically
                            const rejectButton = document.getElementById(`reject-btn-${applicationId}`);
                            if (rejectButton) rejectButton.style.display = "none";

                        } else {
                            alert("Failed to update application status: " + data.error);
                        }
                    })
                    .catch(error => console.error("Error:", error));
            } else {
                // If it's a reject button, update status directly without modal
                fetch("/internmarga/api/update_application_status.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({
                        id: applicationId,
                        status: status,
                        intern_id: internId,
                        internship_id: internshipId,
                    }),
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert("Application rejected successfully!");

                            // Update the status in the DOM
                            updateStatus(applicationId, status);

                            // Show or hide buttons dynamically
                            const approveButton = document.getElementById(`approve-btn-${applicationId}`);
                            const rejectButton = document.getElementById(`reject-btn-${applicationId}`);
                            if (approveButton) {
                                if (status === "Interview") {
                                    approveButton.style.display = "none";
                                } else {
                                    approveButton.style.display = "inline-block";
                                }
                            }


                            if (rejectButton) {
                                if (status === "Not Selected") {
                                    rejectButton.style.display = "none";
                                } else {
                                    rejectButton.style.display = "inline-block";
                                }
                            }
                        } else {
                            alert("Failed to update application status: " + data.error);
                        }
                    })
                    .catch(error => console.error("Error:", error));
            }
    }

    });

    // Function to update status in DOM
function updateStatus(applicationId, status, interview_date = null) {
    // Find the status element by re-querying the DOM to ensure we have the current version
    const statusElement = document.getElementById(`status-${applicationId}`);
    console.log(`Status: ${status}, interviewdate: ${interview_date}`);
    if (statusElement) {
        // Determine the appropriate color class based on status
        let colorClass = "bg-gray-500"; // Default
        if (status === "Pending") {
            colorClass = "bg-yellow-500";
        } else if (status === "Interview") {
            colorClass = "bg-purple-700";
        } else if (status === "Selected") {
            colorClass = "bg-green-500";
        } else if (status === "Not Selected") {
            colorClass = "bg-red-500";
        }
        
        // Update the status display based on status type
        if (status === 'Interview' && interview_date) {
            statusElement.innerHTML = `
                <div class="h-2.5 w-2.5 rounded-full ${colorClass} me-2"></div>
                <span class="capitalize">Interview (${interview_date})</span>
            `;
        } else if (status === 'Selected' && interview_date) {
            statusElement.innerHTML = `
                <div class="h-2.5 w-2.5 rounded-full ${colorClass} me-2"></div>
                <span class="capitalize">Selected (${interview_date})</span>
            `;
        } else {
            statusElement.innerHTML = `
                <div class="h-2.5 w-2.5 rounded-full ${colorClass} me-2"></div>
                <span class="capitalize">${status}</span>
            `;
        }
    } else {
        console.error(`Status element with ID "status-${applicationId}" not found`);
        
        // Option: Refresh the entire list if the element isn't found
        // This ensures the UI stays in sync with the backend
        refreshApplicationList(); // You would need to implement this function
    }
}

// After a successful status update:
function refreshApplicationList() {
    // Get current filter/sort settings
    const sortType = document.getElementById('sortType')?.value || 'newest';
    const statusType = document.getElementById('statusType')?.value || '';
    const internshipQuery = document.getElementById('internshipQuery')?.value || '';
    const companyId = document.getElementById('companyId')?.value; // Make sure this element exists
    
    // Fetch the updated list
    fetch('/internmarga/api/fetch_applications.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            sortType: sortType,
            statusType: statusType,
            internshipQuery: internshipQuery,
            companyId: companyId
        })
    })
    .then(response => response.text())
    .then(html => {
        // Update the applications container with the new HTML
        const applicationsContainer = document.getElementById('applications-container');
        if (applicationsContainer) {
            applicationsContainer.innerHTML = html;
        }
    })
    .catch(error => console.error('Error refreshing applications:', error));
}

// When updating the status:
function handleStatusUpdate(applicationId, status, internId, internshipId, interview_date = null) {
    // 1. Optimistically update the UI first
    updateStatus(applicationId, status, interview_date);
    
    // 2. Then send the request to the server
    fetch("/internmarga/api/update_application_status.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
        },
        body: JSON.stringify({
            id: applicationId,
            status: status,
            intern_id: internId,
            internship_id: internshipId,
            interview_date: interview_date,
        }),
    })
    .then(response => response.json())
    .then(data => {
        if (!data.success) {
            // If the update failed, revert the UI or show an error
            alert("Failed to update application status: " + data.error);
            refreshApplicationList(); // Refresh to ensure UI matches backend state
        }
    })
    .catch(error => {
        console.error("Error:", error);
        alert("An error occurred. Please try again.");
        refreshApplicationList(); // Refresh to ensure UI matches backend state
    });
}

});


// For category edit and delete ajax using category-edit attribute to fetch the category id
document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.category-edit');
    if (!editButtons) {
        return;
    }

    const deleteButtons = document.querySelectorAll('.category-delete');
    if (!deleteButtons) {
        return;
    }


    editButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            const categoryId = this.getAttribute('data-id');
            console.log("Category ID", categoryId);

            // Perform AJAX request
            fetch('/internmarga/api/fetch_category.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ category_id: categoryId }),
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log("Category data from fetch_category api", data);
                        // Update the category in the DOM
                        const categoryName = document.getElementById('categoryname');
                        const categoryDescription = document.getElementById('categorydescription');

                        const categorysubmitbtn = document.getElementById('categorysubmitbtn');
                        const categoryId = document.createElement('input');
                        categoryId.setAttribute('type', 'hidden');
                        categoryId.setAttribute('name', 'edit_category_id');

                        if (categoryName) {
                            categoryName.value = data.category.category_name;
                            //insert the category id into the form
                            categoryName.insertAdjacentElement('afterend', categoryId);
                        }
                        if (categoryDescription) {
                            categoryDescription.value = data.category.description;
                        }
                        if (categoryId) {
                            categoryId.value = data.category.category_id;
                        }
                        if (categorysubmitbtn) {
                            categorysubmitbtn.innerHTML = 'Edit Category';
                        }
                    }
                });
        });
    });


    deleteButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            const categoryId = this.getAttribute('data-id');
            console.log("Category ID", categoryId);

            // Perform AJAX request
            fetch('/internmarga/api/delete_category.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ category_id: categoryId }),
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {

                        // Remove the category from the DOM
                        const categoryElement = document.getElementById(`category-${categoryId}`);
                        if (categoryElement) {
                            categoryElement.remove();
                        }
                        //if there are no categories left, show the empty message
                        const categories = document.querySelectorAll('.category');
                        if (categories.length === 0) {
                            const emptyMessage = document.getElementById('empty-message');
                            emptyMessage.classList.remove('hidden');
                        }
                    } else {
                        alert('Failed to delete category: ' + data.error);
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    });
});




function copyUrlAndChange(element) {
    navigator.clipboard.writeText(window.location.href).then(() => {
        element.innerText = 'Share Link Copied';
        element.classList.remove('bg-orange-500', 'hover:bg-orange-600');
        element.classList.add('bg-green-500', 'hover:bg-green-600');

        setTimeout(() => {
            element.innerText = 'Share Internship';
            element.classList.remove('bg-green-500', 'hover:bg-green-600');
            element.classList.add('bg-orange-500', 'hover:bg-orange-600');
        }, 10000);
    });
}