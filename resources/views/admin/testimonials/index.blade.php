<x-dashboard>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800">All Testimonials</h1>
        <a href="{{ route('admin.testimonial.create') }}" class="btn btn-info"><i class="fas fa-plus"></i>Add New</a>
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
                                        <th>Name</th>
                                        <th>Position</th>
                                        <th>Content</th>
                                        <th>Image</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                        <th>Actions</th>

                                    </tr>
                                </thead>
                                <tfoot>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Position</th>
                                        <th>Content</th>
                                        <th>Image</th>
                                        <th>Created At</th>
                                        <th>Updated At</th>
                                        <th>Actions</th>
                                    </tr>
                                </tfoot>
                                <tbody>
                                    @forelse ($testimonials as $testimonial)
                                        <tr>
                                            <td>{{ $testimonial->id }}</td>
                                            <td>{{ $testimonial->name }}</td>
                                            <td>{{ $testimonial->position }}</td>
                                            <td>{!! $testimonial->content !!}</td>
                                            <td>
                                                    <img src="{{asset('uploads/' . $testimonial->image)}}"
                                                        alt="{{ $testimonial->name }}" style="width:50px; height:50px;">

                                            </td>
                                            <td>{{ $testimonial->created_at->diffForHumans() }}</td>
                                            <td>{{ $testimonial->updated_at->diffForHumans() }}</td>
                                            <td>

                                                <a href="{{ route('admin.testimonial.edit', $testimonial->id) }}"
                                                    class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                                                <form action="{{ route('admin.testimonial.destroy', $testimonial->id) }}"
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
                                            <td colspan="7">No Data Found</td>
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
