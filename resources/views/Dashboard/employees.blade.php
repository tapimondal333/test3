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
                            <p class="card-title mb-0">All Employees</p>
                            <a class="btn btn-primary" href="{{ route('admin') }}">Admin</a>
                        </div>



                        <div class="table-responsive">
                            <table class="table table-striped table-borderless">
                                <thead>
                                    <tr>
                                        <th>Id</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>User_Type</th>
                                        <th>Action</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($employees as $employee)
                                        <tr>
                                            <td>{{ $employee->id }}</td>
                                            <td class="font-weight-bold">{{ $employee->name }}</td>
                                            <td>{{ $employee->email }}</td>
                                            <td>{{ $employee->usertype }}</td>
                                            <td class="font-weight-medium">
                                                <a class="badge badge-warning"
                                                    href="{{ route('admin.employees.edit', encrypt($employee->id)) }}">Update</a>
                                            </td>
                                            <td class="font-weight-medium">
                                                <form
                                                    action="{{ route('admin.employees.delete', encrypt($employee->id)) }}"
                                                    method="POST" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="badge badge-danger"
                                                        onclick="return confirm('Are you sure?')">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                            {{ $employees->links() }}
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
