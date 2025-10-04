<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" type="text/css" href="{{ asset('/css/event.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="card-body">

                <!-- Heading -->
                <h4 class="card-title">{{ $mode == 'edit' ? 'Edit Employee' : 'Create Employee' }}</h4>

                <form id="employeeForm"
                    action="{{ $mode == 'create' ? route('employees.store') : route('employees.update', $employee) }}"
                    method="POST">
                    @csrf
                    @if ($mode == 'edit')
                        @method('PUT')
                    @endif

                    <!-- First Name -->
                    <div class="mb-3">
                        <label>First Name</label>
                        <input name="first_name" class="form-control"
                            value="{{ old('first_name', $employee->first_name ?? '') }}" required>
                    </div>

                    <!-- Last Name -->
                    <div class="mb-3">
                        <label>Last Name</label>
                        <input name="last_name" class="form-control"
                            value="{{ old('last_name', $employee->last_name ?? '') }}" required>
                    </div>

                    <!-- Company (Dropdown) -->
                    <div class="mb-3">
                        <label>Company</label>
                        <select name="company_id" class="form-control" required>
                            <option value="">-- Select Company --</option>
                            @foreach ($companies as $company)
                                <option value="{{ $company->id }}"
                                    {{ old('company_id', $employee->company_id ?? '') == $company->id ? 'selected' : '' }}>
                                    {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label>Email</label>
                        <input name="email" type="email" class="form-control"
                            value="{{ old('email', $employee->email ?? '') }}">
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label>Phone</label>
                        <input name="phone" type="text" class="form-control"
                            value="{{ old('phone', $employee->phone ?? '') }}">
                    </div>

                    <!-- Actions -->
                    <div class="mt-3">
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
                        <button class="btn btn-primary" type="submit">Save</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</body>

</html>
