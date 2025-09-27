<x-dashboard>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800">All Resumes</h1>
        <a href="{{ route('admin.resume.create') }}" class="btn btn-info"><i class="fas fa-plus"></i>Add New</a>
    </div>

    <!-- Begin Page Content -->
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">


                <!-- DataTales Example -->
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Type</th>
                                        <th>Title</th>
                                        <th>place</th>
                                        <th>Start Year</th>
                                        <th>End Year</th>
                                        <th>Description</th>
                                        <th>Details</th>
                                        <th>Extra Info</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                        <th>Actions</th>

                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>ID</th>
                                        <th>Type</th>
                                        <th>Title</th>
                                        <th>place</th>
                                        <th>Start Year</th>
                                        <th>End Year</th>
                                        <th>Description</th>
                                        <th>Details</th>
                                        <th>Extra Info</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                        <th>Actions</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    @forelse ($resumes as $resume)
                                        <tr>
                                            <td>{{ $resume->id }}</td>
                                            <td>{{ $resume->type }}</td>
                                            <td>{{ $resume->title }}</td>
                                            <td>{{ $resume->place }}</td>
                                            <td>{{ $resume->start_year }}</td>
                                            <td>{{ $resume->end_year }}</td>
                                            <td>{!! $resume->description !!}</td>
                                            <td>
                                                @if ($resume->details)
                                                    <ul>
                                                        @foreach ($resume->details as $detail)
                                                            <li>{{ $detail }}</li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($resume->extra_info)
                                                    <ul>
                                                        @foreach ($resume->extra_info as $key => $value)
                                                            <li><strong>{{ $key }}:</strong>
                                                                {{ $value }}</li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </td>
                                            <td>{{ $resume->created_at->diffForHumans() }}</td>
                                            <td>{{ $resume->updated_at->diffForHumans() }}</td>
                                            <td>

                                                <a href="{{ route('admin.resume.edit', $resume->id) }}"
                                                    class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                                <form action="{{ route('admin.resume.destroy', $resume->id) }}"
                                                    method="post" style="display: inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button onclick="return confirm('Are You Sure!?')" type="submit"
                                                        class="btn btn-sm btn-danger"><i
                                                            class="fas fa-trash"></i></button>
                                                </form>

                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12">No Data Found</td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @push('css')
        <link href="{{ asset('sb/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    @endpush

    @push('js')
        <!-- Page level plugins -->
        <script src="{{ asset('sb/vendor/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('sb/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

        <!-- Page level custom scripts -->
        <script src="{{ asset('sb/js/demo/datatables-demo.js') }}"></script>
    @endpush
</x-dashboard>
