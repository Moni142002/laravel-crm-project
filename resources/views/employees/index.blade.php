<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" type="text/css" href="{{ asset('/css/company.css') }}">
    <!-- Material Design Icons -->
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@6.6.96/css/materialdesignicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card mt-2 mb-2">
                        <div class="card-body">
                            <div class="page-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title">Employees</h4>
                                <a class="btn btn-outline-light" href="{{ route('employees.create') }}">
                                    <button type="button" class="btn btn-primary">Add Employee</button>
                                </a>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>Company</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($employees as $employee)
                                            <tr style="cursor: pointer;">
                                                <td>{{ $employee->first_name }}</td>
                                                <td>{{ $employee->last_name }}</td>
                                                <td>{{ $employee->company->name ?? 'N/A' }}</td>
                                                <td>{{ $employee->email }}</td>
                                                <td>{{ $employee->phone }}</td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <a class="mdi mdi-lead-pencil text-primary"
                                                            href="{{ route('employees.edit', $employee->id) }}"></a>
                                                        <form action="{{ route('employees.destroy', $employee->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="mdi mdi-delete text-danger"
                                                                style="border:none; background:none;"></button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <!-- Pagination links -->
                                <div class="mt-3">
                                    {{ $employees->links() }}
                                </div>

                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


</body>

</html>
