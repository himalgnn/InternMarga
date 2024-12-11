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

document.addEventListener('DOMContentLoaded', function () {
    const buttons = document.querySelectorAll('.update-status');
    if (!buttons) {
        return;
    }

    buttons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            const userId = this.getAttribute('data-id');
            const status = this.getAttribute('data-status');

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
        });
    });



    // For modal
    // const modal = document.getElementById('company-modal');
    // if(!modal){
    //     return;
    // }
    const viewButtons = document.querySelectorAll('.view-details');
    if(!viewButtons){
        return;
    }
    // const modalContent = document.getElementById('modal-content');
    const closeModal = document.getElementById('close-modal');

    // Show modal with animation
    const showModal = () => {
        const modal = document.getElementById('company-modal');
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.add('scale-100', 'opacity-100');
            modal.classList.remove('opacity-0');
            modal.classList.add('opacity-100');
            
        }, 10);
    };

    // Hide modal with animation
    const hideModal = () => {
        const modal = document.getElementById('company-modal');
        modal.classList.remove('opacity-100');
        modal.firstElementChild.classList.remove('scale-100', 'opacity-100');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    };

    // Fetch and display company details
    viewButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            e.preventDefault();

            const companyId = this.getAttribute('data-id');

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
                            'fixed', 'inset-0', 'z-50', 'flex', 'justify-center', 'items-center','flex-col','md:flex-col','sm:flex-col','lg:flex-row','xl:flex-row','2xl:flex-row', 'bg-black', 'bg-opacity-50', 'transition-opacity', 'opacity-0'
                        );
                    
                        // Append modal content
                        // companyModal.innerHTML = `
                        //     <div class="relative bg-white rounded-lg shadow-lg max-w-md w-full transform transition-transform scale-95">
                        //         <button class="absolute top-3 right-3 text-2xl text-gray-500 hover:text-gray-700" id="close-modal">
                        //             &times;
                        //         </button>
                        //         <div class="p-6">
                        //             <img src="${data.company.logo}" alt="Company Logo" class="w-16 h-16 mx-auto rounded-lg shadow-lg mb-4">
                        //             <h2 class="text-center text-2xl font-semibold leading-none text-black tracking-tighter">${data.company.name}</h2>
                        //             <p class="text-gray-600 text-center mt-2">Phone: ${data.company.phone}</p>
                        //             <p class="text-gray-600 text-center">Address: ${data.company.address}</p>
                        //             <p class="text-gray-600 text-center">CRN: ${data.company.crn}</p>
                        //             <p class="text-gray-600 text-center">Status: ${data.company.status}</p>
                        //             <p class="text-gray-600 text-center mt-4">Description: ${data.company.description}</p>
                        //             <a href="${data.company.website}" target="_blank" 
                        //                 class="block mt-6 text-center bg-red-600 text-white py-2 rounded-md shadow hover:bg-indigo-700">
                        //                 View Website
                        //             </a>
                        //         </div>
                        //     </div>
                        // `;

//                         companyModal.innerHTML = `
//                          <!-- component -->
// <body class="bg-gray-300 antialiased">
//     <div class="container mx-auto my-60">
//         <div>

//             <div class="bg-white relative shadow rounded-lg w-5/6 md:w-5/6  lg:w-4/6 xl:w-3/6 mx-auto pt-5">
//                 <div class="flex justify-center">
//                         <img src="${data.company.logo}" alt="" class="rounded-full mx-auto w-32 h-32 shadow-md border-4 border-white transition duration-200 transform hover:scale-110">
//                 </div>
                
//                 <div class="mt-5">
//                     <h1 class="font-bold text-center text-3xl text-gray-900">${data.company.name}</h1>
//                     <p class="text-center text-sm text-gray-400 font-medium">${data.company.description}</p>
//                     <p>
//                         <span>
                            
//                         </span>
//                     </p>
                   
