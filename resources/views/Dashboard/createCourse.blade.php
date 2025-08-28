<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp,container-queries"></script>
    <style type="text/tailwindcss">
        @layer utilities {
            .container {
                @apply px-10 mx-auto
            }
        }
    </style>
    <title>AdminCoursesCreate</title>
</head>

<body>
    <div class="container">

        <div class="flex justify-between my-5">
            <h1 class='text-red-500 text-xl'>CREATE PAGE</h1>
            <a href="/admin" class='bg-green-500 text-white px-4 py-2'>Back to Home</a>
        </div>
        <div>
            <form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="flex flex-col gap-5">

                    <label for="">Select Image</label>
                    <input type="file" name="image" id="">
                    @error('image')
                        <div class="alert alert-danger text-red-700">{{ $message }}</div>
                    @enderror

                    <label for="">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}">
                    @error('name')
                        <div class="alert alert-danger text-red-700">{{ $message }}</div>
                    @enderror

                    <label for="">Price</label>
                    <input type="text" name="price" value="{{ old('price') }}">
                    @error('price')
                        <div class="alert alert-danger text-red-700">{{ $message }}</div>
                    @enderror

                    <label for="">Offer Price</label>
                    <input type="text" name="offerPrice" value="{{ old('offerPrice') }}">
                    @error('offerPrice')
                        <div class="alert alert-danger text-red-700">{{ $message }}</div>
                    @enderror


                    <div>
                        <input class="bg-green-500 text-white rounded-md px-4 py-2 inline-block cursor-pointer"
                            type="submit" name="submit">

                    </div>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
