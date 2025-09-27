<link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
<script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>

<x-dashboard>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800">All Projects</h1>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-info"><i class="fas fa-plus"></i>Add New</a>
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
                                        <th>Title</th>
                                        <th>Main Image</th>
                                        <th>Description</th>
                                        <th>Client</th>
                                        <th>Project Date</th>
                                        <th>Project URL</th>
                                        <th>Project Images</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                        <th>Actions</th>

                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Main Image</th>
                                        <th>Description</th>
                                        <th>Client</th>
                                        <th>Project Date</th>
                                        <th>Project URL</th>
                                        <th>Project Images</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                        <th>Actions</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    @forelse ($projects as $project)
                                        <tr>
                                            <td>{{ $project->id }}</td>
                                            <td>{{ $project->title }}</td>
                                            <td><img src="{{ asset('uploads/' . $project->main_image) }}" alt=""
                                                    style="width:50px; height:50px; margin-right:5px;"> </td>
                                            <td>{!! $project->description !!}</td>
                                            <td>{{ $project->client }}</td>
                                            <td>{{ $project->project_date }}</td>
                                            <td>{{ $project->project_url }}</td>
                                            <td>
                                                @foreach ($project->images as $image)
                                                    <a href="{{ asset('uploads/' . $image->image) }}" class="glightbox"
                                                        data-gallery="project-{{ $project->id }}">
                                                        <img src="{{ asset('uploads/' . $image->image) }}"
                                                            alt="Project Image"
                                                            style="width:50px; height:50px; margin:2px; border-radius:4px; object-fit:cover; cursor:pointer;">
                                                    </a>
                                                @endforeach
                                            </td>



                                            <td>{{ $project->created_at->diffForHumans() }}</td>
                                            <td>{{ $project->updated_at->diffForHumans() }}</td>
                                            <td>

                                                <a href="{{ route('admin.projects.edit', $project->id) }}"
                                                    class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                                <form action="{{ route('admin.projects.destroy', $project->id) }}"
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
                                            <td colspan="11">No Data Found</td>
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
<script>
    const lightbox = GLightbox({
        selector: '.glightbox',
        touchNavigation: true,
        loop: true,
        closeButton: true,
        zoomable: true
    });
</script>