//                     <div class="flex justify-between items-center my-5 px-6">
//                         <a href="" class="text-gray-500 hover:text-gray-900 hover:bg-gray-100 rounded transition duration-150 ease-in font-medium text-sm text-center w-full py-3">Website</a>
//                         <a href="" class="text-gray-500 hover:text-gray-900 hover:bg-gray-100 rounded transition duration-150 ease-in font-medium text-sm text-center w-full py-3">Website</a>
//                         <a href="" class="text-gray-500 hover:text-gray-900 hover:bg-gray-100 rounded transition duration-150 ease-in font-medium text-sm text-center w-full py-3">Website</a>
//                         <a href="" class="text-gray-500 hover:text-gray-900 hover:bg-gray-100 rounded transition duration-150 ease-in font-medium text-sm text-center w-full py-3">Website</a>
//                      </div>

//                     <div class="w-full">
//                         <h3 class="font-medium text-gray-900 text-left px-6">Internships posted by the Company</h3>
//                         <div class="mt-5 w-full flex flex-col items-center overflow-y-auto text-sm h-80">
//                             <a href="#" class="w-full border-t border-gray-100 text-gray-600 py-4 pl-6 pr-3 w-full block hover:bg-gray-100 transition duration-150">
//                                 <img src="https://avatars0.githubusercontent.com/u/35900628?v=4" alt="" class="rounded-full h-6 shadow-md inline-block mr-2">
//                                     WordPress Developer Intern
                                    
//                             </a>
//                             <a href="#" class="w-full border-t border-gray-100 text-gray-600 py-4 pl-6 pr-3 w-full block hover:bg-gray-100 transition duration-150">
//                                 <img src="https://avatars0.githubusercontent.com/u/35900628?v=4" alt="" class="rounded-full h-6 shadow-md inline-block mr-2">
//                                     WordPress Developer Intern
                                    
//                             </a>
//                             <a href="#" class="w-full border-t border-gray-100 text-gray-600 py-4 pl-6 pr-3 w-full block hover:bg-gray-100 transition duration-150">
//                                 <img src="https://avatars0.githubusercontent.com/u/35900628?v=4" alt="" class="rounded-full h-6 shadow-md inline-block mr-2">
//                                     WordPress Developer Intern
                                    
//                             </a>
//                             <a href="#" class="w-full border-t border-gray-100 text-gray-600 py-4 pl-6 pr-3 w-full block hover:bg-gray-100 transition duration-150">
//                                 <img src="https://avatars0.githubusercontent.com/u/35900628?v=4" alt="" class="rounded-full h-6 shadow-md inline-block mr-2">
//                                     WordPress Developer Intern
                                    
//                             </a>
//                             <a href="#" class="w-full border-t border-gray-100 text-gray-600 py-4 pl-6 pr-3 w-full block hover:bg-gray-100 transition duration-150">
//                                 <img src="https://avatars0.githubusercontent.com/u/35900628?v=4" alt="" class="rounded-full h-6 shadow-md inline-block mr-2">
//                                     WordPress Developer Intern
                                    
//                             </a>
//                             <a href="#" class="w-full border-t border-gray-100 text-gray-600 py-4 pl-6 pr-3 w-full block hover:bg-gray-100 transition duration-150">
//                                 <img src="https://avatars0.githubusercontent.com/u/35900628?v=4" alt="" class="rounded-full h-6 shadow-md inline-block mr-2">
//                                     WordPress Developer Intern
                                    
//                             </a>
//                             <a href="#" class="w-full border-t border-gray-100 text-gray-600 py-4 pl-6 pr-3 w-full block hover:bg-gray-100 transition duration-150">
//                                 <img src="https://avatars0.githubusercontent.com/u/35900628?v=4" alt="" class="rounded-full h-6 shadow-md inline-block mr-2">
//                                     WordPress Developer Intern
                                    
