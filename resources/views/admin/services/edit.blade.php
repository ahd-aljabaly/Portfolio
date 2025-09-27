<x-dashboard>

    <div class="d-flex justify-content-between align-items-center mb-4">
         <h1 class="h3 text-gray-800">Edit Service</h1>
         <a href="{{ route('admin.service.index') }}" class="btn btn-info">All Services</a>
     </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.service.update', $service->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                <x-input name="title" label="Title" oldval="{{ old('title', $service->title ?? '') }}" placeholder="Enter Service Title" />
                </div>

                <div class="mb-3">
                <x-file name="icon" label="Icon" oldimage="{{ old('icon', $service->icon ? asset('uploads/' . $service->icon) : '') }}" placeholder="Enter Service Icon" />
                </div>

                <div class="mb-3">
                <x-textarea name="description" label="Description" oldval="{!! old('description', $service->description ?? '') !!}" placeholder="Enter Service Description" />
                </div>

                <button class="btn btn-success" type="submit"><i class="fas fa-save" ></i>Save</button>
            </form>
        </div>
    </div>


</x-dashboard>

