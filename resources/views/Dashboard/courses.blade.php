<!--Header start -->

<x-adminheader />

<!-- partial -->
<div class="main-panel">
    <div class="content-wrapper">

        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <p class="card-title mb-0">Source Images</p>
                            <a class="btn btn-primary" href="{{ route('admin.courses.create') }}">Add</a>
                        </div>



                        <div class="table-responsive">
                            <table class="table table-striped table-borderless">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Offer Price</th>
                                        <th>Views</th>
                                        <th>Action</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($courses as $course)
                                        <tr>
                                            <td>{{ $course->id }}</td>
                                            <td><img class="100px" src="images/{{ $course->image }}" alt="">
                                            </td>
                                            <td class="font-weight-bold">{{ $course->name }}</td>

                                            <td class="font-weight-medium">
                                                <div class="">{{ $course->price }}</div>
                                            </td>
                                            <td class="font-weight-medium">
                                                <div class="">{{ $course->offerPrice }}</div>
                                            </td>
                                            <td class="font-weight-medium">
                                                <div class="">{{ $course->views }}</div>
                                            </td>
                                            <td class="font-weight-medium">
                                                <a class="badge badge-success"
                                                    href="{{ route('admin.courses.edit', encrypt($course->id)) }}">Update</a>
                                            </td>
                                            <td class="font-weight-medium">
                                                <a class="badge badge-warning"
                                                    href="{{ route('admin.courses.delete', encrypt($course->id)) }}">Delete</a>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                            {{ $courses->links() }}
                        </div>
                        <div class="flex justify-between my-20 top-0">
                            @if (session('success'))
                                flash()->success(session('success'));
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
    <!-- content-wrapper ends -->
    <!-- partial:partials/_footer.html -->
    <x-adminfooter />
