    <head>
        <link rel="stylesheet" type="text/css" href="{{ asset('/css/company.css') }}">
        <!-- Material Design Icons -->
        <link href="https://cdn.jsdelivr.net/npm/@mdi/font@6.6.96/css/materialdesignicons.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    </head>
    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-lg-12 grid-margin stretch-card">
                    <div class="card mt-2 mb-2">
                        <div class="card-body">
                            <div class="page-header">
                                <h4 class="card-title">Companies</h4>
                                <a class="btn btn-outline-light" href="{{ route('companies.create') }}">
                                    <button type="button">Add Company</button>
                                </a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Website</th>
                                            <th>Logo</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($companies as $company)
                                            <tr>
                                                <td>{{ $company->name }}</td>
                                                <td>{{ $company->email }}</td>
                                                <td>{{ $company->website }}</td>
                                                <td>
                                                    @if ($company->logo)
                                                        <img src="{{ asset('storage/' . $company->logo) }}"
                                                            alt="Logo" width="50" height="50">
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <a class="mdi mdi-lead-pencil text-primary"
                                                            href="{{ route('companies.edit', $company->id) }}"></a>
                                                        <form action="{{ route('companies.destroy', $company->id) }}"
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
                                    {{ $companies->links() }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    <script>
        //To show a alert message for a delete event
        jQuery(document).ready(function($) {
            $('.mdi.mdi-delete').on('click', function() {
                var confirmDelete = confirm('Are you sure you want to delete this item?');
                return confirmDelete;
            });
        });
        jQuery(document).ready(function($) {
            $('*[data-href]').on('click', function() {
                window.location = $(this).data("href");
            });
        });
    </script>
