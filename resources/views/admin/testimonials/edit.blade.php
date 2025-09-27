<x-dashboard>

    <div class="d-flex justify-content-between align-items-center mb-4">
         <h1 class="h3 text-gray-800">Edit Testimonial</h1>
         <a href="{{ route('admin.testimonial.index') }}" class="btn btn-info">All Testimonials</a>
     </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.testimonial.update', $testimonial->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                <x-input name="name" label="Name" oldval="{{ old('name', $testimonial->name ?? '') }}" placeholder="Enter Testimonial Name" />
                </div>

                <div class="mb-3">
                <x-input name="position" label="Position" oldval="{{ old('position', $testimonial->position ?? '') }}" placeholder="Enter Testimonial Position" />
                </div>

                <div class="mb-3">
                <x-textarea name="content" label="Content" oldval="{!! old('content', $testimonial->content ?? '') !!}" placeholder="Enter Service Content" />
                </div>

                <div class="mb-3">
                <x-file name="image" label="Image" oldimage="{{ old('image', asset( 'uploads/' . $testimonial->image) ?? '') }}" />
                </div>



                <button class="btn btn-success" type="submit"><i class="fas fa-save" ></i>Save</button>
            </form>
        </div>
    </div>


</x-dashboard>
