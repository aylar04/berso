<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Berso Web Design Group">
    <meta name="keywords" content="HTML, CSS, JS, Berso, Web Design, Web Development">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>berso</title>
    <script src="{{ asset('assets/js/tailwind.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/berso.css') }}">

</head>

<body
    class="font-['Darbareh-VF'] selection:bg-blue-600 selection:text-[#fafafa] [&::-webkit-scrollbar]:w-2  [&::-webkit-scrollbar-thumb]:bg-gradient-to-t [&::-webkit-scrollbar-thumb]:from-[#233561] [&::-webkit-scrollbar-thumb]:via-[#1e40af] [&::-webkit-scrollbar-thumb]:to-[#38bdf8]  [&::-webkit-scrollbar-thumb]:rounded-full">

    @include('header')
    <main>
        <!-- Who-We-Are Section -->
        <section class="w-full bg-[#fafafa] text-[#160F46] reveal translate-y-10 opacity-0 transition-all duration-400 ease-out">
            <div class="w-10/12 mx-auto">
                <div class="py-15 flex justify-between items-center gap-10 max-lg:flex-col max-md:text-center">

                    <!-- top content (2xl and lower) -->
                    <div class="lg:w-8/12 w-full flex justify-between items-center gap-5 max-md:flex-col max-lg:order-1">

                        <!-- right-content -->
                        <div class="md:w-2/12 w-full flex flex-col  max-md:flex-row justify-between gap-5 reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <div class="w-full flex flex-col items-center gap-2 max-sm:gap-1 text-center">
                                <!-- persian numerals ٠١٢٣٤٥٦٧٨٩ -->
                                <div class="relative flex justify-center items-center bg-blue-100 sm:p-2 p-1.5 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class=" max-xl:size-8 size-9 max-sm:size-7 text-blue-600">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
                                    </svg>
                                </div>
                                <p class="text-gray-600 max-md:text-xs max-xl:text-sm">
                                    <span class="block text-black text-xl max-xl:text-lg font-semibold max-md:text-base">10+</span>
                                    <span>پروژه موفق</span>
                                </p>
                            </div>

                            <!-- seperator line -->
                            <div class="h-15 border border-gray-400 max-sm:mx-1 sm:mx-7 md:hidden reveal translate-y-10 opacity-0 transition-all duration-600 ease-out"></div>

                            <div class="w-full flex flex-col items-center gap-2 max-sm:gap-1 text-center">
                                <!-- persian numerals ٠١٢٣٤٥٦٧٨٩ -->
                                <div class="relative flex justify-center items-center bg-blue-100 sm:p-2 p-1.5 rounded-full">

                                    <svg xmlns="http://www.w3.org/2000/svg" shape-rendering="geometricPrecision" text-rendering="geometricPrecision" image-rendering="optimizeQuality" fill-rule="evenodd" clip-rule="evenodd" viewBox="0 0 512 388.14" class="max-xl:size-8 size-9 max-sm:size-7 fill-blue-600">
                                        <path d="m360 .02 21.53 1.12c10.07.51 17.88 9.18 17.35 19.23l-1.03 19.95c9.64 3.42 18.64 8.11 26.85 13.82l15.59-14.05c7.49-6.75 19.12-6.16 25.88 1.34l14.43 16c6.76 7.49 6.15 19.13-1.33 25.88l-16.73 15.11c4.1 8.45 7.18 17.49 9.1 26.93l22.97 1.19c10.07.51 17.88 9.16 17.36 19.24l-1.11 21.52c-.51 10.07-9.18 17.88-19.24 17.36l-23.2-1.2a113.69 113.69 0 0 1-11.88 25.56l15.37 17.05c6.75 7.48 6.15 19.13-1.34 25.88l-16 14.44c-7.49 6.75-19.13 6.13-25.88-1.34l-14.53-16.1c-8.53 4.66-17.71 8.26-27.34 10.63v-56.17c20.01-8.72 34.46-28.18 35.66-51.46 1.69-32.79-23.52-60.74-56.31-62.43-19.74-1.01-37.73 7.72-49.29 21.99h-66.17c3.42-10.11 8.2-19.55 14.12-28.14l-10.52-11.66c-6.75-7.48-6.15-19.13 1.33-25.88l16.02-14.44c7.47-6.74 19.12-6.14 25.87 1.34l11.38 12.6c9.64-4.74 20.03-8.15 30.91-10.02l.93-17.92C341.28 7.32 349.93-.49 360 .02zM188.23 257.05h-25.91c-.83 0-1.47.66-1.47 1.49v54.6c0 .83.64 1.49 1.47 1.49h25.88c.83 0 1.48-.66 1.48-1.49v-54.6c0-.82-.62-1.49-1.45-1.49zM19.91 141.15h93.21v-25.76c0-7.76 6.34-14.1 14.09-14.1h96.13c7.75 0 14.09 6.34 14.09 14.1v25.76h93.21c10.9 0 19.91 9.02 19.91 19.91v48.1c-22.51 15.43-45.73 28.58-69.67 39.31-24.07 10.78-48.89 19.14-74.57 24.91v-19.23c0-8.88-7.15-16.04-16.03-16.04h-30.04c-8.88 0-16.03 7.16-16.03 16.04v18.79C119.22 267.21 95 259 71.52 248.47 46.93 237.46 23.1 223.85 0 207.87v-46.81c0-10.91 9.01-19.91 19.91-19.91zm330.64 96.54v130.54a19.7 19.7 0 0 1-5.87 14.04c-3.63 3.61-8.6 5.87-14.04 5.87H19.91c-5.5 0-10.46-2.26-14.03-5.87C2.25 378.64 0 373.68 0 368.23V236.49c19.65 12.6 39.88 23.62 60.68 32.94 26.85 12.05 54.69 21.26 83.55 27.42v20.68c0 8.88 7.16 16.04 16.04 16.04h30.04c8.87 0 16.03-7.16 16.03-16.04v-20.3c29.41-6.16 58.01-15.52 85.42-27.82 20.14-9.02 39.73-19.63 58.79-31.72zm-212.56-117.2c-.95 0-1.79.85-1.79 1.8v18.31h78.13v-18.31c0-.96-.85-1.8-1.79-1.8h-74.55z" />
                                    </svg>
                                </div>
                                <p class="text-gray-600 max-md:text-xs max-xl:text-sm">
                                    <span class="block text-black text-xl max-xl:text-lg font-semibold max-md:text-base">3 سال</span>
                                    <span>تجربه کاری </span>
                                </p>
                            </div>

                            <!-- seperator line -->
                            <div class="h-15 border border-gray-400 max-sm:mx-1 sm:mx-7 md:hidden reveal translate-y-10 opacity-0 transition-all duration-600 ease-out"></div>

                            <div class="w-full flex flex-col items-center gap-2 max-sm:gap-1 text-center">
                                <!-- persian numerals ٠١٢٣٤٥٦٧٨٩ -->
                                <div class="relative flex justify-center items-center bg-blue-100 sm:p-2 p-1.5 rounded-full">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="max-xl:size-7 size-8 max-sm:size-6 fill-blue-600">
                                        <path d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z" />
                                    </svg>
                                </div>
                                <p class="text-gray-600 max-md:text-xs max-xl:text-sm">
                                    <span class="block text-black text-xl max-xl:text-lg font-semibold max-md:text-base">98%</span>
                                    <span>رضایت مشتریان</span>
                                </p>
                            </div>
                        </div>

                        <!-- seperator line -->
                        <div class="h-80 border border-gray-400 max-md:hidden reveal translate-y-10 opacity-0 transition-all duration-600 ease-out"></div>

                        <!-- center-content -->
                        <div class="md:w-10/12 w-full flex flex-col justify-center max-md:justify-start max-md:-order-1 reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <h2 class="mb-2 max-md:mb-1 text-3xl max-xl:text-2xl font-bold select-none max-md:text-xl">ما یک تیم خلاق، متخصص و عاشق فناوری هستیم.</h2>
                            <p class="my-2 xl:text-lg text-gray-600 max-md:text-sm">تیم برسو با هدف ارائه راهکار های نوین و حرفه&#x200C;ای در زمینه طراحی سایت، مشاوره کسب&#x200C;وکار های آنلاین و بازاریابی دیجیتال فعالیت می&#x200C;کند. ما باور داریم که هر کسب&#x200C;وکار داستان منحصر به فرد دارد و با اعتماد به تیم ما می&#x200C;تواند آن را به بهترین نسخه خودش تبدیل کند.</p>
                            <a href="##" class="max-md:hidden max-md:self-center max-md:px-2 max-md:py-1 mt-2 border-2 border-blue-600 rounded-4xl px-5 py-2 self-start flex gap-2 xl:text-xl text-lg max-md:text-sm text-blue-600 font-medium transition-all duration-300 hover:-translate-x-1 hover:bg-blue-600 hover:text-[#fafafa] hover:font-bold active:-translate-x-1 active:bg-blue-600 active:text-[#fafafa] active:font-bold focus:bg-blue-600 focus:font-bold focus:text-[#fafafa] md:delay-50">
                                بیشتر درباره ما
                                <svg class="w-4 max-md:w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2">
                                    <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                        <a href="##" class="md:hidden max-md:self-center max-md:px-2 max-md:py-1 mt-2 border-2 border-blue-600 rounded-4xl px-5 py-2 self-start flex gap-2 xl:text-xl text-lg max-md:text-sm text-blue-600 font-medium transition-all duration-300 hover:-translate-x-1 hover:bg-blue-600 hover:text-[#fafafa] hover:font-bold active:-translate-x-1 active:bg-blue-600 active:text-[#fafafa] active:font-bold focus:bg-blue-600 focus:font-bold focus:text-[#fafafa] md:delay-50">
                            بیشتر درباره ما
                            <svg class="w-4 max-md:w-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2">
                                <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>

                    <!-- left-content -->
                    <div class="lg:w-4/12 max-lg:min-w-1/2 max-lg:max-w-full lg:max-h-120 max-h-90 max-md:max-h-70 aspect-video relative reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                        <video class="w-full h-full rounded-lg bg-black" controls autoplay muted loop playsinline>
                            <source src="vid/Berso-introduction.mp4" type="video/mp4">
                            Your Browser Does Not Support the Video!
                        </video>
                        <!-- <button class="absolute top-5 right-5 max-md:top-3 max-md:right-3 text-white hover:cursor-pointer" onclick="unmuteVideo(this)">
                            <svg id="muted" class="size-15 max-md:size-10 opacity-20 hover:opacity-100 hover:-translate-x-1 transition-all duration-300 ease-out delay-50" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 9.75 19.5 12m0 0 2.25 2.25M19.5 12l2.25-2.25M19.5 12l-2.25 2.25m-10.5-6 4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z"/>
                            </svg>
                            <svg id="unmuted" class="size-15 max-md:size-10 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.114 5.636a9 9 0 0 1 0 12.728M16.463 8.288a5.25 5.25 0 0 1 0 7.424M6.75 8.25l4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
                            </svg>
                        </button> -->
                    </div>
                </div>
            </div>
        </section>

        <!-- Value Proposition Section -->
        <section class="w-full bg-[#160F46] text-[#fafafa] reveal translate-y-10 opacity-0 transition-all duration-400 ease-out">
            <div class="w-10/12 mx-auto">
                <div class="py-15 flex justify-between items-center gap-5 max-lg:flex-col max-lg:-order-1">

                    <!-- right content -->
                    <div class="xl:w-55/100 lg:w-1/2 max-lg:w-full max-lg:order-2 grid xl:grid-cols-3 max-lg:grid-cols-3 max-md:grid-cols-2 lg:grid-cols-2 sm:gap-3 gap-1.5">
                        <div class="w-full flex justify-between items-center xl:px-4 px-2.5 xl:py-3 py-2.5 border-2 border-[#092E5A] rounded-2xl reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <div class="flex flex-col gap-1">
                                <p class="font-bold max-md:text-xs max-sm:text-[11px] text-sm max-md:font-semibold select-none">تجربه و تخصص</p>
                                <p class="text-[#7D8591] text-xs max-sm:text-[10px] font-medium max-xl:text-xs  select-none">تیم حرفه ای و با تجریه</p>
                            </div>
                            <div class="sm:p-2 p-1.5 bg-[#092E5A] rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 max-lg:size-4 max-sm:size-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                                </svg>
                            </div>
                        </div>
                        <div class="w-full flex justify-between items-center xl:px-4 px-2.5 xl:py-3 py-2.5 border-2 border-[#092E5A] rounded-2xl reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <div class="flex flex-col gap-1">
                                <p class="font-bold max-md:text-xs max-sm:text-[11px] text-sm max-md:font-semibold select-none">تجربه و تخصص</p>
                                <p class="text-[#7D8591] text-xs max-sm:text-[10px] font-medium max-xl:text-xs  select-none">تیم حرفه ای و با تجریه</p>
                            </div>
                            <div class="sm:p-2 p-1.5 bg-[#092E5A] rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 max-lg:size-4 max-sm:size-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                                </svg>
                            </div>
                        </div>
                        <div class="w-full flex justify-between items-center xl:px-4 px-2.5 xl:py-3 py-2.5 border-2 border-[#092E5A] rounded-2xl reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <div class="flex flex-col gap-1">
                                <p class="font-bold max-md:text-xs max-sm:text-[11px] text-sm max-md:font-semibold select-none">تجربه و تخصص</p>
                                <p class="text-[#7D8591] text-xs max-sm:text-[10px] font-medium max-xl:text-xs  select-none">تیم حرفه ای و با تجریه</p>
                            </div>
                            <div class="sm:p-2 p-1.5 bg-[#092E5A] rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 max-lg:size-4 max-sm:size-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                                </svg>
                            </div>
                        </div>
                        <div class="w-full flex justify-between items-center xl:px-4 px-2.5 xl:py-3 py-2.5 border-2 border-[#092E5A] rounded-2xl reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <div class="flex flex-col gap-1">
                                <p class="font-bold max-md:text-xs max-sm:text-[11px] text-sm max-md:font-semibold select-none">تجربه و تخصص</p>
                                <p class="text-[#7D8591] text-xs max-sm:text-[10px] font-medium max-xl:text-xs  select-none">تیم حرفه ای و با تجریه</p>
                            </div>
                            <div class="sm:p-2 p-1.5 bg-[#092E5A] rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 max-lg:size-4 max-sm:size-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                                </svg>
                            </div>
                        </div>
                        <div class="w-full flex justify-between items-center xl:px-4 px-2.5 xl:py-3 py-2.5 border-2 border-[#092E5A] rounded-2xl reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <div class="flex flex-col gap-1">
                                <p class="font-bold max-md:text-xs max-sm:text-[11px] text-sm max-md:font-semibold select-none">تجربه و تخصص</p>
                                <p class="text-[#7D8591] text-xs max-sm:text-[10px] font-medium max-xl:text-xs  select-none">تیم حرفه ای و با تجریه</p>
                            </div>
                            <div class="sm:p-2 p-1.5 bg-[#092E5A] rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 max-lg:size-4 max-sm:size-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                                </svg>
                            </div>
                        </div>
                        <div class="w-full flex justify-between items-center xl:px-4 px-2.5 xl:py-3 py-2.5 border-2 border-[#092E5A] rounded-2xl reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <div class="flex flex-col gap-1">
                                <p class="font-bold max-md:text-xs max-sm:text-[11px] text-sm max-md:font-semibold select-none">تجربه و تخصص</p>
                                <p class="text-[#7D8591] text-xs max-sm:text-[10px] font-medium max-xl:text-xs  select-none">تیم حرفه ای و با تجریه</p>
                            </div>
                            <div class="sm:p-2 p-1.5 bg-[#092E5A] rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 max-lg:size-4 max-sm:size-3.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                                </svg>
                            </div>
                        </div>


                    </div>

                    <!-- seperator line -->
                    <div class="max-lg:order-1 max-lg:w-2/3 max-lg:h-auto h-32 border border-cyan-400 reveal translate-y-10 opacity-0 transition-all duration-600 ease-out"></div>

                    <!-- top content (xl and lower) -->
                    <div class="xl:w-45/100 lg:w-1/2 max-lg:w-full flex justify-between items-center gap-1">
                        <!-- center content -->
                        <div class="lg:w-67/100 sm:w-80/100 max-sm:text-center flex flex-col justify-center gap-5 reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <p class="max-xl:text-sm text-cyan-400 select-none">ارزش های پیشنهادی ما</p>
                            <h2 class="xl:text-2xl lg:text-xl md:text-2xl max-md:text-xl font-bold select-none">چرا برسو را انتخاب کنید؟</h2>
                            <p class="xl:text-sm text-xs text-gray-300">ما با ارائه خدماتی حرفه&#x200C;ای و متناسب با نیاز کسب&#x200C;وکار شما، مسیر رشد دیجیتال را ساده&#x200C;تر، سریع&#x200C;تر و مطمئن&#x200C;تر می&#x200C;کنیم.</p>
                        </div>

                        <!-- left content -->
                        <img class="lg:w-33/100 sm:w-20/100 sm:block hidden reveal translate-y-10 opacity-0 transition-all duration-600 ease-out" src="{{asset('assets/img/value Proposition.webp')}}" alt="question mark image">
                    </div>
                </div>
            </div>
        </section>

        <!-- Business Idea Section -->
        <section class="w-full bg-[#fafafa] text-[#160F46] reveal translate-y-10 opacity-0 transition-all duration-400 ease-out">
            <div class="w-10/12 mx-auto">
                <div class="py-15 w-full max-lg:relative  flex max-lg:flex-col justify-between items-center gap-10">

                    <!-- right-content -->
                    <div class="2xl:w-40/100 xl:w-30/100 lg:w-35/100 w-full max-sm:text-center flex flex-col">
                        <h2 class="text-3xl font-bold select-none max-md:text-xl/8">ایده هایی که برای کسب&#x200C;وکارتان داریم...</h2>
                        <p class="my-2 text-gray-600 max-md:text-sm/6">ما در هر یک از این حوزه ها با تخصص و تجربه&#x200C;ای که داریم، راهکار هایی می&#x200C;دهیم که به رشد کسب&#x200C;وکارتان کمک می&#x200C;کند.</p>
                        <a href="##" class="max-lg:hidden self-start max-sm:self-center max-md:px-2 max-md:py-1 mt-5 border-2 border-blue-600 rounded-4xl px-5 py-2 flex gap-2 text-xl text-blue-600 max-md:text-sm font-medium transition-all duration-300 hover:-translate-x-1 hover:bg-blue-600 hover:text-[#fafafa] hover:font-bold active:-translate-x-1 active:bg-blue-600 active:text-[#fafafa] active:font-bold focus:bg-blue-600 focus:text-[#fafafa] focus:font-bold md:delay-50">
                            مشاهده همه
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="w-4 max-md:w-3">
                                <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>

                    <!-- left-content -->
                    <div class="w-full 2xl:w-60/100 xl:w-70/100 lg:w-65/100 grid 2xl:grid-cols-3 xl:grid-cols-2 sm:grid-cols-2 gap-7">
                        <div class="reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <a href="##" class="lg:h-50 xl:h-52 md:h-55 sm:h-51 h-42 flex flex-col gap-3 p-4 border rounded-lg shadow-md shadow-yellow-700 z-2 transition-all hover:bg-yellow-200 focus:bg-yellow-200 focus:outline-none hover:translate-y-2 active:translate-y-2 sm:hover:translate-x-2 sm:hover:-translate-y-2 active:shadow-none md:active:bg-yellow-100 duration-250 ease-in-out sm:delay-100">
                                <div class="flex justify-between items-center">
                                    <p class="text-xl max-md:text-lg font-bold">طلا فروشی</p>
                                    <div class="flex relative justify-center items-center bg-yellow-200 p-1 rounded-lg">
                                        <svg class="size-8 z-[1] fill-yellow-600" viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg">
                                            <title>gold-bar</title>
                                            <path d="M11.652 19.245l-0.001-0.001-0.005-0.003zM30.671 16.098l-2.207-5.839-8.022-4.361-16.624 8.861-2.431 6.495 9.8 5.214 0.161-7.067-7.624-4.353 0.654 0.346-0.373-0.215 1.332 0.708-1.212-0.708 7.526 4.065 16.205-8.376-2.594 1.424 3.037-1.551-6.011 3.183-10.434 5.727-0.668 6.816 19.484-10.371zM11.976 17.206l-4.389-2.342 4.269 1.32 13.070-5.8-12.95 6.822z"></path>
                                        </svg>
                                        <!-- <div class="absolute bg-yellow-200 size-10 rounded-lg"></div> -->
                                    </div>
                                </div>
                                <div class="h-full max-md:text-sm sm:py-2 overflow-y-auto pl-1 text-start [&::-webkit-scrollbar]:w-1  [&::-webkit-scrollbar-thumb]:bg-[#8B8B8B]  [&::-webkit-scrollbar-thumb]:rounded-full">
                                    <p>پشتیبانی فنی، امنیت و بروزرسانی مستمر وبسایت به همراه و چای قهوه فراوان هنگام فکر کردن به موضوعات مختلف و خاک الک کردن و آب در هاون کوبیدن</p>
                                </div>
                            </a>
                        </div>

                        <div class="reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <a href="##" class="lg:h-50 xl:h-52 md:h-55 sm:h-51 h-42 flex flex-col gap-3 p-4 border rounded-lg shadow-md shadow-[#5C4221] z-2 transition-all hover:bg-[#E7D3B4] focus:bg-[#E7D3B4] focus:outline-none hover:translate-y-2 active:translate-y-3 2xl:hover:-translate-y-3 2xl:hover:translate-x-0 sm:hover:-translate-x-2 sm:hover:-translate-y-2 active:shadow-none md:active:bg-[#F5EBDD] duration-250 ease-in-out sm:delay-100">
                                <div class="flex justify-between items-center">
                                    <p class="text-xl max-md:text-lg font-bold">کافه و رستوران</p>
                                    <div class="flex relative justify-center items-center bg-[#E7D3B4] p-1 rounded-lg">
                                        <svg class="size-8 z-[1]" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <title>coffee</title>
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <g id="Environment / Coffee">
                                                    <path id="Vector" d="M4 20H10.9433M10.9433 20H11.0567M10.9433 20C10.9622 20.0002 10.9811 20.0002 11 20.0002C11.0189 20.0002 11.0378 20.0002 11.0567 20M10.9433 20C7.1034 19.9695 4 16.8468 4 12.9998V8.92285C4 8.41305 4.41305 8 4.92285 8H17.0767C17.5865 8 18 8.41305 18 8.92285V9M11.0567 20H18M11.0567 20C14.8966 19.9695 18 16.8468 18 12.9998M18 9H19.5C20.8807 9 22 10.1193 22 11.5C22 12.8807 20.8807 14 19.5 14H18V12.9998M18 9V12.9998M15 3L14 5M12 3L11 5M9 3L8 5" stroke="#160F46" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </g>
                                            </g>
                                        </svg>
                                        <!-- <div class="absolute "></div> -->
                                    </div>
                                </div>
                                <div class="h-full max-md:text-sm sm:py-2 overflow-y-auto [&::-webkit-scrollbar]:w-1  [&::-webkit-scrollbar-thumb]:bg-[#8B8B8B]  [&::-webkit-scrollbar-thumb]:rounded-full pl-1 text-start">
                                    <p>پشتیبانی فنی، امنیت و بروزرسانی مستمر وبسایت به همراه چای و قهوه فراوان هنگام فکر کردن به موضوعات مختلف و خاک الک کردن و آب در هاون کوبیدن</p>
                                </div>
                            </a>
                        </div>

                        <div class="reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <a href="##" class="lg:h-50 xl:h-52 md:h-55 sm:h-51 h-42 flex flex-col gap-3 p-4 border rounded-lg shadow-md shadow-purple-900 z-2 transition-all hover:bg-purple-200 focus:bg-purple-200 focus:outline-none max-sm:hover:translate-y-2 active:translate-y-2 2xl:hover:-translate-x-2 2xl:hover:-translate-y-2  sm:hover:translate-x-3 active:shadow-none md:active:bg-purple-100 duration-250 ease-in-out sm:delay-100">
                                <div class="flex justify-between items-center">
                                    <p class="text-xl max-md:text-lg font-bold">بازی های فکری</p>
                                    <div class="flex relative justify-center items-center p-1 bg-purple-200 rounded-lg">
                                        <svg class="size-8 z-[1]" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <title>puzzle</title>
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <g id="Environment / Puzzle">
                                                    <path id="Vector" d="M20 7H17.8486C17.3511 7 17 6.49751 17 6C17 4.34315 15.6569 3 14 3C12.3431 3 11 4.34315 11 6C11 6.49751 10.6488 7 10.1513 7H8C7.44771 7 7 7.44772 7 8V10.1513C7 10.6488 6.49751 11 6 11C4.34315 11 3 12.3431 3 14C3 15.6569 4.34315 17 6 17C6.49751 17 7 17.3511 7 17.8486V20C7 20.5523 7.44771 21 8 21L20 21C20.5523 21 21 20.5523 21 20V17.8486C21 17.3511 20.4975 17 20 17C18.3431 17 17 15.6569 17 14C17 12.3431 18.3431 11 20 11C20.4975 11 21 10.6488 21 10.1513L21 8C21 7.44772 20.5523 7 20 7Z" stroke="#160F46" stroke-width="2.16" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </g>
                                            </g>
                                        </svg>
                                        <!-- <div class="absolute bg-purple-200 size-10 rounded-lg"></div> -->
                                    </div>
                                </div>
                                <div class="h-full max-md:text-sm sm:py-2 overflow-y-auto [&::-webkit-scrollbar]:w-1  [&::-webkit-scrollbar-thumb]:bg-[#8B8B8B]  [&::-webkit-scrollbar-thumb]:rounded-full pl-1">
                                    <p>پشتیبانی فنی، امنیت و بروزرسانی مستمر وبسایت به همراه چای و قهوه فراوان هنگام فکر کردن به موضوعات مختلف و خاک الک کردن و آب در هاون کوبیدن</p>
                                </div>
                            </a>
                        </div>

                        <div class="reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <a href="##" class="lg:h-50 xl:h-52 md:h-55 sm:h-51 h-42 flex flex-col gap-3 p-4 border rounded-lg shadow-md shadow-green-900 z-2 transition-all hover:bg-green-200 focus:bg-green-200 focus:outline-none max-sm:hover:translate-y-2 active:translate-y-2 2xl:hover:translate-x-2 2xl:hover:translate-y-2   sm:hover:-translate-x-3 active:shadow-none md:active:bg-green-100 duration-250 ease-in-out sm:delay-100">
                                <div class="flex justify-between items-center">
                                    <p class="text-xl max-md:text-lg font-bold">معلمان</p>
                                    <div class="flex relative justify-center items-center bg-green-200 p-1 rounded-lg">
                                        <svg class="size-8 z-[1]" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <title>graduation-hat</title>
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path d="M10.05 2.53004L4.03002 6.46004C2.10002 7.72004 2.10002 10.54 4.03002 11.8L10.05 15.73C11.13 16.44 12.91 16.44 13.99 15.73L19.98 11.8C21.9 10.54 21.9 7.73004 19.98 6.47004L13.99 2.54004C12.91 1.82004 11.13 1.82004 10.05 2.53004Z" stroke="#160F46" stroke-width="2.208" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M5.63 13.08L5.62 17.77C5.62 19.04 6.6 20.4 7.8 20.8L10.99 21.86C11.54 22.04 12.45 22.04 13.01 21.86L16.2 20.8C17.4 20.4 18.38 19.04 18.38 17.77V13.13" stroke="#160F46" stroke-width="2.208" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M21.4 15V9" stroke="#160F46" stroke-width="2.208" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </g>
                                        </svg>
                                        <!-- <div class="absolute bg-green-200 size-10 rounded-lg"></div> -->
                                    </div>
                                </div>
                                <div class="h-full max-md:text-sm sm:py-2 overflow-y-auto [&::-webkit-scrollbar]:w-1  [&::-webkit-scrollbar-thumb]:bg-[#8B8B8B]  [&::-webkit-scrollbar-thumb]:rounded-full pl-1">
                                    <p>پشتیبانی فنی، امنیت و بروزرسانی مستمر وبسایت به همراه چای و قهوه فراوان هنگام فکر کردن به موضوعات مختلف و خاک الک کردن و آب در هاون کوبیدن</p>
                                </div>
                            </a>
                        </div>

                        <div class="reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <a href="##" class="lg:h-50 xl:h-52 md:h-55 sm:h-51 h-42 flex flex-col gap-3 p-4 border rounded-lg shadow-md shadow-blue-900 z-2 transition-all hover:bg-blue-200 focus:bg-blue-200 focus:outline-none max-sm:hover:translate-y-2 sm:hover:translate-x-2 sm:hover:translate-y-2 xl:hover:translate-y-3 xl:hover:translate-x-0 active:translate-y-2 active:shadow-none md:active:bg-blue-100 duration-250 ease-in-out md:delay-100">
                                <div class="flex justify-between items-center">
                                    <p class="text-xl max-md:text-lg font-bold">پزشکان</p>
                                    <div class="flex relative justify-center items-center bg-blue-200 p-1 rounded-lg">
                                        <svg class="size-8 z-[1]" fill="#160F46" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <title>stethoscope</title>
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path d="M21,12.812V16A7,7,0,0,1,7,16V14.92A7.006,7.006,0,0,1,1,8V2A1,1,0,0,1,2,1H5A1,1,0,0,1,5,3H3V8A5,5,0,0,0,13,8V3H11a1,1,0,0,1,0-2h3a1,1,0,0,1,1,1V8a7.006,7.006,0,0,1-6,6.92V16a5,5,0,0,0,10,0V12.812a3,3,0,1,1,2,0Z"></path>
                                            </g>
                                        </svg>
                                        <!-- <div class="absolute bg-blue-200 size-10 rounded-lg"></div> -->
                                    </div>
                                </div>
                                <div class="h-full max-md:text-sm sm:py-2 overflow-y-auto [&::-webkit-scrollbar]:w-1  [&::-webkit-scrollbar-thumb]:bg-[#8B8B8B]  [&::-webkit-scrollbar-thumb]:rounded-full pl-1">
                                    <p>پشتیبانی فنی، امنیت و بروزرسانی مستمر وبسایت به همراه چای و قهوه فراوان هنگام فکر کردن به موضوعات مختلف و خاک الک کردن و آب در هاون کوبیدن</p>
                                </div>
                            </a>
                        </div>

                        <div class="reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <a href="##" class="lg:h-50 xl:h-52 md:h-55 sm:h-51 h-42 flex flex-col gap-3 p-4 border rounded-lg shadow-md shadow-stone-900 z-2 transition-all hover:bg-stone-200 focus:bg-stone-200 focus:outline-none hover:translate-y-2 sm:hover:-translate-x-2 active:translate-y-2 hover:translate-y-2 active:shadow-none md:active:bg-[#F0F0EE] duration-250 ease-in-out sm:delay-100">
                                <div class="flex justify-between items-center">
                                    <p class="text-xl max-md:text-lg font-bold">وکلا</p>
                                    <div class="flex bg-stone-200 p-1 rounded-lg justify-center items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="size-8 z-[1]" fill="#160F46" fill="#e3e3e3">
                                            <title>judge-hammer</title>
                                            <path d="M4,21V19H16v2H4Zm5.65-4.85L4,10.5L6.1,8.35L11.8,14L9.65,16.15ZM16,9.8L10.35,4.1L12.5,2l5.65,5.65L16,9.8ZM20.6,20L7.55,6.95l1.4-1.4L22,18.6L20.6,20Z" />
                                        </svg>
                                    </div>
                                </div>
                                <div class="h-full max-md:text-sm sm:py-2 overflow-y-auto [&::-webkit-scrollbar]:w-1  [&::-webkit-scrollbar-thumb]:bg-[#8B8B8B]  [&::-webkit-scrollbar-thumb]:rounded-full pl-1">
                                    <p>پشتیبانی فنی، امنیت و بروزرسانی مستمر وبسایت به همراه چای و قهوه فراوان هنگام فکر کردن به موضوعات مختلف و خاک الک کردن و آب در هاون کوبیدن</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <a href="##" class="lg:hidden self-end max-sm:self-center max-md:px-2 max-md:py-1 border-2 border-blue-600 rounded-4xl px-5 py-2 flex gap-2 text-xl text-blue-600 max-md:text-sm font-medium transition-all duration-300 hover:-translate-x-1 hover:bg-blue-600 hover:text-[#fafafa] hover:font-bold active:-translate-x-1 active:bg-blue-600 active:text-[#fafafa] active:font-bold focus:bg-blue-600 focus:text-[#fafafa] focus:font-bold md:delay-50">
                        مشاهده همه
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="w-4 max-md:w-3">
                            <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- Portfolio Section -->
        <section class="w-full bg-[#160F46] text-[#fafafa] reveal translate-y-10 opacity-0 transition-all duration-400 ease-out">
            <div class="w-10/12 mx-auto">
                <div class="max-xl:relative py-15 flex max-xl:flex-col justify-between items-center gap-10">

                    <!-- right content -->
                    <div class=" w-full flex max-lg:flex-wrap lg:justify-between justify-center items-center gap-5">
                        <a href="##" class="xl:w-65 lg:w-75 sm:w-64 md:w-77 w-full xl:h-55 lg:h-65 sm:h-54 md:h-67 h-65 bg-white flex flex-col justify-center items-center rounded-[16px] overflow-hidden reveal translate-y-10 opacity-0 transition-all duration-600 ease-out p-2 group">
                            <div class="w-full h-7/10">
                                <img src="{{asset('assets/img/rezume_berso.webp')}}" alt="question mark image" class="bg-red-500 rounded-[8px] w-full h-full">
                            </div>
                            <div class="w-full h-3/10 flex justify-between items-center bg-white text-[#160F46] font-[500]">
                                <div class="">
                                    <h3 class="text-lg font-[600]">سایت باشگاه ورزشی</h3>
                                    <p>طراحی سایت / سئو</p>
                                </div>
                                <div class="size-8 flex justify-center items-center bg-blue-200 group-hover:bg-blue-300 group-active:bg-blue-300 rounded-full transition-all duration-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="w-4 max-md:w-3">
                                        <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                        <a href="##" class="xl:w-65 lg:w-75 sm:w-64 md:w-77 w-full xl:h-55 lg:h-65 sm:h-54 md:h-67 h-65 bg-white flex flex-col justify-center items-center rounded-[16px] overflow-hidden reveal translate-y-10 opacity-0 transition-all duration-600 ease-out p-2 group">
                            <div class="w-full h-7/10">
                                <img src="{{asset('assets/img/rezume_berso.webp')}}" alt="question mark image" class="bg-red-500 rounded-[8px] w-full h-full">
                            </div>
                            <div class="w-full h-3/10 flex justify-between items-center bg-white text-[#160F46] font-[500]">
                                <div class="">
                                    <h3 class="text-lg font-[600]">سایت باشگاه ورزشی</h3>
                                    <p>طراحی سایت / سئو</p>
                                </div>
                                <div class="size-8 flex justify-center items-center bg-blue-200 group-hover:bg-blue-300 group-active:bg-blue-300 rounded-full transition-all duration-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="w-4 max-md:w-3">
                                        <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                        <a href="##" class="xl:w-65 lg:w-75 sm:w-64 md:w-77 w-full xl:h-55 lg:h-65 sm:h-54 md:h-67 h-65 bg-white flex flex-col justify-center items-center rounded-[16px] overflow-hidden reveal translate-y-10 opacity-0 transition-all duration-600 ease-out p-2 group">
                            <div class="w-full h-7/10">
                                <img src="{{asset('assets/img/rezume_berso.webp')}}" alt="question mark image" class="bg-red-500 rounded-[8px] w-full h-full">
                            </div>
                            <div class="w-full h-3/10 flex justify-between items-center bg-white text-[#160F46] font-[500]">
                                <div class="">
                                    <h3 class="text-lg font-[600]">سایت باشگاه ورزشی</h3>
                                    <p>طراحی سایت / سئو</p>
                                </div>
                                <div class="size-8 flex justify-center items-center bg-blue-200 group-hover:bg-blue-300 group-active:bg-blue-300 rounded-full transition-all duration-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="w-4 max-md:w-3">
                                        <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- left content -->
                    <div class=" w-full max-xl:-order-1 flex flex-col justify-center max-xl:items-center gap-5">
                        <p class="text-xl max-md:text-sm text-cyan-400 select-none">نمونه&#x200C;کار ها</p>
                        <h2 class="text-3xl/12 max-md:text-xl/8 font-bold select-none">برخی از پروژه های موفق ما</h2>
                        <p class="text-lg/8 max-md:text-sm/6 text-gray-300 max-xl:text-center">ما افتخار همکاری با کسب&#x200C;وکار های مختلف را داریم و با افتخار نمونه&#x200C;کار ها را به شما نشان می&#x200C;دهیم.</p>
                        <a href="##" class="max-xl:hidden self-start max-sm:self-center max-md:px-2 max-md:py-1 mt-5 border-2 border-cyan-400 rounded-4xl px-5 py-2 flex gap-2 text-xl text-cyan-400 max-md:text-sm font-medium transition-all duration-300 hover:-translate-x-1 hover:bg-cyan-400 hover:text-[#160F64] hover:font-bold active:-translate-x-1 active:bg-cyan-400 active:text-[#160F64] active:font-bold focus:bg-cyan-400 focus:text-[#160F64] focus:font-bold md:delay-50">
                            مشاهده همه
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="w-4 max-md:w-3">
                                <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                    <a href="##" class="xl:hidden self-end max-md:px-2 max-md:py-1 mt-5 border-2 border-cyan-400 rounded-4xl px-5 py-2 flex gap-2 text-xl text-cyan-400 max-md:text-sm font-medium transition-all duration-300 hover:-translate-x-1 hover:bg-cyan-400 hover:text-[#160F64] hover:font-bold active:-translate-x-1 active:bg-cyan-400 active:text-[#160F64] active:font-bold focus:bg-cyan-400 focus:text-[#160F64] focus:font-bold md:delay-50">
                        مشاهده همه
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="w-4 max-md:w-3">
                            <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                        </svg>
                    </a>

                </div>
            </div>
        </section>

        <!-- Review Section -->
        <!-- <section class="w-full bg-[#fafafa] text-[#160F46] reveal translate-y-10 opacity-0 transition-all duration-400 ease-out">
            <div class="w-10/12 mx-auto">
                <div class="max-xl:relative py-15 flex max-xl:flex-col justify-between items-center gap-10">

                    <div class="2xl:w-20/100 xl:w-30/100 w-full max-xl:-order-1 flex flex-col justify-center gap-5">
                        <h2 class="text-3xl/12 max-md:text-xl/8 font-bold select-none">نظرات مشتریان</h2>
                        <p class="text-lg/8 max-md:text-sm/6 text-gray-600">ما افتخار همکاری با کسب&#x200C;وکار های مختلف را داریم و با افتخار نظرات برخی از آنها را به شما نشان می&#x200C;دهیم.</p>
                        <a href="##" class="max-xl:absolute max-xl:bottom-25 max-xl:left-0 self-start max-sm:self-center max-md:px-2 max-md:py-1 mt-5 border-2 border-blue-600 rounded-4xl px-5 py-2 flex gap-2 text-xl text-blue-600 max-md:text-sm font-medium transition-all duration-300 hover:-translate-x-1 hover:bg-blue-600 hover:text-[#fafafa] hover:font-bold active:-translate-x-1 active:bg-blue-600 active:text-[#fafafa] active:font-bold focus:bg-blue-600 focus:text-[#fafafa] focus:font-bold md:delay-50">
                            مشاهده همه
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="w-4 max-md:w-3">
                                <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>

                    <div class="2xl:w-80/100 xl:w-70/100 w-full flex justify-between items-center gap-5">
                     
                    </div>
                </div>
            </div>
        </section> -->

        <section class="w-full flex justify-center bg-white text-slate-800 py-15">
            <div class="w-10/12">
                <!-- عنوان -->
                <div class="mb-8 text-center sm:mb-10">
                    <span class="mb-2 inline-flex rounded-full border border-sky-200 bg-sky-50 px-4 py-1 sm:text-sm text-xs font-bold text-sky-700">
                        تعرفه‌های طراحی سایت
                    </span>
                    <h1 class="sm:text-2xl text-xl font-bold tracking-tight text-slate-900 lg:text-3xl">
                        پلن‌های طراحی سایت برسو
                    </h1>
                    <p class="mt-2 max-sm:text-sm  font-medium text-slate-600 ">
                        با توجه به نیاز کسب‌وکار خود، بهترین پلن را انتخاب کنید.
                    </p>
                </div>

                <!-- کارت‌ها -->
                <div class="lg:grid items-stretch gap-5 lg:grid-cols-3 max-lg:flex max-lg:flex-wrap max-sm:flex-col max-lg:justify-center md:gap-4 lg:gap-6">

                    <!-- پلن شروع -->
                    <article class="max-lg:w-45/100 max-sm:w-full relative flex flex-col rounded-2xl border border-slate-100 bg-white px-5 pb-5 pt-6 shadow-[0_0_30px_9px_#2730450d] sm:px-6">
                        <div class="mx-auto mb-2 flex sm:p-3.5 p-3 items-center justify-center rounded-full bg-sky-50 text-blue-600">


                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="sm:size-6 size-4.5 fill-[#1669FC]">
                                <path d="M384 305l0 127L224 512l0-142c0-21.8-8.6-42.6-24-58c-15.3-15.3-36.1-24-57.9-24L0 287.6 80 128l127 0C294.1-15.5 431.8-8.4 502.7 9.3C520.4 80.2 527.5 217.9 384 305zm40-177a40 40 0 1 0 -80 0 40 40 0 1 0 80 0zM166.5 470C117 519.5 .5 511.5 .5 511.5s-8-116.5 41.5-166c34.4-34.4 90.1-34.4 124.5 0s34.4 90.1 0 124.5zm-46.7-36.4c11.4-11.4 11.4-30 0-41.4s-30-11.4-41.4 0c-16.5 16.5-13.8 55.2-13.8 55.2s38.7 2.7 55.2-13.8z" />
                            </svg>
                        </div>
                        <h2 class="text-center sm:text-xl text-lg font-bold text-slate-900">شروع</h2>
                        <p class="mt-1 text-center max-sm:text-sm  text-slate-500">برای کسب‌وکارهای کوچک</p>
                        <p class="mt-4 text-center text-sm  text-slate-900">
                            از <span class="text-xl font-bold">۹,۹۰۰,۰۰۰</span> تومان
                        </p>
                        <div class="my-3 border-t border-slate-100"></div>
                        <ul class="mb-5 flex-1 space-y-3  leading-5 text-slate-600 max-sm:text-sm">
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-600" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg><span>طراحی شرکتی و مینیمال</span></li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-600" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg><span>سئو پایه و بهینه‌سازی سرعت</span></li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-600" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg><span>پشتیبانی ۳ ماهه</span></li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-600" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg><span>مشاوره اولیه رایگان</span></li>
                        </ul>
                        <a href="#contact" class="flex h-10 items-center justify-center rounded-full border border-sky-500 max-sm:text-sm  font-bold text-sky-700 transition hover:bg-sky-50">
                            انتخاب پلن
                        </a>
                    </article>

                    <!-- پلن پیشرفته؛ پیشنهاد ویژه -->
                    <article class="max-lg:w-45/100 max-sm:w-full relative flex flex-col rounded-2xl border-2 border-blue-500 bg-white px-5 pb-5 pt-7 shadow-[0_10px_30px_rgba(37,99,235,0.10)] sm:px-6 md:-mt-1 md:mb-0">
                        <div class="absolute -top-3 right-1/2 flex -translate-x-1/2 translate-x-1/2 items-center gap-1 rounded-full bg-blue-600 px-4 py-1 text-[10px] sm:text-sm font-bold text-white shadow-sm text-nowrap">
                            <svg viewBox="0 0 20 20" class="h-3.5 w-3.5 fill-current" aria-hidden="true">
                                <path d="m10 1.8 2.45 5 5.52.8-3.99 3.89.94 5.5L10 14.4l-4.92 2.59.94-5.5L2.03 7.6l5.52-.8L10 1.8Z" />
                            </svg>
                            پیشنهاد ویژه
                        </div>
                        <div class="mx-auto mb-2 flex sm:p-3.5 p-3 items-center justify-center rounded-full bg-sky-50 text-blue-600">
                            <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 8.5h16v9H4z" />
                                <path d="M8 8.5V6h8v2.5M9 12h6M10 15h4" />
                                <path d="m12 3 .8 1.5L14.5 5l-1.7.5L12 7l-.8-1.5L9.5 5l1.7-.5L12 3Z" />
                            </svg>
                        </div>
                        <h2 class="text-center sm:text-xl text-lg font-bold text-slate-900">پیشرفته</h2>
                        <p class="mt-1 text-center max-sm:text-sm text-slate-500">برای کسب‌وکارهای حرفه‌ای‌تر</p>
                        <p class="mt-4 text-center text-sm  text-slate-900">
                            از <span class="text-xl font-bold">۲۴,۹۰۰,۰۰۰</span> تومان
                        </p>
                        <div class="my-3 border-t border-slate-100"></div>
                        <ul class="mb-5 flex-1 space-y-3  leading-5 text-slate-600 max-sm:text-sm">
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-600" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg><span>همه امکانات پلن حرفه‌ای</span></li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-600" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg><span>امکانات اختصاصی بیشتر</span></li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-600" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg><span>پشتیبانی ۱۲ ماهه</span></li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-600" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg><span>بهینه‌سازی پیشرفته سرعت و سئو</span></li>
                        </ul>
                        <a href="#contact" class="flex h-10 items-center justify-center rounded-full bg-blue-600 max-sm:text-sm  font-bold text-white transition hover:bg-blue-700">
                            انتخاب پلن
                        </a>
                    </article>

                    <!-- پلن حرفه‌ای -->
                    <article class="max-lg:w-45/100 max-sm:w-full relative flex flex-col rounded-2xl border border-slate-100 bg-white px-5 pb-5 pt-6 shadow-[0_0_30px_9px_#2730450d] sm:px-6">
                        <div class="mx-auto mb-2 flex sm:p-3.5 p-3 items-center justify-center rounded-full bg-sky-50 text-blue-600">
                           
                            <svg xmlns="http://www.w3.org/2000/svg" class="size-6" viewBox="0 0 24 24" fill="none" stroke="#0875D1" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 3h12l4 6-10 12L2 9l4-6Z" />
                                <path d="M2 9h20" />
                                <path d="m6 3 2 6 4 12 4-12 2-6" />
                                <path d="M8 9h8" />
                            </svg>

                        </div>
                        <h2 class="text-center sm:text-xl text-lg font-bold text-slate-900">حرفه‌ای</h2>
                        <p class="mt-1 text-center max-sm:text-sm  text-slate-500">برای کسب‌وکارهای در حال رشد</p>
                        <p class="mt-4 text-center text-sm  text-slate-900">
                            از <span class="text-xl font-bold">۱۴,۹۰۰,۰۰۰</span> تومان
                        </p>
                        <div class="my-3 border-t border-slate-100"></div>
                        <ul class="mb-5 flex-1 space-y-3  leading-5 text-slate-600 max-sm:text-sm">
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-600" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg><span>طراحی اختصاصی و مدرن</span></li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-600" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg><span>بهینه‌سازی برای موتورهای جستجو</span></li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-600" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg><span>پشتیبانی ۶ ماهه</span></li>
                            <li class="flex items-start gap-2"><svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-blue-600" viewBox="0 0 20 20" fill="none">
                                    <path d="m4 10 4 4 8-9" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg><span>مشاوره و آموزش رایگان</span></li>
                        </ul>
                        <a href="#contact" class="flex h-10 items-center justify-center rounded-full border border-sky-500 max-sm:text-sm  font-bold text-sky-700 transition hover:bg-sky-50">
                            انتخاب پلن
                        </a>
                    </article>

                </div>
            </div>
        </section>

        <!-- Article Section -->

        <section class="w-full bg-[#160F46] text-[#fafafa] reveal translate-y-10 opacity-0 transition-all duration-400 ease-out">
            <div class="w-10/12 mx-auto">
                <div class="max-xl:relative py-15 flex max-xl:flex-col justify-between items-center gap-10">

                    <!-- right content -->
                    <div class=" w-full flex max-lg:flex-wrap lg:justify-between justify-center items-center gap-5">
                        <a href="##" class="xl:w-65 lg:w-75 sm:w-64 md:w-77 w-full xl:h-55 lg:h-65 sm:h-54 md:h-67 h-65 bg-white flex flex-col justify-center items-center rounded-[16px] overflow-hidden reveal translate-y-10 opacity-0 transition-all duration-600 ease-out p-2 group">
                            <div class="w-full h-7/10">
                                <img src="{{asset('assets/img/rezume_berso.webp')}}" alt="question mark image" class="bg-red-500 rounded-[8px] w-full h-full">
                            </div>
                            <div class="w-full h-3/10 flex justify-between items-center bg-white text-[#160F46] font-[500]">
                                <div class="">
                                    <h3 class="text-lg font-[600]">10 اشتباه رایج سئو</h3>
                                    <p>1405/09/21</p>
                                </div>
                                <div class="size-8 flex justify-center items-center bg-blue-200 group-hover:bg-blue-300 group-active:bg-blue-300 rounded-full transition-all duration-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="w-4 max-md:w-3">
                                        <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                        <a href="##" class="xl:w-65 lg:w-75 sm:w-64 md:w-77 w-full xl:h-55 lg:h-65 sm:h-54 md:h-67 h-65 bg-white flex flex-col justify-center items-center rounded-[16px] overflow-hidden reveal translate-y-10 opacity-0 transition-all duration-600 ease-out p-2 group">
                            <div class="w-full h-7/10">
                                <img src="{{asset('assets/img/rezume_berso.webp')}}" alt="question mark image" class="bg-red-500 rounded-[8px] w-full h-full">
                            </div>
                            <div class="w-full h-3/10 flex justify-between items-center bg-white text-[#160F46] font-[500]">
                                <div class="">
                                    <h3 class="text-lg font-[600]">10 اشتباه رایج سئو</h3>
                                    <p>1405/09/21</p>
                                </div>
                                <div class="size-8 flex justify-center items-center bg-blue-200 group-hover:bg-blue-300 group-active:bg-blue-300 rounded-full transition-all duration-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="w-4 max-md:w-3">
                                        <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </a>
                        <a href="##" class="xl:w-65 lg:w-75 sm:w-64 md:w-77 w-full xl:h-55 lg:h-65 sm:h-54 md:h-67 h-65 bg-white flex flex-col justify-center items-center rounded-[16px] overflow-hidden reveal translate-y-10 opacity-0 transition-all duration-600 ease-out p-2 group">
                            <div class="w-full h-7/10">
                                <img src="{{asset('assets/img/rezume_berso.webp')}}" alt="question mark image" class="bg-red-500 rounded-[8px] w-full h-full">
                            </div>
                            <div class="w-full h-3/10 flex justify-between items-center bg-white text-[#160F46] font-[500]">
                                <div class="">
                                    <h3 class="text-lg font-[600]">10 اشتباه رایج سئو</h3>
                                    <p>1405/09/21</p>
                                </div>
                                <div class="size-8 flex justify-center items-center bg-blue-200 group-hover:bg-blue-300 group-active:bg-blue-300 rounded-full transition-all duration-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="w-4 max-md:w-3">
                                        <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </a>

                    </div>

                    <!-- left content -->
                    <div class=" w-full max-xl:-order-1 flex flex-col justify-center gap-5 max-xl:items-center">
                        <p class="text-xl max-md:text-sm text-cyan-400 select-none">مقالات و اخبار</p>
                        <h2 class="text-3xl/12 max-md:text-xl/8 font-bold select-none">آخرین مقالات و اخبار</h2>
                        <p class="text-lg/8 max-md:text-sm/6 text-gray-300 max-xl:text-center">مطالب آموزشی، نکات کاربردی و جدیدترین اخبار دنیای دیجیتال. طراحی سایت و کسب&#x200C;وکار را در وبلاگ ما دنبال کنید.</p>
                        <a href="##" class="max-xl:hidden self-start max-sm:self-center max-md:px-2 max-md:py-1 mt-5 border-2 border-cyan-400 rounded-4xl px-5 py-2 flex gap-2 text-xl text-cyan-400 max-md:text-sm font-medium transition-all duration-300 hover:-translate-x-1 hover:bg-cyan-400 hover:text-[#160F64] hover:font-bold active:-translate-x-1 active:bg-cyan-400 active:text-[#160F64] active:font-bold focus:bg-cyan-400 focus:text-[#160F64] focus:font-bold md:delay-50">
                            مشاهده همه
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="w-4 max-md:w-3">
                                <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                            </svg>
                        </a>
                    </div>
                    <a href="##" class="xl:hidden self-end max-md:px-2 max-md:py-1 mt-5 border-2 border-cyan-400 rounded-4xl px-5 py-2 flex gap-2 text-xl text-cyan-400 max-md:text-sm font-medium transition-all duration-300 hover:-translate-x-1 hover:bg-cyan-400 hover:text-[#160F64] hover:font-bold active:-translate-x-1 active:bg-cyan-400 active:text-[#160F64] active:font-bold focus:bg-cyan-400 focus:text-[#160F64] focus:font-bold md:delay-50">
                        مشاهده همه
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" class="w-4 max-md:w-3">
                            <path fill-rule="evenodd" d="M11.03 3.97a.75.75 0 0 1 0 1.06l-6.22 6.22H21a.75.75 0 0 1 0 1.5H4.81l6.22 6.22a.75.75 0 1 1-1.06 1.06l-7.5-7.5a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 0 1 1.06 0Z" clip-rule="evenodd" />
                        </svg>
                    </a>

                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="w-full bg-[#fafafa] text-[#160F46] reveal translate-y-10 opacity-0 transition-all duration-400 ease-out">
            <div class="w-10/12 mx-auto">
                <div class="max-md:relative py-15 flex max-md:flex-col justify-between items-center gap-10">

                    <!-- right content -->
                    <div class="md:w-50/100 w-full flex flex-col gap-5 max-md:items-center">
                        <h2 class="text-3xl/12 max-md:text-2xl/8 font-bold select-none">سوالات متداول</h2>
                        <p class="text-lg/8 max-md:text-sm/6 text-gray-600 max-md:text-center">سوالاتی که بیشتر مردم از ما پرسیده&#x200C;اند را می&#x200C;دانیم و با افتخار به شما پاسخ می&#x200C;دهیم.</p>
                    </div>

                    <!-- left-content -->
                    <div class="md:w-50/100 w-full flex flex-col gap-5">
                        <div class="reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <div class="w-full flex max-h-15 overflow-y-hidden flex-col gap-5 border border-slate-200 shadow-[0_0_19px_6px_#1c2c510d] font-medium rounded-lg transition-all duration-300 hover:-translate-y-2 hover:bg-[#160F46] hover:text-[#fafafa] delay-50 cursor-pointer">
                                <div class="faq min-h-15 max-lg:text-sm/6 xl:text-lg max-md:font-bold p-5 flex justify-between items-center gap-5 select-none">
                                    <p>هزینه طراحی سایت چقدر است؟</p>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 shrink-0 max-md:size-4 transition-all duration-300 delay-50">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                    </svg>
                                </div>
                                <div class="px-5 pb-5  max-xl:text-sm/6 max-lg:text-xs  font-normal">
                                    <p>خوب است سلام می&#x200C;رساند.</p>
                                </div>
                            </div>
                        </div>

                        <div class="reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <div class="w-full flex max-h-15 overflow-y-hidden flex-col gap-5 border border-slate-200 shadow-[0_0_19px_6px_#1c2c510d] font-medium rounded-lg transition-all duration-300 hover:-translate-y-2 hover:bg-[#160F46] hover:text-[#fafafa] delay-50 cursor-pointer">
                                <div class="faq min-h-15 max-lg:text-sm/6 xl:text-lg max-md:font-semibold p-5 flex justify-between items-center gap-5 select-none">
                                    <p>مدت زمان تحویل پروژه چقدر است؟</p>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 shrink-0 max-md:size-4 transition-all duration-300 delay-50">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                    </svg>
                                </div>
                                <div class="px-5 pb-5  max-xl:text-sm/6 max-lg:text-xs font-normal">
                                    <p>حدود 1 الی 6 ماه</p>
                                </div>
                            </div>
                        </div>

                        <div class="reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <div class="w-full flex max-h-15 overflow-y-hidden flex-col gap-5 border border-slate-200 shadow-[0_0_19px_6px_#1c2c510d] font-medium rounded-lg transition-all duration-300 hover:-translate-y-2 hover:bg-[#160F46] hover:text-[#fafafa] delay-50 cursor-pointer">
                                <div class="faq min-h-15 p-5 flex justify-between items-center gap-5 select-none  max-lg:text-sm/6 xl:text-lg">
                                    <p>بعد از تحویل سایت تا چه مدت پشتیبانی رایگان انجام می&#x200C;شود؟</p>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 shrink-0 max-md:size-4 transition-all duration-300 delay-50">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                    </svg>
                                </div>
                                <div class="px-5 pb-5 max-xl:text-sm/6 max-lg:text-xs font-normal">
                                    <p>3 ماه پشتیبانی رایگان</p>
                                </div>
                            </div>
                        </div>

                        <div class="reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <div class="w-full flex max-h-15 overflow-y-hidden flex-col gap-5 border border-slate-200 shadow-[0_0_19px_6px_#1c2c510d] text-lg font-medium rounded-lg transition-all duration-300 hover:-translate-y-2 hover:bg-[#160F46] hover:text-[#fafafa] delay-50 cursor-pointer">
                                <div class="faq min-h-15 p-5 flex justify-between items-center gap-5 select-none max-lg:text-sm/6 xl:text-lg">
                                    <p>برای شروع همکاری چه کار باید انجام دهم؟</p>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 shrink-0 max-md:size-4 transition-all duration-300 delay-50">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                    </svg>
                                </div>
                                <div class="px-5 pb-5 max-xl:text-sm/6 max-lg:text-xs font-normal">
                                    <ol class="list-decimal pr-5">
                                        <li class="pb-2">اخذ جواز یا پروانه کسب</li>
                                        <li class="pb-2">تکمیل و امضای قرارداد</li>
                                        <li class="pb-2">آماده&#x200C;سازی پیش&#x200C;پرداخت</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                        <div class="reveal translate-y-10 opacity-0 transition-all duration-600 ease-out">
                            <div class="ww-full flex max-h-15 overflow-y-hidden flex-col gap-5border border-slate-200 shadow-[0_0_19px_6px_#1c2c510d] text-lg font-medium rounded-lg transition-all duration-300 hover:-translate-y-2 hover:bg-[#160F46] hover:text-[#fafafa] delay-50 cursor-pointer">
                                <div class="faq min-h-15 p-5 flex justify-between items-center gap-5 select-none max-lg:text-sm/6 xl:text-lg">
                                    <p>تا چند بار اجازه تغییر طرح سایت را دارم؟</p>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 shrink-0 max-md:size-4 transition-all duration-300 delay-50">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                    </svg>
                                </div>
                                <div class="px-5 pb-5 max-xl:text-sm/6 max-lg:text-xs font-normal">
                                    <p>معمولا سه بار، اگه خیلی اصرار کنید پنج بار!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="relative w-full xl:h-80 lg:h-94 sm:h-85 h-140 flex justify-center text-[#fafafa] reveal translate-y-10 opacity-0 transition-all duration-400 ease-out">
        <div class="absolute w-full h-[100%] bottom-0 bg-black/50 "></div>
        <img src="{{asset('assets/img/main_footer.jpg')}}" alt="footer-background" class="h-full w-full object-cover sm:hidden xl:block hidden ">
        <img src="{{asset('assets/img/mobile_footer_back.jpg')}}" alt="footer-background-mobile" class="h-full w-full object-cover hidden max-sm:block">
        <img src="{{asset('assets/img/footer_2.jpg')}}" alt="footer-background-2" class="h-full w-full object-cover lg:hidden sm:hidden hidden">
        <img src="{{asset('assets/img/footer_lg.jpg')}}" alt="footer-background-large" class="h-full w-full object-cover lg:block xl:hidden hidden">
        <img src="{{asset('assets/img/footer_sm.jpg')}}" alt="footer-background-small" class="h-full w-full object-cover lg:hidden sm:block md:hidden hidden">
        <img src="{{asset('assets/img/footer_md.jpg')}}" alt="footer-background-medium" class="h-full w-full object-cover lg:hidden sm:hidden md:block hidden">
        <div class="absolute bottom-0 w-10/12 h-[98%] flex flex-col justify-center  xl:gap-0 lg:gap-10 gap-4 max-sm:justify-evenly  pt-2 max-sm:top-0">
            <div class="grid lg:grid-cols-4 max-sm:grid-cols-1 max-md:grid-cols-2 md:grid-cols-3 grid-cols-4 justify-center gap-4 max-sm:gap-2">
                <div class="flex flex-col gap-4 max-sm:gap-4 max-sm:mt-0 max-sm:items-center max-sm:order-[-1] sm:order-[3] md:order-[0]">
                    <div class="border-b-2 pb-2 border-cyan-400 pt-1  flex justify-center hover:cursor-pointer">
                        <h3>دسترسی سریع</h3>
                    </div>
                    <div class="w-full">
                        <ul class="text-[14px] flex flex-col gap-3 max-sm:gap-4">
                            <li class="flex w-full justify-between items-center px-2">
                                <a href="" class="text-zinc-300 hover:text-white active:text-white transition-all duration-200">صفحه اصلی</a>
                                <svg class="size-3 text-cyan-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="m15 19-7-7 7-7" />
                                </svg>
                            </li>
                            <li class="flex w-full justify-between items-center px-2">
                                <a href="" class="text-zinc-300 hover:text-white active:text-white transition-all duration-200">خدمات ما</a>
                                <svg class="size-3 text-cyan-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="m15 19-7-7 7-7" />
                                </svg>
                            </li>
                            <li class="flex w-full justify-between items-center px-2">
                                <a href="" class="text-zinc-300 hover:text-white active:text-white transition-all duration-200">پروژه‌های ما</a>
                                <svg class="size-3 text-cyan-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="m15 19-7-7 7-7" />
                                </svg>
                            </li>
                            <li class="flex w-full justify-between items-center px-2">
                                <a href="" class="text-zinc-300 hover:text-white active:text-white transition-all duration-200">مقالات</a>
                                <svg class="size-3 text-cyan-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="m15 19-7-7 7-7" />
                                </svg>
                            </li>
                            <li class="flex w-full justify-between items-center px-2">
                                <a href="" class="text-zinc-300 hover:text-white active:text-white transition-all duration-200">درباره‌ما</a>
                                <svg class="size-3 text-cyan-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="m15 19-7-7 7-7" />
                                </svg>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="flex flex-col gap-4 max-sm:hidden sm:hidden lg:flex ">
                    <div class="border-b-2 pb-2 border-cyan-400 pt-1 pb-1 flex justify-center hover:cursor-pointer">
                        <h3>خدمات ما</h3>
                    </div>
                    <div class="w-full">
                        <ul class="text-[14px] flex flex-col gap-4">
                            <li class="flex items-center justify-between px-2">
                                <a href="" class="text-zinc-300 hover:text-white active:text-white transition-all duration-200">طراحی سایت اختصاصی</a>
                                <svg class="size-3 text-cyan-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="m15 19-7-7 7-7" />
                                </svg>
                            </li>
                            <li class="flex items-center justify-between px-2">
                                <a href="" class="text-zinc-300 hover:text-white active:text-white transition-all duration-200">طراحی سایت اختصاصی</a>
                                <svg class="size-3 text-cyan-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="m15 19-7-7 7-7" />
                                </svg>
                            </li>
                            <li class="flex items-center justify-between px-2">
                                <a href="" class="text-zinc-300 hover:text-white active:text-white transition-all duration-200">طراحی سایت اختصاصی</a>
                                <svg class="size-3 text-cyan-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="m15 19-7-7 7-7" />
                                </svg>
                            </li>
                            <li class="flex items-center justify-between px-2">
                                <a href="" class="text-zinc-300 hover:text-white active:text-white transition-all duration-200">طراحی سایت اختصاصی</a>
                                <svg class="size-3 text-cyan-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="m15 19-7-7 7-7" />
                                </svg>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="flex flex-col gap-4  text-[14px] md:flex lg:flex sm:hidden max-sm:hidden ">
                    <div class=" pt-1 pb-2 items-center text-[16px] border-b-2 border-cyan-400 flex justify-center hover:cursor-pointer">
                        <h3>ارتباط با ما</h3>
                    </div>
                    <div class="w-full flex flex-col gap-4 lg:gap-4 md:gap-2">
                        <div class="flex items-center justify-between px-2">
                            <a href="" class="text-zinc-300 hover:text-white active:text-white transition-all duration-200">ارتباط با ما</a>
                            <svg class="size-3 text-cyan-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="m15 19-7-7 7-7" />
                            </svg>
                        </div>
                        <div class="flex items-center justify-between px-2">
                            <a href="" class="text-zinc-300 hover:text-white active:text-white transition-all duration-200">ارتباط با ما</a>
                            <svg class="size-3 text-cyan-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="m15 19-7-7 7-7" />
                            </svg>
                        </div>
                        <div class="flex items-center justify-between px-2">
                            <a href="" class="text-zinc-300 hover:text-white active:text-white transition-all duration-200">ارتباط با ما</a>
                            <svg class="size-3 text-cyan-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="m15 19-7-7 7-7" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-6 max-sm:gap-4 sm:order-[2] md:order-[-1] w-[200px] max-sm:w-full max-sm:mt-8">
                    <div class="max-sm:flex justify-center">
                        <div class="text-[16px] text-right max-sm:mt-4 mt-2 leading-7 hover:cursor-pointer">
                            <p>طراحی سایت ، برنامه‌نویسی و مشاوره کسب‌وکار</p>
                        </div>
                    </div>
                    <div class="text-[11px] text-right leading-[20px] text-cyan-300 max-sm:text-center hover:cursor-pointer">
                        <p>با ترکیب خلاقیت ، تکنولوژی و تجربه<br>کسب‌وکار شما را در دنیای دیجیتال قدرتمندتر می‌کنیم</p>
                    </div>
                    <div class="flex gap-4 max-sm:justify-center max-sm:gap-6">
                        <div class="border-1 border-cyan-400 rounded-[50px] p-1.5 inset-shadow-sm backdrop-blur-sm inset-shadow-cyan-400border-cyan-400 shadow-cyan-400border-cyan-400/50 shadow-md hover:cursor-pointer footer_button">
                            <a href="">
                                <svg class="size-5 shrink-0  text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path fill="currentColor" fill-rule="evenodd" d="M3 8a5 5 0 0 1 5-5h8a5 5 0 0 1 5 5v8a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8Zm5-3a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3H8Zm7.597 2.214a1 1 0 0 1 1-1h.01a1 1 0 1 1 0 2h-.01a1 1 0 0 1-1-1ZM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm-5 3a5 5 0 1 1 10 0 5 5 0 0 1-10 0Z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                        <div class="border-1 border-cyan-400 rounded-[50px] p-1.5 inset-shadow-sm backdrop-blur-sm inset-shadow-cyan-400border-cyan-400 shadow-cyan-400border-cyan-400/50 shadow-md hover:cursor-pointer footer_button">
                            <a href="">
                                <svg class="size-5  text-white fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 496 512">
                                    <path d="M248,8C111.033,8,0,119.033,0,256S111.033,504,248,504,496,392.967,496,256,384.967,8,248,8ZM362.952,176.66c-3.732,39.215-19.881,134.378-28.1,178.3-3.476,18.584-10.322,24.816-16.948,25.425-14.4,1.326-25.338-9.517-39.287-18.661-21.827-14.308-34.158-23.215-55.346-37.177-24.485-16.135-8.612-25,5.342-39.5,3.652-3.793,67.107-61.51,68.335-66.746.153-.655.3-3.1-1.154-4.384s-3.59-.849-5.135-.5q-3.283.746-104.608,69.142-14.845,10.194-26.894,9.934c-8.855-.191-25.888-5.006-38.551-9.123-15.531-5.048-27.875-7.717-26.8-16.291q.84-6.7,18.45-13.7,108.446-47.248,144.628-62.3c68.872-28.647,83.183-33.623,92.511-33.789,2.052-.034,6.639.474,9.61,2.885a10.452,10.452,0,0,1,3.53,6.716A43.765,43.765,0,0,1,362.952,176.66Z" />
                                </svg>
                            </a>
                        </div>
                        <div class="border-1 border-cyan-400 rounded-[50px] p-1.5 inset-shadow-sm backdrop-blur-sm inset-shadow-cyan-400border-cyan-400 shadow-cyan-400border-cyan-400/50 shadow-md hover:cursor-pointer footer_button">
                            <a href="">
                                <svg class="size-5  text-white fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                    <path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z" />
                                </svg>
                            </a>
                        </div>
                        <div class="border-1 border-cyan-400 rounded-[50px] p-1.5 backdrop-blur-sm inset-shadow-sm inset-shadow-cyan-400border-cyan-400 shadow-cyan-400border-cyan-400/50 shadow-md hover:cursor-pointer footer_button">
                            <a href="">
                                <svg class="size-5 text-white fill-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                    <path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-t-2 border-cyan-400 flex items-center justify-center  pt-3 pb-6 mt-7 max-sm:mt-2 max-sm:text-[12px]">
                <div class="text-center text-gray-400 hover:cursor-pointer">© تمامی حقوق این وبسایت متعلق به برسو است.</div>
            </div>
        </div>
    </footer>


    <script src="{{ asset('assets/js/berso.js') }}"></script>
</body>

</html>