<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses</title>
    @vite('resources/css/app.css')
</head>

<body>
    <div class="min-h-screen bg-gradient-to-br from-pink-400 via-blue-400 to-green-400">
        <section class="relative bg-gradient-to-r from-blue-400  to-green-500 py-16 px-8 overflow-hidden">
            <!-- SVG Pattern Background -->
            <div class="absolute inset-0 w-full h-full -z-10">
                <svg class="w-full h-full" viewBox="0 0 1440 800" xmlns="http://www.w3.org/2000/svg"
                    preserveAspectRatio="none">
                    <defs>
                        <pattern id="dots" patternUnits="userSpaceOnUse" width="40" height="40"
                            patternTransform="rotate(45)">
                            <circle cx="10" cy="10" r="2" fill="#3B82F6" opacity="0.1" />
                        </pattern>
                    </defs>
                    <rect width="1440" height="800" fill="url(#dots)" />
                </svg>
            </div>

            <!-- Content Container -->
            <div class="max-w-7xl mx-auto relative z-20 gap-12 items-center">
                <!-- Text Content -->
                <div
                    class="p-8 pl-10 space-y-14 bg-white bg-opacity-90 rounded-xl shadow-lg backdrop-blur-lg hover:scale-105 transform transition duration-300 ease-in-out">
                    <div class="flex justify-between my-4 items-center">
                        <h2 class="pr-10 text-4xl font-extrabold text-gray-800 mb-4">Courses We Offer</h2>
                        <a href="/"
                            class="text-xl text-white bg-blue-700 rounded-md md:p-0 border-2 border-black dark:text-gray-700 dark:bg-amber-500 dark:hover:bg-amber-400 inline-block dark:hover:text-blue-700"
                            aria-current="page">Home</a>
                    </div>
                    <p class="text-gray-600 mb-6 text-lg">
                        Learn from the experienced faculty members at WBCS Coaching, who have helped previous candidates
                        succeed in the WBCS exam. Benefit from their expertise and receive valuable tips for success.
                        Prepare effectively with comprehensive study materials and practice sets curated for this year’s
                        exam.
                    </p>

                    <!-- GRID: one card per course -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 justify-items-center">
                        @foreach ($courses as $course)
                            <div class="w-[350px] rounded overflow-hidden shadow-lg bg-white">
                                <img class="w-full h-48 object-cover" src="{{ asset('images/' . $course->image) }}"
                                    alt="{{ $course->name }}">
                                <div class="px-6 py-4">
                                    <div class="font-bold text-xl mb-2">{{ $course->name }}</div>
                                    <p class="text-gray-700 text-base">
                                        offer price ₹{{ $course->offerPrice }}
                                        <span class="text-red-500 line-through">₹ {{ $course->price }}</span>
                                    </p>
                                </div>
                                <div class="px-6 pt-4 pb-4 flex justify-between">
                                    <a href="{{ route('courses.show', encrypt($course->id)) }}"
                                        class="inline-block bg-blue-500 hover:bg-blue-700 text-white py-2 px-4 rounded">
                                        Learn More
                                    </a>
                                    <a href="/courses/{{ $course->slug ?? 'detail' }}"
                                        class="inline-block bg-green-500 hover:bg-green-700 text-white py-2 px-4 rounded">
                                        Purchase Now
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- pagination if needed -->
                    <div class="mt-6">
                        {{ $courses->links() ?? '' }}
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>

</html>
