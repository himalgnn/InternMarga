
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InternMarga - Homepage</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/output.css">
</head>
<body>
    <!-- Navbar -->
    <?php require 'common/navbar.php' ?>

    <section class="py-24 relative xl:mr-0 lg:mr-5 mr-0">
        <div class="w-full max-w-7xl px-4 md:px-5 lg:px-5 mx-auto">
            <div class="w-full justify-start items-center pl-[50px] xl:gap-6 gap-4 grid lg:grid-cols-2 grid-cols-1">
                <!-- Text Section -->
                <div class="w-full flex-col justify-center lg:items-start items-center gap-6 flex">
                    <div class="w-full flex-col justify-center items-start gap-4 flex">
                        <div class="flex-col justify-start lg:items-start items-center gap-2 flex">
                            <h6 class="text-gray-900 text-base font-normal leading-relaxed">About Us</h6>
                            <div class="w-full flex-col justify-start lg:items-start items-center gap-2 flex">
                                <h2 class="text-[rgb(39,40,111)] text-3xl font-bold font-manrope leading-snug lg:text-start text-center">
                                    Technologies and Tools We Use</h2>
                                <p class="text-gray-900 text-base font-normal leading-relaxed lg:text-start text-center">
                                    Empowering you to discover the right internship opportunities and gain valuable hands-on experience for your career.
                                </p>
                            </div>
                        </div>
                        <div class="w-full flex-col justify-center items-start gap-4 flex">
                            <div class="w-full justify-start items-center gap-4 grid md:grid-cols-2 grid-cols-1">
                                <div class="w-full h-full p-3 rounded-lg border border-red-200 hover:border-gray-400 transition-all duration-500 ease-in-out flex-col justify-start items-start gap-2 inline-flex">
                                    <h4 class="text-gray-900 text-lg font-bold font-manrope leading-8">HTML, CSS, JavaScript</h4>
                                    <p class="text-gray-900 text-sm font-normal leading-relaxed text-left">Frontend Development</p>
                                </div>
                                <div class="w-full h-full p-3 rounded-lg border border-gray-200 hover:border-gray-400 transition-all duration-500 ease-in-out flex-col justify-start items-start gap-2 inline-flex">
                                    <h4 class="text-gray-900 text-lg font-bold font-manrope leading-8">CRUD Operations, SQL</h4>
                                    <p class="text-gray-900 text-sm font-normal leading-relaxed text-left">Database Management</p>
                                </div>
                            </div>
                            <div class="w-full justify-start items-center gap-4 grid md:grid-cols-2 grid-cols-1">
                                <div class="w-full p-3 rounded-lg border border-gray-200 hover:border-gray-400 transition-all duration-500 ease-in-out flex-col justify-start items-start gap-2 inline-flex">
                                    <h4 class="text-gray-900 text-lg font-bold font-manrope leading-8">PHP</h4>
                                    <p class="text-gray-900 text-sm font-normal leading-relaxed text-left">Backend Development</p>
                                </div>
                                <div class="w-full h-full p-3 rounded-lg border border-gray-200 hover:border-gray-400 transition-all duration-500 ease-in-out flex-col justify-start items-start gap-2 inline-flex">
                                    <h4 class="text-gray-900 text-lg font-bold font-manrope leading-8">CASE Tools</h4>
                                    <p class="text-gray-900 text-sm font-normal leading-relaxed text-left">Software Tools</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>

                <!-- Image Section -->
                <div class="flex justify-center items-center">
        <div
             class="w-[400px] h-[500px] bg-[linear-gradient(270deg,_#27286F_0%,_#4B2875_30%,_#B92160_63%)] rounded-2xl border-2 border-gray-300 p-2 relative overflow-hidden">
            <img class="w-full h-full object-cover rounded-xl"
            src="/internmarga/assets/img/about-image-top.png" alt="About Us Image">
    </div>
