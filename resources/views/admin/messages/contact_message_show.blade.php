 <x-dashboard>
     <h1 class="h3 mb-4 text-gray-800">Contact Messages</h1>
        <div class="container-fluid">
     <div class="card">
             <div class="card-body">

                <h2>Message From : {{ $message->name }}</h2>
                <p>Message Email : {{ $message->email }}</p>
                <p>Message Message : {{ $message->message }}</p>
                <hr>
                <h2>Replay</h2>
                <form action="{{ route('admin.contact_messages.reply', $message->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="reply">Reply</label>
                        <textarea name="reply" id="reply" rows="5" class="form-control"></textarea>
                        <button type="submit" class="btn btn-info px-5"><i class="fas fa-paper-plane mr-2"></i> Reply</button>
                    </div>
                </form>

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
