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
                            <p class="card-title mb-0">All Requests</p>
                            <a class="btn btn-primary" href="{{ route('admin') }}">Admin</a>
                        </div>



                        <div class="table-responsive">
                            <table class="table table-striped table-borderless">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Message</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($requests as $request)
                                        <tr>
                                            <td>{{ $request->id }}</td>
                                            <td class="font-weight-bold">{{ $request->name }}</td>
                                            <td>{{ $request->email }}</td>
                                            <td class="font-weight-medium">
                                                <div class="">{{ $request->message }}</div>
                                            </td>
                                            <td class="font-weight-medium">
                                                <a class="badge badge-warning"
                                                    href="{{ route('admin.contacts.delete', $request->id) }}">Delete</a>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                            {{ $requests->links() }}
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
