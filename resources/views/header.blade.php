<!-- <header class="w-full md:h-dvh relative  flex flex-col gap-5 justify-between items-center pb-10 pt-25">
        <img src="{{asset('storage/home/header.jpg')}}" class="w-full h-[90%] absolute top-23 -z-1" alt=""/>

        <div class="w-full fixed top-4 right-0  flex justify-center items-center z-5">
            <div
                class="w-11/12 h-full flex justify-between items-center bg-(--white) section_shadow sm:px-4 px-2 sm:py-5 py-1.5 rounded-xl">
                <div class="max-lg:w-1/3 lg:hidden flex justify-start items-center">
                    <div class="flex flex-col gap-[3px] items-center justify-center cursor-pointer">
                        <span class="w-6.5 h-[3px] bg-(--primary-blue) rounded-full"></span>
                        <span class="w-8 h-[3px] bg-(--primary-blue) rounded-full"></span>
                        <span class="w-6.5 h-[3px] bg-(--primary-blue) rounded-full"></span>
                    </div>
                </div>
                <div class="max-lg:w-1/3 flex justify-center items-center">
                    <img src="{{asset('storage/home/logo.webp')}}" alt="" class="w-22">
                </div>
                <div class="max-lg:hidden lg:flex w-8/12 h-auto flex justify-center rounded-xl mx-auto">
                    <ul
                        class="flex gap-4 lg:gap-6 xl:gap-10 text-(--dark-text) text-sm lg:text-base justify-end font-bold">
                        <li class="hover:text-(--primary-blue) flex justify-center flex-col items-center cursor-pointer py-1 group transition-all duration-300 ">
                            <span>خانه</span>
                            <div class="rounded-md group-hover:w-full w-[0px] bg-(--primary-blue) h-[2px] transition-all duration-300"></div>
                        </li>
                        <li
                            class="hover:text-(--primary-blue) flex justify-center flex-col items-center group cursor-pointer py-1 transition-all duration-300">
                            <span>نمونه کارها</span>
                            <div class="rounded-md group-hover:w-full w-[0px] bg-(--primary-blue) h-[2px] transition-all duration-300"></div> 
                        </li>
                        <li
                            class="hover:text-(--primary-blue) flex justify-center flex-col items-center group cursor-pointer py-1 transition-all duration-300">
                            <span>مشاوره</span>
                            <div class="rounded-md group-hover:w-full w-[0px] bg-(--primary-blue) h-[2px] transition-all duration-300"></div> 
                        </li>
                        <li
                            class="hover:text-(--primary-blue) flex justify-center flex-col items-center group cursor-pointer py-1 transition-all duration-300">
                            <span>گاه نوشت</span>
                            <div class="rounded-md group-hover:w-full w-[0px] bg-(--primary-blue) h-[2px] transition-all duration-300"></div> 
                        </li>
                        <li
                            class="hover:text-(--primary-blue) flex justify-center flex-col items-center group cursor-pointer py-1 transition-all duration-300">
                            <span>تماس باما</span>
                            <div class="rounded-md group-hover:w-full w-[0px] bg-(--primary-blue) h-[2px] transition-all duration-300"></div> 
                            
                        </li>
                        <li
                            class="hover:text-(--primary-blue) flex justify-center flex-col items-center group cursor-pointer py-1 transition-all duration-300">
                            <span>درباره ما</span>
                            <div class="rounded-md group-hover:w-full w-[0px] bg-(--primary-blue) h-[2px] transition-all duration-300"></div> 
                        </li>
                    </ul>
                </div>
                @if(Auth::check())
                <div class="flex items-center gap-3 sm:gap-5">
                    <div class="relative profile-menu-container">
                        <div class="flex items-center gap-2 border-r border-gray-200 pr-2 sm:pr-4 cursor-pointer" id="profileButton" onclick="profile()">
                            <svg class="w-8 h-8 sm:w-10 sm:h-10 rounded-full shadow-md border-2 border-white fill-(--primary-blue)" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M12,19.2C9.5,19.2 7.29,17.92 6,16C6.03,14 10,12.9 12,12.9C14,12.9 17.97,14 18,16C16.71,17.92 14.5,19.2 12,19.2M12,5A3,3 0 0,1 15,8A3,3 0 0,1 12,11A3,3 0 0,1 9,8A3,3 0 0,1 12,5M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12C22,6.47 17.5,2 12,2Z"></path>
                            </svg>
                            <div class="hidden lg:block text-right text-sm font-medium ">
                                @if(Auth::user()->name && Auth::user()->family)
                                {{Auth::user()->name}} {{Auth::user()->family}}
                                @else
                                کاربر عادی
                                @endif
                            </div>
                            <svg class="size-4 sm:size-5 text-white hidden lg:block transition-transform duration-200" id="chevronIcon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </div>

                        <div id="dropdownMenu" class="hidden absolute mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-[99999] left-0 right-auto sm:left-auto sm:right-0">
                            <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-2 text-gray-700 text-sm hover:bg-blue-50 transition-colors duration-150">
                                <svg class="w-4 h-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <span>خانه</span>
                            </a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <a href="{{route('User.profile')}}" class="flex items-center gap-3 px-4 py-2 text-gray-700 text-sm hover:bg-blue-50 transition-colors duration-150">
                                <svg class="w-4 h-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>پروفایل کاربری</span>
                            </a>
                            <div class="border-t border-gray-100 my-1"></div>
                            <a href="{{route('User.logout')}}" class="flex items-center gap-3 px-4 py-2 text-gray-700 text-sm hover:bg-blue-50 transition-colors duration-150">
                                <svg class="w-4 h-4 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span>خروج از حساب کاربری</span>
                            </a>
                        </div>
                    </div>
                    </div>
                @else
                <div class="max-lg:w-1/3 flex justify-end items-center">
                    <div class="bg-(--primary-blue) inline-block text-(--white) px-2 md:px-4 py-2 md:py-3 rounded-3xl text-xs md:text-sm font-bold cursor-pointer hover:bg-blue-700 transition-all duration-300" onclick="login('open')">
                        ورود / ثبت نام
                    </div>
                </div>
                @endif
            </div>
        </div>
        <div
            class="w-11/12 lg:w-3/7 h-full flex flex-col justify-center items-center  mx-auto text-center">
            <h1 class="text-2xl lg:text-[44px] font-bold text-(--dark-text) drop-shadow-lg">
                وب سایت حرفه ای برای
            </h1>
            <h2 class="text-2xl lg:text-[42px] font-bold text-(--primary-blue) mb-10 drop-shadow-lg">
                رشد کسب و کار شما
            </h2>
            <span class="text-(--secondary-text) drop-shadow-lg text-sm lg:text-lg">ما وب سایت هایی سریع زیبا کاملا
                اختصاصی طراحی
                میکنیم</span>
            <span class="text-(--secondary-text) drop-shadow-lg text-sm lg:text-lg">که کسب و کارشمارا حرفه ای نشان می
                دهد ومشتری
                بیشتری جذب
                می کند</span>
        </div>
        <div  class="w-11/12 lg:h-30 lg:flex sm:grid sm:grid-cols-2 lg:justify-between justify-center max-sm:flex max-sm:flex-col sm:items-center items-start max-sm:mt-10 xl:gap-4 gap-3 mx-auto">
            <div class="lg:w-1/5 w-full lg:h-full bg-(--card-background) flex justify-between items-center xl:px-4 px-3 max-lg:py-6 rounded-xl cart_shadow">
                <div class="flex flex-col gap-1 justify-start items-start">
                    <span class="max-xl:text-sm text-(--dark-text) font-bold block">طراحی اختصاصی</span>
                    <span class="text-(--secondary-text) block xl:text-sm text-xs">متناسب با نیاز شما</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" class=" xl:size-10 size-8 overflow-visible">

                    <g>
                        <path class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" d="M40,10l6.3,23.5,23.5,6.3-23.5,6.3-6.3,23.5-6.3-23.5L10.5,39.8l23.5-6.3,6.3-23.5Z"></path>
                        <circle class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" cx="40" cy="40" r="39.5"></circle>
                    </g>
                </svg>
            </div>
            <div class="lg:w-1/5 w-full lg:h-full bg-(--card-background) flex justify-between items-center xl:px-4 px-3 max-lg:py-6 rounded-xl cart_shadow">
                <div>
                    <span class="text-(--dark-text) font-bold block"> امنیت بالا</span>
                    <span class="text-(--secondary-text) block text-sm">حفاظت از اطلاعات</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" class=" size-10 overflow-visible">

                    <g>
                        <circle class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" cx="40" cy="40" r="39.5" />
                        <path class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;"
                            d="M40,13.6l19.8,8.3v16.6c0,11.6-7.5,21.5-19.8,28.2-12.4-6.7-19.8-16.6-19.8-28.2v-16.6l19.8-8.3Z" />
                    </g>
                </svg>
            </div>
            <div class="lg:w-1/5 w-full lg:h-full col-span-2 flex justify-center items-center">
               <div class="lg:w-full sm:w-1/2 w-full lg:h-full bg-(--card-background) flex justify-between items-center xl:px-4 px-3 max-lg:py-6 rounded-xl cart_shadow">
                    <div>
                        <span class="text-(--dark-text) font-bold block"> سرعت فوق العاده</span>
                        <span class="text-(--secondary-text) block text-sm">بهینه و پرسرعت</span>
                    </div>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" class=" size-10 overflow-visible">

                        <g>
                            <circle class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" cx="40" cy="40" r="39.5" />
                            <path class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" d="M46.6,13.6l-23.2,29.8h14.9l-5,23.2,23.2-31.5h-14.9l5-21.5Z" />
                        </g>
                    </svg>
                </div>
            </div>
            <div class="lg:w-1/5 w-full lg:h-full bg-(--card-background) flex justify-between items-center xl:px-4 px-3 max-lg:py-6 rounded-xl cart_shadow">
                <div>
                    <span class="text-(--dark-text) font-bold block">رشد کسب و کار</span>
                    <span class="text-(--secondary-text) block text-sm">نتایج واقعی و قابل اندازه گیری</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" class="size-10 overflow-visible">

                    <g>
                        <circle class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" cx="40" cy="40" r="39.5" />
                        <g>
                            <path class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" d="M17,60.8v-37.2" />
                            <path class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" d="M16.2,60h47.1" />
                        </g>
                        <path class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" d="M23.6,50.1l9.9-11.6,9.9,6.6,16.6-19.9" />
                        <path class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" d="M53.4,25.2h6.6v6.6" />
                    </g>
                </svg>
            </div>
            <div class="lg:w-1/5 w-full lg:h-full bg-(--card-background) flex justify-between items-center xl:px-4 px-3 max-lg:py-6 rounded-xl cart_shadow">
                <div>
                    <span class="text-(--dark-text) font-bold block">پشتیبانی رایگان</span>
                    <span class="text-(--secondary-text) block text-sm">همراه شما هستیم</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" class=" size-10 overflow-visible">

                    <g>
                        <circle class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" cx="40" cy="40" r="39.5" />
                        <g>
                            <path class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" d="M20.3,39.3v-6.6c0-11.6,8.3-18.2,19.9-18.2s19.9,6.6,19.9,18.2v6.6" />
                            <path class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;"
                                d="M20.3,36h0c2.7,0,5,2.2,5,5v9.9c0,2.7-2.2,5-5,5h0c-2.7,0-5-2.2-5-5v-9.9c0-2.7,2.2-5,5-5Z" />
                            <path class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;"
                                d="M60,36h0c2.7,0,5,2.2,5,5v9.9c0,2.7-2.2,5-5,5h0c-2.7,0-5-2.2-5-5v-9.9c0-2.7,2.2-5,5-5Z" />
                            <path class="fill-none stroke-[#2563ff] stroke-5" style="stroke-linecap: round;" d="M60,55.9c0,6.6-5,9.9-13.3,9.9" />
                        </g>
                    </g>
                </svg>
            </div>
        </div>
    </header> -->

    <header class="relative h-[calc(100dvh)] md:h-dvh w-full flex justify-center">
        <div class="absolute w-full h-[100%] top-0 right-0 bg-black/40 "></div>
        <img src="{{asset('assets/img/hero (1).webp')}}" class="h-full w-full object-cover" alt="hero-background">
        <div class="absolute top-0 w-10/12 h-[98%] flex flex-col justify-between">
            <div class="h-[90%]">
                <nav class="lg:grid lg:grid-cols-3 md:grid md:grid-cols-3 flex justify-between items-center">
                    <button class="hidden max-sm:block" onclick="hamberger_menu_items('click')">
                        <svg class="size-6" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="#006eff"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path fill="#000000" fill-rule="evenodd" d="M19 4a1 1 0 01-1 1H2a1 1 0 010-2h16a1 1 0 011 1zm0 6a1 1 0 01-1 1H2a1 1 0 110-2h16a1 1 0 011 1zm-1 7a1 1 0 100-2H2a1 1 0 100 2h16z"></path> </g>
                        </svg>
                    </button>
                    @if(Auth::check())
                    <div class="max-sm:hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="size-5 fill-white">
                            <path d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512H418.3c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304H178.3z"/>
                        </svg>
                    </div>
                    @else
                    <div class="max-sm:hidden">
                        <div class="bg-linear-to-r from-blue-800 to-blue-700 lg:px-4 px-1 lg:py-1.5 py-1 rounded-[20px] text-white flex items-center justify-evenly gap-2  lg:w-32 w-25">
                        <!-- <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="lg:size-5  size-3.5 fill-white">
                            <path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/>
                        </svg> -->
                            <span class="lg:text-[16px] text-[12px] cursor-pointer" onclick="login('open')">ورود / ثبت نام</span>
                        </div>
                    </div>
                    @endif
                    <div class="flex gap-20 text-white">
                        
                        <ul class="lg:flex lg:gap-12 md:gap-10 justify-center md:flex hidden items-center md:w-[100%]">
                            <li>
                                <a class="text-nowrap lg:font-bold md:text-[14px] lg:text-[18px] transition-all duration-300 hover:text-blue-500"href="">خدمات</a>
                            </li>
                            <li>
                                <a class="text-nowrap lg:font-bold md:text-[14px] lg:text-[18px] transition-all duration-300 hover:text-blue-500" href="">نمونه‌کارها</a>
                            </li>
                            <li>
                                <a class="text-nowrap lg:font-bold md:text-[14px] lg:text-[18px] transition-all duration-300 hover:text-blue-500" href="">درباره‌ ما</a>
                            </li>
                            <li>
                                <a class="text-nowrap lg:font-bold md:text-[14px] lg:text-[18px] transition-all duration-300 hover:text-blue-500" href="">تماس‌ با ما</a>
                            </li>
                        </ul>
                    </div>
                    <div class="w-full flex justify-between">
                        <div class="lg:w-39 md:w-30"></div>
                        <div class="lg:w-28 md:w-24 w-24 "><img src="{{asset('assets/img/Logo.jpg')}}" alt="berso-logo" class="w-[100%] object-cover"></div>
                    </div>
                </nav>
                <div class="max-sm:flex flex-col justify-between h-[93%] max-sm:mt-10 max-sm:justify-start max-sm:gap-10">
                    <div class="max-sm:flex max-sm:flex-col max-sm:gap-3">
                        <div class="flex justify-center items-center">
                            <p class="flex bg-blue-700 lg:px-2 max-sm:text-[10px] md:px-2 px-1 py-1 lg:text-[14px] md:text-[11px] text-[10px] font-bold md:font-medium rounded-[30px] text-white lg:mt-4 mt-1">
                                <!-- <svg class="lg:w-5 w-3.5 lg:h-5 h-3.5 text-white ml-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm13.707-1.293a1 1 0 0 0-1.414-1.414L11 12.586l-1.793-1.793a1 1 0 0 0-1.414 1.414l2.5 2.5a1 1 0 0 0 1.414 0l4-4Z" clip-rule="evenodd"/>
                                </svg> -->
                                تیم طراحی‌سایت و مشاوره کسب‌و‌کار دیجیتال 
                            </p>
                        </div>
                        <div class="flex justify-center lg:mt-4 md:mt-4 mt-3">
                            <h1 class="lg:text-[40px] md:text-[30px] max-sm:text-[18px] max-[360px]:text-[10px] text-[20px] text-center font-[700] text-white">
                            <span class="text-white">سایت، نقطه شروع </span><span class="text-blue-500">رشد کسب‌وکار </span>توست. 
                            </h1>
                        </div>
                        <div class="flex justify-center lg:mt-2 md:mt-2 mt-1">
                            <p class="text-center text-white lg:text-[15px] md:text-[12px] text-[11px] leading-[2] ">ما در برسو برای هرکسب‌وکار، یک مسیر و تجربه متفاوت طراحی می‌کنیم؛<br>
                                از شناخت نیاز‌های برند ، تا طراحی و توسعه یک سایت حرفه‌ای و هدفمند.</p>
                        </div>
                    </div>    
                    <div class="max-sm:mt-0 max-sm:pt-0">
                        <div class="flex max-[360px]:flex-col justify-center gap-2 mt-5 max-sm:mt-0">
                            <div>
                                <a href="" class="text-white sm:px-6 px-3 py-1 max-sm:py-3 bg-blue-700 rounded-[20px] flex items-center max-[360px]:justify-center gap-1 text-[16px] max-sm:text-[12px] transition-all duration-300 hover:scale-110">
                                    <svg class="w-5 h-5 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4"/>
                                    </svg>

                                    شروع یک پروژه
                                </a>
                            </div>
                            <div>
                                <a href="" class="text-white px-4 py-1 max-sm:py-3 border border-blue-700 rounded-[20px] flex items-center max-[360px]:justify-center gap-1 text-[16px] max-sm:text-[12px] lg:bg-linear-to-r transition-all duration-300 hover:scale-110">مشاهده نمونه‌کار‌ها
                                    <svg class="w-5 h-5 text-gray-800 dark:text-white max-[360px]:-order-1 max-[360px]:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12l4-4m-4 4 4 4"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>    
                <div class="absolute lg:top-[30%] top-[31%] left-[1%] text-blue-300 -rotate-12 lg:text-[12px] text-[8px] tracking-[2px] opacity-[0.8] text-end lg:flex lg:flex-col md:flex md:flex-col md: hidden transition-all duration-300 hover:scale-[1.2] hover:saturate-[200%] hover:rotate-10 animate_arrow hover:cursor-pointer">
                    <p>فراتر از یک سایت...<br>یک تجربه دیجیتال</p>
                    <div class="lg:w-25 lg:h-25 w-12 h-12"><img src="{{asset('assets/img/bluearrow.png')}}" class="w-full" alt=""></div>
                </div>
                <div class="absolute text-white lg:top-[46%] md:top-[35%] right-[0.5%] text-blue-300 -rotate-3 lg:text-[12px] md:text-[10px] hidden md:block lg:block hover:cursor-pointer">
                    <ul class="flex flex-col gap-3 text-blue-300 opacity-[0.8]">
                        <li class="flex items-center gap-1 hover:transaition-all hover:duration-300 hover:-translate-x-1">
                            <svg class="w-3 h-3 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5"/>
                            </svg>
                            طراحی اختصاصی
                        </li>
                        <li class="flex items-center gap-1 hover:transaition-all hover:duration-300 hover:-translate-x-1">
                            <svg class="w-3 h-3 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5"/>
                            </svg>
                            تکنولوژی روز
                        </li>
                        <li class="flex items-center gap-1 hover:transaition-all hover:duration-300 hover:-translate-x-1">
                            <svg class="w-3 h-3 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5"/>
                            </svg>
                            تیم حرفه‌ای
                        </li>
                    </ul>
                </div>
                <div class="absolute lg:top-[21%] top-[11%] right-[0%] lg:w-26 group xl:w-30 xl:h-30 w-19 lg:h-26 h-19 -rotate-5 hidden md:block lg:block">
                    <img src="{{asset('assets/img/+10.png')}}" alt="" class="w-full transition-all duration-300 group-hover:scale-[1.2] group-hover:saturate-[200%] group-hover:rotate-10 animate-pic">
                </div>
            </div>
            <div class="lg:grid hidden md:grid lg:grid-cols-5 grid-cols-5 justify-center lg:gap-10 gap-10 w-full mx-auto pb-3">
                <div class="flex flex-col justify-center items-center gap-1 backdrop-blur-sm rounded-[20px] inset-shadow-sm inset-shadow-blue-500 pt-1 shadow-lg shadow-blue-500/50 transition-all duration-300 hover:scale-[1.2] hover:saturate-[10px] hover:cursor-pointer">
                    <div>
                        <svg class="lg:size-7 size-5 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"  fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4.5V19a1 1 0 0 0 1 1h15M7 14l4-4 4 4 5-5m0 0h-3.207M20 9v3.207"/>
                        </svg>

                    </div>
                    <div class="flex flex-col justify-center items-center">
                        <span class="text-blue-100 font-bold lg:text-[14px] text-[12px]">مشاوره دیجیتال</span>
                        <p class="text-blue-500 font-bold text-blue-300 text-[12px] tracking-[2px] lg:block hidden">مسیر رشد ِتصمیم‌های بهتر</p>
                    </div>
                </div>
                <div class="flex flex-col justify-center items-center gap-1 backdrop-blur-sm rounded-[20px] inset-shadow-sm inset-shadow-blue-500 pt-1 shadow-lg shadow-blue-500/50 transition-all duration-500 hover:scale-[1.2] hover:saturate-[10px] hover:cursor-pointer">
                    <div>
                        <svg class="lg:size-8 size-5 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m8 8-4 4 4 4m8 0 4-4-4-4m-2-3-4 14"/>
                        </svg>

                    </div>
                    <div class="flex flex-col justify-center items-center">
                        <span class="text-blue-100 font-bold lg:text-[14px] text-[12px]">توسعه و برنامه نویسی</span>
                        <p class="text-blue-500 font-bold text-blue-300 text-[12px] tracking-[2px] lg:block hidden">تکنولوژی،امنیت،پایداری</p>
                    </div>
                </div>
                <div class="lg:flex flex-col justify-center items-center gap-1 backdrop-blur-sm rounded-[20px] inset-shadow-sm inset-shadow-blue-500 pt-1 shadow-lg shadow-blue-500/50 transition-all duration-500 hover:scale-[1.2] hover:saturate-[10px] hover:cursor-pointer">
                    <div class="flex justify-center">
                        <svg class="lg:size-7 size-5 text-white " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5.35709 16V5.78571c0-.43393.34822-.78571.77777-.78571H18.5793c.4296 0 .7778.35178.7778.78571V16M5.35709 16h-1c-.55229 0-1 .4477-1 1v1c0 .5523.44771 1 1 1H20.3571c.5523 0 1-.4477 1-1v-1c0-.5523-.4477-1-1-1h-1M5.35709 16H19.3571M9.35709 8l2.62501 2.5L9.35709 13m4.00001 0h2"/>
                        </svg>

                    </div>
                    <div class="flex flex-col justify-center items-center">
                        <span class="text-blue-100 font-bold lg:text-[14px] text-[12px]">طراحی‌سایت</span>
                        <p class="text-blue-500 font-bold text-blue-300 text-[12px] tracking-[2px] lg:block hidden">زیبایی،سرعت،عملکرد</p>
                    </div>
                </div>
                <div class="flex flex-col justify-center items-center gap-1 backdrop-blur-sm rounded-[20px] inset-shadow-sm inset-shadow-blue-500 pt-1 shadow-lg shadow-blue-500/50 transition-all duration-500 hover:scale-[1.2] hover:saturate-[10px] hover:cursor-pointer">
                    <div>
                        <svg class="lg:size-7 size-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M8.649 2.577A10.004 10.004 0 0 1 20.344 6.49a9.995 9.995 0 0 1 1.2 8.486l-.004.01-.005.015a2.958 2.958 0 0 1-2.836 2.001h-2.69a1.037 1.037 0 0 0-.95.68c-.047.13-.068.27-.06.409v.916A3.01 3.01 0 0 1 11.96 22a9.626 9.626 0 0 1-4.195-1l.009.005-.018-.009.01.004a10.1 10.1 0 0 1-5.716-7.996l-.001-.012a9.992 9.992 0 0 1 6.6-10.415Zm3.35 3.429a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2H12ZM8.53 7.518a1 1 0 0 0 0 2h.01a1 1 0 1 0 0-2h-.01Zm6.968 0a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2h-.01ZM6.99 11.004a1 1 0 1 0 0 2H7a1 1 0 1 0 0-2h-.01Z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div  class="flex flex-col justify-center items-center">
                        <span class="text-blue-100 font-bold lg:text-[14px] text-[12px]">طراحی ux/ui</span>
                        <p class="text-blue-500 font-bold text-blue-300 text-[12px] tracking-[2px] lg:block hidden">تجربه کاربری هدفمند و جذاب</p>
                    </div>
                </div>
                <div class="flex flex-col justify-center items-center gap-1 backdrop-blur-sm rounded-[20px] inset-shadow-sm shadow-lg shadow-blue-500/50 inset-shadow-blue-500 pt-1 transition-all duration-500 hover:scale-[1.2] hover:saturate-[10px] hover:cursor-pointer">
                    <div>
                        <svg class="lg:size-7 size-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2.5" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                        </svg>
                    </div>
                    <div class="flex flex-col justify-center items-center">
                        <span class="text-blue-100 font-bold lg:text-[14px] text-[12px]">تحلیل کسب‌و‌کار</span>
                        <p class="text-blue-500 font-bold text-blue-300 text-[12px] tracking-[2px] lg:block hidden">شناخت دقیق نیازها و فرصت‌ها</p>
                    </div>
                </div>
            </div>
        </div>
         <div class="w-full h-dvh fixed bg-black/50 top-0 right-0 invisible opacity-0 lg:hidden transaition-all duration-300 z-50" id="black_background">
            <div class="w-2/3 h-full bg-white p-5 translate-x-full transaition-all duration-300 z-50" id="menu_screen">
                <div class="flex justify-between items-center">
                    <div>
                        <div class="w-22 items-center">
                            <img src="{{asset('assets/img/Logo.jpg')}}" alt="" class="w-full object-cover items-center">
                        </div>
                    </div>
                    <button class="w-5 h-5" onclick="hamberger_menu_items('close')">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="size-6 fill-black cursor-pointer transition-all duration-400 hover:rotate-180 items-center " onclick="login('clos')">
                            <path d="M324.5 411.1c6.2 6.2 16.4 6.2 22.6 0s6.2-16.4 0-22.6L214.6 256 347.1 123.5c6.2-6.2 6.2-16.4 0-22.6s-16.4-6.2-22.6 0L192 233.4 59.5 100.9c-6.2-6.2-16.4-6.2-22.6 0s-6.2 16.4 0 22.6L169.4 256 36.9 388.5c-6.2 6.2-6.2 16.4 0 22.6s16.4 6.2 22.6 0L192 278.6 324.5 411.1z"/>
                        </svg>
                    </button>
                </div>
                <div class="mt-6">
                    <ul class="flex flex-col gap-8">
                        <li class="flex items-center gap-2">
                            <svg class="size-8 fill-blue-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M11.293 3.293a1 1 0 0 1 1.414 0l6 6 2 2a1 1 0 0 1-1.414 1.414L19 12.414V19a2 2 0 0 1-2 2h-3a1 1 0 0 1-1-1v-3h-2v3a1 1 0 0 1-1 1H7a2 2 0 0 1-2-2v-6.586l-.293.293a1 1 0 0 1-1.414-1.414l2-2 6-6Z" clip-rule="evenodd"/>
                            </svg>
                            <a href="#" class="max-sm:text-[18px]">صفحه اصلی</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="size-8 fill-blue-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M12 2a7 7 0 0 0-7 7 3 3 0 0 0-3 3v2a3 3 0 0 0 3 3h1a1 1 0 0 0 1-1V9a5 5 0 1 1 10 0v7.083A2.919 2.919 0 0 1 14.083 19H14a2 2 0 0 0-2-2h-1a2 2 0 0 0-2 2v1a2 2 0 0 0 2 2h1a2 2 0 0 0 1.732-1h.351a4.917 4.917 0 0 0 4.83-4H19a3 3 0 0 0 3-3v-2a3 3 0 0 0-3-3 7 7 0 0 0-7-7Zm1.45 3.275a4 4 0 0 0-4.352.976 1 1 0 0 0 1.452 1.376 2.001 2.001 0 0 1 2.836-.067 1 1 0 1 0 1.386-1.442 4 4 0 0 0-1.321-.843Z" clip-rule="evenodd"/>
                            </svg>
                            <a href="#services" class="max-sm:text-[18px]">خدمات</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="size-8 fill-blue-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-6 7 2 2 4-4m-5-9v4h4V3h-4Z"/>
                            </svg>

                            <a href="#portfolio" class="max-sm:text-[18px]">نمونه‌کارها</a>
                        </li>
                        <li class="flex items-center gap-2" >
                            <svg class="size-8 fill-blue-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                <path fill-rule="evenodd" d="M12 6a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Zm-1.5 8a4 4 0 0 0-4 4 2 2 0 0 0 2 2h7a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-3Zm6.82-3.096a5.51 5.51 0 0 0-2.797-6.293 3.5 3.5 0 1 1 2.796 6.292ZM19.5 18h.5a2 2 0 0 0 2-2 4 4 0 0 0-4-4h-1.1a5.503 5.503 0 0 1-.471.762A5.998 5.998 0 0 1 19.5 18ZM4 7.5a3.5 3.5 0 0 1 5.477-2.889 5.5 5.5 0 0 0-2.796 6.293A3.501 3.501 0 0 1 4 7.5ZM7.1 12H6a4 4 0 0 0-4 4 2 2 0 0 0 2 2h.5a5.998 5.998 0 0 1 3.071-5.238A5.505 5.505 0 0 1 7.1 12Z" clip-rule="evenodd"/>
                            </svg>

                            <a href="#about" class="max-sm:text-[18px]">درباره ما</a>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="size-8 fill-blue-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M7.978 4a2.553 2.553 0 0 0-1.926.877C4.233 6.7 3.699 8.751 4.153 10.814c.44 1.995 1.778 3.893 3.456 5.572 1.68 1.679 3.577 3.018 5.57 3.459 2.062.456 4.115-.073 5.94-1.885a2.556 2.556 0 0 0 .001-3.861l-1.21-1.21a2.689 2.689 0 0 0-3.802 0l-.617.618a.806.806 0 0 1-1.14 0l-1.854-1.855a.807.807 0 0 1 0-1.14l.618-.62a2.692 2.692 0 0 0 0-3.803l-1.21-1.211A2.555 2.555 0 0 0 7.978 4Z"/>
                            </svg>

                            <a href="#contact" class="max-sm:text-[18px]">تماس با ما</a>
                        </li>
                    </ul>
                </div>
                <hr class="mt-8 w-8/12 mx-auto text-gray-200">
                <div class="flex flex-col gap-6">
                    <div onclick="login('open')" class="flex items-center justify-center gap-4 mt-7 px-4 py-2 bg-blue-700 rounded-[20px] text-white cursor-pointer">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="lg:size-5  size-3.5 fill-white">
                                <path d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z"/>
                            </svg>
                        </div>
                        <div><div>ثبت نام </div></div>
                    </div>
                    <div class="flex justify-center">
                        <p class="flex text-center font-medium text-[16px] w-[65%]">با ما،ایده‌های دیجیتال خود را به واقعیت تبدیل کنید.</p>
                    </div>
                    <div class="w-full h-10 flex justify-center items-center gap-10">
                        <div class="w-5 h-5 items-center mb-2 ml-2">
                            <a href="" class="items-center">
                                <svg class="size-12 items-center fill-blue-900" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"  fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M21.7 8.037a4.26 4.26 0 0 0-.789-1.964 2.84 2.84 0 0 0-1.984-.839c-2.767-.2-6.926-.2-6.926-.2s-4.157 0-6.928.2a2.836 2.836 0 0 0-1.983.839 4.225 4.225 0 0 0-.79 1.965 30.146 30.146 0 0 0-.2 3.206v1.5a30.12 30.12 0 0 0 .2 3.206c.094.712.364 1.39.784 1.972.604.536 1.38.837 2.187.848 1.583.151 6.731.2 6.731.2s4.161 0 6.928-.2a2.844 2.844 0 0 0 1.985-.84 4.27 4.27 0 0 0 .787-1.965 30.12 30.12 0 0 0 .2-3.206v-1.516a30.672 30.672 0 0 0-.202-3.206Zm-11.692 6.554v-5.62l5.4 2.819-5.4 2.801Z" clip-rule="evenodd"/>
                                </svg>

                            </a>
                        </div>
                        <div class="w-5 h-5 items-center">
                            <a href="" class="items-center" >
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512 " class="size-9 fill-blue-900 items-center">
                                    <path d="M248,8C111.033,8,0,119.033,0,256S111.033,504,248,504,496,392.967,496,256,384.967,8,248,8ZM362.952,176.66c-3.732,39.215-19.881,134.378-28.1,178.3-3.476,18.584-10.322,24.816-16.948,25.425-14.4,1.326-25.338-9.517-39.287-18.661-21.827-14.308-34.158-23.215-55.346-37.177-24.485-16.135-8.612-25,5.342-39.5,3.652-3.793,67.107-61.51,68.335-66.746.153-.655.3-3.1-1.154-4.384s-3.59-.849-5.135-.5q-3.283.746-104.608,69.142-14.845,10.194-26.894,9.934c-8.855-.191-25.888-5.006-38.551-9.123-15.531-5.048-27.875-7.717-26.8-16.291q.84-6.7,18.45-13.7,108.446-47.248,144.628-62.3c68.872-28.647,83.183-33.623,92.511-33.789,2.052-.034,6.639.474,9.61,2.885a10.452,10.452,0,0,1,3.53,6.716A43.765,43.765,0,0,1,362.952,176.66Z"/>
                                </svg>
                            </a>
                        </div>
                        <div class="w-5 h-5 items-center">
                            <a href="" class="items-center">
                                <svg class="size-10 text-blue-900 items-center" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path fill="currentColor" fill-rule="evenodd" d="M3 8a5 5 0 0 1 5-5h8a5 5 0 0 1 5 5v8a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8Zm5-3a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3H8Zm7.597 2.214a1 1 0 0 1 1-1h.01a1 1 0 1 1 0 2h-.01a1 1 0 0 1-1-1ZM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm-5 3a5 5 0 1 1 10 0 5 5 0 0 1-10 0Z" clip-rule="evenodd"/>
                                </svg>
                            </a>
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="h-dvh fixed bg-black/50 top-0 left-0 w-1/3" onclick="hamberger_menu_items('close')"></div>
         </div>  
    </header>

    <div class="fixed top-0 w-full h-dvh flex right-0 justify-center invisible opacity-0 items-center transition-all duration-300 z-5" id="loginpupop">
        <div class="w-full h-full bg-black/50" onclick="login('clos')"></div>
        <div class="absolute w-11/12 md:w-6/12 lg:w-4/12  bg-white rounded-sm flex flex-col gap-2 p-5">
            <div class="flex justify-end">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="size-5 fill-black cursor-pointer transition-all duration-400 hover:rotate-180" onclick="login('clos')">
                    <path d="M324.5 411.1c6.2 6.2 16.4 6.2 22.6 0s6.2-16.4 0-22.6L214.6 256 347.1 123.5c6.2-6.2 6.2-16.4 0-22.6s-16.4-6.2-22.6 0L192 233.4 59.5 100.9c-6.2-6.2-16.4-6.2-22.6 0s-6.2 16.4 0 22.6L169.4 256 36.9 388.5c-6.2 6.2-6.2 16.4 0 22.6s16.4 6.2 22.6 0L192 278.6 324.5 411.1z"/>
                </svg>
            </div>
            <div class="w-full flex flex-col items-center sm:justify-between justify-between gap-0">
                <div class="w-1/3 flex items-center justify-center">
                    <img src="{{asset('storage/home/logo.webp')}}" alt="" class="min-w-40 max-w-40">
                </div>
                <form action="{{ route('User.LoginUser') }}" method="POST" id="logInForm" class="w-full mx-auto flex items-center flex-col sm:gap-3 gap-2 rounded-sm sm:p-6 px-4 sm:mt-2">
                    @csrf
                    <h1 class="text-xl font-bold">ورود</h1>
                    <input class="w-full rounded-sm bg-gray-300 p-3 outline-gray-400" name="phoneNumber" type="text" placeholder="شماره تلفن"
                        id="phoneNumberlogin">
                    <div id="phoneNumberSection"></div>

                    <input class="w-full rounded-sm bg-gray-300 p-3 hidden outline-gray-400" name="password" type="password"
                        placeholder="رمز عبور" id="passwordlogin">
                    <div id="passwordSection"></div>

                    <div class="w-full flex gap-2 justify-between" id="codeBox">
                        <input class="bg-gray-300 p-3 w-8/12 rounded-sm outline-gray-400" name="code" type="text" placeholder="کد"
                            id="codelogin">
                        <button type="button" onclick="sendCodelogin(this)"
                            class="bg-blue-700 min-w-3/10 max-w-4/10 text-center text-white flex items-center rounded-sm justify-center">ارسال
                            کد</button>
                    </div>
                    <div class="flex justify-between w-full mt-2">
                        <div class="flex gap-2 items-center">
                            <button type="button" class=" p-3 rounded-sm bg-blue-600 text-white text-center cursor-pointer" onclick="loginCode(event)"
                                id="submitBtn">ورود
                            </button>
                            <div class="w-9/12 flex flex-col items-center gap-3 p-2">
                                <span class="text-lg cursor-pointer" onclick="change('signup')">ثبت نام!</span>
                            </div>
                        </div>
                        <div class="flex gap-5 justify-between mt-4">
                            <div class="cursor-pointer hover:text-blue-500" onclick="loginWithPass(this)">ورود با پسورد</div>
                        </div>
                    </div>
                </form>
                <form action="{{ route('User.createSignup') }}" method="POST" id="signupForm" class="w-full mx-auto invisible opacity-0 flex items-center flex-col absolute sm:gap-3 gap-2 rounded-3xl sm:p-6 px-4 sm:mt-2">
                    @csrf
                    @if(session('message'))
                        <script>
                            link = "{{ url('/') }}/";
                            alert(@json(session('message')));
                            location.assign(link + 'login')
                        </script>
                    @endif
                    <h1 class="text-2xl font-bold">ثبت نام</h1>
                    <input class="w-full rounded-sm bg-gray-300 p-3" name="phoneNumber" type="text" placeholder="شماره تلفن"
                        id="phoneNumber" value="{{ old("phoneNumber") }}">
                    <div id="phoneNumberSection"></div>
                    <!-- @error("phoneNumber")
                        <div class="text-red-500">{{ $message }}</div>
                    @enderror -->
                    <input class="w-full rounded-sm bg-gray-300 p-3" name="password" type="password" placeholder="رمز عبور"
                        id="password" value="{{ old("password") }}">
                    <div id="passwordSection"></div>

                    <div class="w-full flex gap-2 justify-between">
                        <input class="bg-gray-300 p-3 w-8/12 rounded-sm" name="code" type="text" placeholder="کد"
                            id="code">
                        <button type="button" onclick="sendCode(this)"
                            class="bg-blue-700 min-w-3/10 max-w-4/10 text-center text-white flex items-center rounded-sm justify-center">ارسال
                            کد</button>
                    </div>
                    <!-- @error("password")
                        <div class="text-red-400">{{ $message }}</div>
                    @enderror -->
                    <div class="w-full justify-center flex items-center gap-3 p-2">
                    <button class="p-3 rounded-sm bg-blue-600 text-white" onclick="signUp(event)">ثبت نام</button>
                        <span class=" text-lg cursor-pointer" onclick="change('login')">ورود!</span>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        let api = "{{ url('/api') }}/"
        var route={
            userSend_code:'{{route("User.send_code")}}',
            CheckActivationCode:"{{route('User.CheckActivationCode')}}",
            userLogincode:"{{route('User.logincode')}}",
            userLoginPass:"{{route('User.loginPass')}}",
            usersendLoginCode:"{{route('User.sendLoginCode')}}"
        }
    </script>