//                             </a>
//                             <a href="#" class="w-full border-t border-gray-100 text-gray-600 py-4 pl-6 pr-3 w-full block hover:bg-gray-100 transition duration-150">
//                                 <img src="https://avatars0.githubusercontent.com/u/35900628?v=4" alt="" class="rounded-full h-6 shadow-md inline-block mr-2">
//                                     WordPress Developer Intern
                                    
//                             </a>

//                             <a href="#" class="w-full border-t border-gray-100 text-gray-600 py-4 pl-6 pr-3 w-full block hover:bg-gray-100 transition duration-150">
//                                 <img src="https://avatars0.githubusercontent.com/u/35900628?v=4" alt="" class="rounded-full h-6 shadow-md inline-block mr-2">
//                                     Added new profile picture
//                                     <span class="text-gray-500 text-xs">42 min ago</span>
//                             </a>

//                             <a href="#" class="w-full border-t border-gray-100 text-gray-600 py-4 pl-6 pr-3 w-full block hover:bg-gray-100 transition duration-150">
//                                 <img src="https://avatars0.githubusercontent.com/u/35900628?v=4" alt="" class="rounded-full h-6 shadow-md inline-block mr-2">
//                                 Posted new article in <span class="font-bold">#Web Dev</span>
//                                 <span class="text-gray-500 text-xs">49 min ago</span>
//                             </a>

//                             <a href="#" class="w-full border-t border-gray-100 text-gray-600 py-4 pl-6 pr-3 w-full block hover:bg-gray-100 transition duration-150">
//                                 <img src="https://avatars0.githubusercontent.com/u/35900628?v=4" alt="" class="rounded-full h-6 shadow-md inline-block mr-2">
//                                 Edited website settings
//                                 <span class="text-gray-500 text-xs">1 day ago</span>
//                             </a>

                           
                            
//                         </div>
//                     </div>
//                 </div>
//             </div>

//         </div>
//     </div>
// </body>
// </html>
//                         `;

                        companyModal.innerHTML = 
                        `
                        

                          <!-- component -->

        <div class="flex flex-col justify-center items-center h-[100vh]">
        <button style="-webkit-text-stroke: 1px white;text-stroke: 1px white;" class="absolute z-10 top-0 md:top-0 lg:top-14 xl:top-14 2xl:top-14 right-0 text-5xl sm:text-8xl md:text-8xl lg:text-8xl xl:text-8xl 2xl:text-8xl lg:right-32 xl:right-32 2xl:right-32  text-black hover:text-gray-800" id="close-modal">
                                    &times;
                                </button>
            <div class="relative flex flex-col items-center rounded-[20px] w-[400px] mx-auto p-4 bg-gray-100 bg-clip-border shadow-3xl shadow-shadow-500 dark:!bg-navy-800 dark:!shadow-none">
                <div class="relative flex h-32 w-full justify-center rounded-xl bg-cover" >
                    <img src='https://horizon-tailwind-react-git-tailwind-components-horizon-ui.vercel.app/static/media/banner.ef572d78f29b0fee0a09.png' class="absolute flex h-32 w-full justify-center rounded-xl bg-cover"> 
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
                    <p class="text-2xl font-bold text-navy-700">0</p>
                    <p class="text-sm font-normal text-gray-600">Internships</p>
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
                        <a target="_blank" class="text-blue-700" href="${data.company.website ? data.company.website: '#'}">${data.company.website ? data.company.website: ''}</a>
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
        });
    });

    // Close modal
    // closeModal.addEventListener('click', hideModal);
    // modal.addEventListener('click', function (e) {
    //     if (e.target === modal) hideModal();
    // });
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
                        


                        if(categoryName){
                            categoryName.value = data.category.category_name;
                            //insert the category id into the form
                            categoryName.insertAdjacentElement('afterend', categoryId);
                        }
                        if(categoryDescription){
                            categoryDescription.value = data.category.description;
                        }
                        if(categoryId){
                            categoryId.value = data.category.category_id;
                        }
                        if(categorysubmitbtn){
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




