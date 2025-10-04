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

                <!-- Only one heading -->
                <h4 class="card-title">{{ $mode == 'edit' ? 'Edit Company' : 'Create Company' }}</h4>

                <form id="companyForm"
                    action="{{ $mode == 'create' ? route('companies.store') : route('companies.update', $company) }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    @if ($mode == 'edit')
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label>Name</label>
                        <input name="name" class="form-control" value="{{ old('name', $company->name ?? '') }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input name="email" type="email" class="form-control"
                            value="{{ old('email', $company->email ?? '') }}">
                    </div>

                    <div class="mb-3">
                        <label>Logo (jpg/png)</label>
                        <input name="logo" type="file" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Website</label>
                        <input name="website" class="form-control"
                            value="{{ old('website', $company->website ?? '') }}">
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('companies.index') }}" class="btn btn-secondary">Cancel</a>
                        <button class="btn btn-primary" type="submit">Save</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</body>

</html>
