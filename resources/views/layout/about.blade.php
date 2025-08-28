<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    @vite('resources/css/app.css')
</head>
<body>
<div>
    <section class="relative bg-gradient-to-r from-purple-100 via-blue-100 to-green-100 py-16 px-8 overflow-hidden">
  <!-- SVG Pattern Background -->
  <div class="absolute inset-0 w-full h-full -z-10">
    <svg class="w-full h-full" viewBox="0 0 1440 800" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
      <defs>
        <pattern id="dots" patternUnits="userSpaceOnUse" width="40" height="40" patternTransform="rotate(45)">
          <circle cx="10" cy="10" r="2" fill="#3B82F6" opacity="0.1" />
        </pattern>
      </defs>
      <rect width="1440" height="800" fill="url(#dots)" />
    </svg>
  </div>

  <!-- Content Container -->
  <div class="max-w-7xl mx-auto relative z-20 grid md:grid-cols-2 gap-12 items-center">
    <!-- Text Content -->
    <div class="p-8 bg-white bg-opacity-90 rounded-xl shadow-lg backdrop-blur-lg hover:scale-105 transform transition duration-300 ease-in-out">
        <div class=" flex justify-between my-4 items-center">
           <h2 class=" text-4xl font-extrabold text-gray-800 mb-4">About Us</h2>
            <a href="/" class=" text-xl text-white  bg-blue-700 rounded-md md:p-0 border-2 border-black dark:text-gray-700 dark:bg-amber-500 dark:hover:bg-amber-400 inline-block dark:hover:text-blue-700 " aria-current="page">Home</a>
        </div>
      <p class="text-gray-600 mb-6 text-lg">
        Learn from the experienced faculty members at APTI PLUS, who have helped previous candidates succeed in the WBCS exam. Benefit from their expertise and receive valuable tips for success. Prepare effectively with comprehensive study materials and practice sets curated for this year’s exam.
      </p>
      <div class="space-y-6">
        <!-- Card for each feature -->
        <div class="flex items-center space-x-4 p-4 bg-gradient-to-tr from-purple-200 via-blue-200 to-green-200 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300">
          <div class="p-3 bg-white rounded-full shadow-lg hover:scale-110 transform transition duration-300">
            <!-- Icon: Users -->
            <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
              <path d="M17 20v-2a4 4 0 00-4-4H9a4 4 0 00-4 4v2H17z" />
              <circle cx="12" cy="8" r="4" />
            </svg>
          </div>
          <div>
            <h3 class="text-xl font-semibold text-gray-700">Dedicated Faculty</h3>
            <p class="text-gray-500 text-sm">A series of online mock test from all over west bengal.</p>
          </div>
        </div>

        <div class="flex items-center space-x-4 p-4 bg-gradient-to-tr from-purple-200 via-blue-200 to-green-200 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300">
          <div class="p-3 bg-white rounded-full shadow-lg hover:scale-110 transform transition duration-300">
            <!-- Icon: Lightbulb -->
            <svg class="w-6 h-6 text-yellow-500" fill="currentColor" viewBox="0 0 24 24">
              <path d="M9 21h6v-1H9v1zm3-18a4 4 0 00-4 4c0 1.38.56 2.63 1.46 3.54A5.978 5.978 0 009 12h6a5.978 5.978 0 00-1.46-3.46A4 4 0 0015 7a4 4 0 00-4-4z" />
            </svg>
          </div>
          <div>
            <h3 class="text-xl font-semibold text-gray-700">Innovative Approach</h3>
            <p class="text-gray-500 text-sm">We provide all subject wise study materials and practice sets also previous year solved papers.</p>
          </div>
        </div>

        <div class="flex items-center space-x-4 p-4 bg-gradient-to-tr from-purple-200 via-blue-200 to-green-200 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300">
          <div class="p-3 bg-white rounded-full shadow-lg hover:scale-110 transform transition duration-300">
            <!-- Icon: User Group -->
            <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
              <path d="M16 14c-1.33 0-2.53.53-3.41 1.39A4.993 4.993 0 0012 20c1.33 0 2.53-.53 3.41-1.39A4.993 4.993 0 0016 14zM8 14c-1.33 0-2.53.53-3.41 1.39A4.993 4.993 0 004 20c1.33 0 2.53-.53 3.41-1.39A4.993 4.993 0 008 14zM12 4c-2.21 0-4 1.79-4 4 0 1.66 1.34 3 3 3h2c1.66 0 3-1.34 3-3 0-2.21-1.79-4-4-4z" />
            </svg>
          </div>
          <div>
            <h3 class="text-xl font-semibold text-gray-700">career Centric</h3>
            <p class="text-gray-500 text-sm">Your success is our mission — we provide tailored support to help you achieve your career goals.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Image with Overlay & Hover Effect -->
    <div class="relative p-4">
      <div class="absolute inset-0 bg-gradient-to-br from-purple-400 via-blue-400 to-green-400 rounded-xl shadow-lg transform hover:scale-105 transition-transform duration-300"></div>
      <img src="https://miro.medium.com/v2/resize:fit:1200/1*49CwsPLoALuTT_Yg-YOd6w.jpeg" alt="About Us" class="relative rounded-xl shadow-xl object-cover w-full h-full hover:opacity-90 transition-opacity duration-300" />
    </div>
  </div>
</section>
</div>
</body>
</html>