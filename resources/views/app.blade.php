<!doctype html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @vite('resources/css/app.css')
</head>

<body>


    <div class="w-full h-auto bg-gray-100 dark:bg-gray-900">
        <!-- Navbar starts -->
        <div>

            <nav class=" bg-white border-gray-200 dark:bg-gray-700 fixed top-0 left-0 w-full z-50">
                <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
                    <a href="/" class="flex items-center space-x-3 rtl:space-x-reverse">
                        <img src="https://flowbite.com/docs/images/logo.svg" class="h-8" alt="Flowbite Logo" />
                        <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">wbcs
                            coaching</span>
                    </a>
                    <button data-collapse-toggle="navbar-default" type="button"
                        class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-500 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600"
                        aria-controls="navbar-default" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 17 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M1 1h15M1 7h15M1 13h15" />
                        </svg>
                    </button>
                    <div class="hidden w-full md:block md:w-auto" id="navbar-default">
                        <ul
                            class="font-medium flex flex-col p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 md:flex-row md:space-x-12 rtl:space-x-reverse md:mt-0 md:border-0 md:bg-white dark:bg-gray-700 md:dark:bg-gray-700 dark:border-gray-500  items-center">
                            <li>
                                <a href="/"
                                    class="block py-2 px-3 text-white bg-blue-700 rounded-sm md:bg-transparent md:text-blue-700 md:p-0 dark:text-white dark:hover:text-blue-500"
                                    aria-current="page">Home</a>
                            </li>
                            <li>
                                <a href="/about"
                                    class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">About</a>
                            </li>
                            <li>
                                <a href="/courses"
                                    class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">Courses</a>
                            </li>
                            <li>
                                <a href="/contact"
                                    class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700 md:p-0 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-gray-700 dark:hover:text-white md:dark:hover:bg-transparent">Contact</a>
                            </li>
                            <li>
                                <a href="/register"
                                    class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700  dark:bg-green-700 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-green-400 dark:hover:text-white ">Register</a>
                            </li>
                            <li>
                                <a href="/login"
                                    class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-blue-700  dark:bg-yellow-700 dark:text-white md:dark:hover:text-blue-500 dark:hover:bg-yellow-400 dark:hover:text-white ">Login</a>
                            </li>
                            <li class="nav-item">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class=" bg-blue-700 text-white rounded-sm cursor-pointer hover:bg-blue-300 hover:text-gray-600 p-2">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>


        </div>

        <!-- Navbar ends -->

        <!-- modal section starts -->
        // ...existing code...

        <!-- Startup Modal (Tailwind) -->
        <div id="startupModal" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 py-6">
            <!-- overlay -->
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" aria-hidden="true"></div>

            <!-- modal panel -->
            <div
                class="relative z-10 max-w-2xl w-full bg-white dark:bg-gray-800 rounded-lg shadow-xl overflow-hidden transform transition-all">
                <div class="p-6 md:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 justify-center">
                            <h3 class="text-2xl font-semibold text-gray-900 dark:text-white">Welcome to WBCS Coaching
                            </h3>
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                                Get started with our courses — check latest offers and updates.
                            </p>
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                                Don't miss out on our exclusive Previous Rankers and our upcoming webinars.
                            </p>
                            <img class="w-[500px] ml-14 mt-4" src="{{ asset('images/modal.webp') }}"
                                alt="Welcome Image">
                        </div>
                        <button id="startupModalClose"
                            class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-200 rounded-md p-2"
                            aria-label="Close">
                            ✕
                        </button>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="/courses"
                            class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">View
                            Courses</a>
                        <a href="/register"
                            class="inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Register</a>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modal = document.getElementById('startupModal');
                const closeBtn = document.getElementById('startupModalClose');

                // show modal only once per browser session — remove condition to always show
                if (!sessionStorage.getItem('startupModalSeen')) {
                    modal.classList.remove('hidden');
                    sessionStorage.setItem('startupModalSeen', '1');
                }

                closeBtn?.addEventListener('click', () => {
                    modal.classList.add('hidden');
                });

                // close when clicking outside panel
                modal?.addEventListener('click', (e) => {
                    if (e.target === modal) modal.classList.add('hidden');
                });

                // optional: close on Escape
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') modal.classList.add('hidden');
                });
            });
        </script>

        <!-- ...existing code... -->