</div>
            </div>
        </div>
    </section>
    <section class="bg-white bg-[#fa87d553]">
  <div class="py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6 ">
      <div class="mx-auto max-w-screen-sm text-center mb-8 lg:mb-16">
          <h2 class="mb-4 text-4xl tracking-tight font-extrabold text-[rgb(39,40,111)]">Our Team</h2>
          <p class="font-light text-gray-900 lg:mb-16 sm:text-xl dark:text-gray-900">With two years of combined experience, we’re building a pathway to your future success through internships.</p>
      </div> 
      <div class="grid gap-8 mb-6 lg:mb-16 md:grid-cols-2">
          <div class="items-center bg-red-500 rounded-lg shadow sm:flex bg-[linear-gradient(270deg,_#27286F_0%,_#4B2875_30%,_#B92160_63%)] dark:border-gray-700">
              <a href="#">
                  <img class="w-[95.09%] rounded-lg sm:rounded-none sm:rounded-l-lg" src="assets/img/himal.png" alt="Himal Guragain">
              </a>
              <div class="p-5">
                  <h3 class="text-xl font-bold tracking-tight text-gray-900 text-white">
                      <a href="#">Himal Guragain</a>
                  </h3>
                  <span class="text-gray-100 dark:text-gray-100">Coder and Designer</span>
                  <p class="mt-3 mb-4 font-light text-gray-100 dark:text-gray-100 text-left">Front-End Web Developer ❤️‍🔥⚡️ | WordPress | JavaScript | 🇳🇵</p>
                  <ul class="flex space-x-4 sm:mt-0">
                      <li>
                          <a href="https://www.facebook.com/himalgnn" class="text-white hover:text-gray-500 dark:hover:text-gray-500">
                              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" /></svg>
                          </a>
                      </li>
                      <li>
                          <a href="https://x.com/himalgnn" class="text-white hover:text-gray-500 dark:hover:text-gray-500">
                              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" /></svg>
                          </a>
                      </li>
                        <li>
                        <li>
                            <a href="https://www.linkedin.com/in/himalgnn/" class="text-white hover:text-gray-500 dark:hover:text-gray-500">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M19 0H5C2.243 0 0 2.243 0 5v14c0 2.757 2.243 5 5 5h14c2.757 0 5-2.243 5-5V5c0-2.757-2.243-5-5-5zM7.5 18h-2v-9h2v9zm-1-10.5c-.69 0-1.25-.56-1.25-1.25S5.81 5 6.5 5c.69 0 1.25.56 1.25 1.25S7.19 7.5 6.5 7.5zm12 10.5h-2v-4.5c0-1.5-.75-2.25-1.875-2.25C15.38 10.5 14 11.25 14 13v5h-2v-9h2v1.125h.031c.281-.625.875-1.125 1.75-1.125 1.406 0 2.5 1.094 2.5 2.5v6.5z"/>
                                </svg>
                            </a>
                        </li>
                    </li>
                      
                  </ul>
              </div>
          </div> 
          <div class="items-center bg-red-500 rounded-lg shadow sm:flex bg-[linear-gradient(270deg,_#27286F_0%,_#4B2875_30%,_#B92160_63%)] dark:border-gray-700">
              <a href="#">
                  <img class="w-[94%] rounded-lg sm:rounded-none sm:rounded-l-lg" src="assets/img/jeeya.png" alt="Jiya Thatal">
              </a>
              <div class="p-5">
                  <h3 class="text-xl font-bold tracking-tight text-gray-900 text-white">
                      <a href="#">Jiya Thatal</a>
                  </h3>
                  <span class="text-gray-100 dark:text-gray-100"> Designer and Junior coder</span>
                  <p class="mt-3 mb-4 font-light text-gray-100 dark:text-gray-100 text-left">BCA Student | Designer | Adobe Photoshop | Figma | Canva</p>
                  <ul class="flex space-x-4 sm:mt-0">
                  <li>
                          <a href="https://www.facebook.com/civiljiya.thatal/" class="text-white hover:text-gray-500 dark:hover:text-gray-500">
                              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" /></svg>
                          </a>
                      </li>
                      <li>
                          <a href="https://x.com/ThatalJiya10" class="text-white hover:text-gray-500 dark:hover:text-gray-500">
                              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" /></svg>
                          </a>
                      </li>
                        <li>
                        <li>
                            <a href="https://www.linkedin.com/in/jiya-thatal-554900288/" class="text-white hover:text-gray-500 dark:hover:text-gray-500">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M19 0H5C2.243 0 0 2.243 0 5v14c0 2.757 2.243 5 5 5h14c2.757 0 5-2.243 5-5V5c0-2.757-2.243-5-5-5zM7.5 18h-2v-9h2v9zm-1-10.5c-.69 0-1.25-.56-1.25-1.25S5.81 5 6.5 5c.69 0 1.25.56 1.25 1.25S7.19 7.5 6.5 7.5zm12 10.5h-2v-4.5c0-1.5-.75-2.25-1.875-2.25C15.38 10.5 14 11.25 14 13v5h-2v-9h2v1.125h.031c.281-.625.875-1.125 1.75-1.125 1.406 0 2.5 1.094 2.5 2.5v6.5z"/>
                                </svg>
                            </a>
                        </li>
                    </li>
                  </ul>
              </div>
          </div> 
          
      </div>  
  </div>
</section>

    <?php require 'common/footer.php' ?>
</body>
</html>

