 <x-dashboard>
     <h1 class="h3 mb-4 text-gray-800">Contact Messages</h1>
        <div class="container-fluid">
     <div class="card">
             <div class="card-body">


                 <!-- DataTales Example -->
                 <div class="card shadow mb-4">
                     <div class="card-header py-3">
                         <h6 class="m-0 font-weight-bold text-primary">DataTables Example</h6>
                     </div>
                     <div class="card-body">
                         <div class="table-responsive">
                             <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                 <thead>
                                     <tr>
                                         <th>ID</th>
                                         <th>Name</th>
                                         <th>Email</th>
                                         <th>Created At</th>
                                         <th>Actions</th>

                                     </tr>
                                 </thead>
                                 <tfoot>
                                     <tr>
                                          <th>ID</th>
                                         <th>Name</th>
                                         <th>Email</th>
                                         <th>Created At</th>
                                         <th>Actions</th>
                                     </tr>
                                 </tfoot>
                                 <tbody>
                                     @forelse ($messages as $message)
                                         <tr style="{{ !$message->is_open ? 'background: #bebebe;' : '' }}">
                                             <td>{{ $message->id }}</td>
                                             <td>{{ $message->name }}</td>
                                             <td>{{ $message->email }}</td>
                                             <td>{{ $message->created_at->diffForHumans() }}</td>
                                             <td>

                                                 <a href="{{ route('admin.contact_messages.show', $message->id) }}"
                                                     class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                                 <form action="{{ route('admin.contact_messages.destroy', $message->id) }}"
                                                     method="post" style="display: inline-block">
                                                     @csrf
                                                     @method('DELETE')
                                                     <button onclick="return confirm('Are You Sure!?')" type="submit"
                                                         class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                                 </form>

                                             </td>
                                         </tr>
                                     @empty
                                         <tr>
                                             <td colspan="5">No Data Found</td>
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
