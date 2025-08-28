{{-- ...existing code... --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>{{ $course->name ?? 'Course' }}</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-5xl mx-auto py-12 px-4">
        <a href="{{ route('courses') }}" class="inline-block mb-6 text-sm text-indigo-600 hover:underline">← Back to
            courses</a>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="md:flex">
                <div class="md:w-1/2">
                    <img src="{{ asset('images/' . ($course->image ?? 'placeholder.jpg')) }}" alt="{{ $course->name }}"
                        class="w-full h-80 object-cover" />
                </div>

                <div class="p-6 md:w-1/2">
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $course->name }}</h1>

                    <p class="text-sm text-gray-500 mb-4">
                        Views: <span class="font-medium text-gray-700">{{ $course->views ?? 0 }}</span>
                        • Created: <span
                            class="text-gray-700">{{ optional($course->created_at)->format('M d, Y') }}</span>
                    </p>

                    <div class="mb-4">
                        <span
                            class="text-3xl font-extrabold text-indigo-600">₹{{ $course->offerPrice ?? ($course->price ?? 'N/A') }}</span>
                        @if (!empty($course->price))
                            <span class="text-sm text-gray-500 line-through ml-3">₹{{ $course->price }}</span>
                        @endif
                    </div>

                    <p class="text-gray-700 mb-6">{{ $course->description ?? 'No description available.' }}</p>

                    <div class="flex gap-3">
                        <a href="{{ url('/courses/' . ($course->slug ?? $course->id)) }}"
                            class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">
                            View Details
                        </a>

                        <form action="{{ url('/purchase/' . $course->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                                Purchase Now
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- optional: syllabus, curriculum, instructor --}}
            @if (!empty($course->syllabus) || !empty($course->instructor))
                <div class="p-6 border-t">
                    @if (!empty($course->syllabus))
                        <h2 class="font-semibold text-lg mb-2">Syllabus</h2>
                        <p class="text-gray-700 mb-4">{{ $course->syllabus }}</p>
                    @endif

                    @if (!empty($course->instructor))
                        <h3 class="font-semibold">Instructor</h3>
                        <p class="text-gray-700">{{ $course->instructor }}</p>
                    @endif
                </div>
            @endif
        </div>
    </div>

</body>

</html>
{{-- ...existing code... --}}