</body>

</html>
<!-- modal section ends -->
<!-- Slider starts -->
<div class="">
    <!-- Swiper.js Slider Start -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <div class="swiper mySwiper w-full h-[500px] rounded-lg overflow-hidden">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <img src="{{ asset('images/image1.jpg') }}" class="w-full h-[500px]" alt="Slide 1">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('images/image2.jpg') }}" class="w-full h-[500px]" alt="Slide 2">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('images/image3.jpg') }}" class="w-full h-[500px]" alt="Slide 3">
            </div>
            <div class="swiper-slide">
                <img src="{{ asset('images/image4.jpg') }}" class="w-full h-[500px]" alt="Slide 4">
            </div>
        </div>
        <!-- Add Pagination -->
        <div class="swiper-pagination"></div>
        <!-- Add Navigation -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Swiper('.mySwiper', {
                loop: true,
                autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
            });
        });
    </script>
    <!-- Swiper.js Slider End -->
</div>

<!-- Hero section starts -->

<div>
    <section class="bg-white dark:bg-gray-900">
        <div class="grid max-w-screen-xl px-4 py-8 mx-auto lg:gap-8 xl:gap-0 lg:py-16 lg:grid-cols-12">
            <div class="mr-auto place-self-center lg:col-span-7">
                <h1
                    class="max-w-2xl mb-4 text-4xl font-extrabold tracking-tight leading-none md:text-5xl xl:text-6xl dark:text-white">
                    WBCS Online Coaching for General Studies (GS) Pre and Mains 2025-26</h1>
                <p class="max-w-2xl mb-6 font-light text-gray-500 lg:mb-8 md:text-lg lg:text-xl dark:text-gray-400">
                    WBCS Online Coaching offers 900 hours of interactive live classes in limited-size batches,
                    ensuring personalized attention. With instant doubt clearance, online mentorship from WBCS
                    qualifiers, and daily/weekly tests on our LMS platform.</p>
                <a href="/courses"
                    class="inline-flex items-center justify-center px-5 py-3 mr-3 text-base font-medium text-center text-white rounded-lg bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 dark:focus:ring-primary-900">
                    Get started
                    <svg class="w-5 h-5 ml-2 -mr-1" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                </a>
                <a href="/contact"
                    class="inline-flex items-center justify-center px-5 py-3 text-base font-medium text-center text-gray-900 border border-gray-300 rounded-lg hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 dark:text-white dark:border-gray-700 dark:hover:bg-gray-700 dark:focus:ring-gray-800">
                    Connect with us
                </a>
            </div>
            <div
                class="lg:col-span-5 flex items-center justify-center shadow-lg opacity-90 hover:scale-105 transform transition duration-300 ease-in-out h-96">
                <img src="{{ asset('images/image6.webp') }}" alt=""
                    class="object-cover h-full w-full rounded-lg" />
            </div>
        </div>
    </section>
</div>



</div>



<footer class="footer bg-gray-50 dark:bg-gray-900 text-black dark:text-white">
    <div class="d-sm-flex justify-content-center justify-content-sm-between">
        <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">
            Copyright © 2021. Premium
            <a href="/" target="_blank">
                WBCS Coaching admin template
            </a>
            from WBCS Coaching Dash. All rights reserved.
        </span>
        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">
            Hand-crafted & made with
            <i class="ti-heart text-danger ml-1"></i>
        </span>
    </div>
    <div class="d-sm-flex justify-content-center justify-content-sm-between">
        <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">
            Distributed by
            <a href="https://www.themewagon.com/" target="_blank">
                Themewagon
            </a>
        </span>
    </div>
    <div class="flex justify-between my-8 bg-gray-50 dark:bg-gray-900">
        @if (session('success'))
            flash()->success(session('success'));
        @endif
    </div>
</footer>

<!-- ...existing code... -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.4.1/flowbite.min.js"></script>

</script>

</body>

</html>
