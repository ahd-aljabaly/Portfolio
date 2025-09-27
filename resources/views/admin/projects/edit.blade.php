<x-dashboard>

    <div class="d-flex justify-content-between align-items-center mb-4">
         <h1 class="h3 text-gray-800">Create Project</h1>
         <a href="{{ route('admin.projects.index') }}" class="btn btn-info">All Projects</a>
     </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.projects.update', $project->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                <x-input name="title" label="Title" oldval="{{ old('title', $project->title ?? '') }}" placeholder="Enter Project Title" />
                </div>

              
                <div class="mb-3">
                <x-file name="main_image" label="Main Image" oldimage="{{ old('main_image', 'uploads/' . $project->main_image ?? '') }}" />
                </div>

                <div class="mb-3">
                <x-textarea name="description" label="Description" oldval="{!! old('description', $project->description ?? '') !!}" placeholder="Enter Description Project" />
                </div>

                <div class="mb-3">
                <x-input name="client" label="Client" oldval="{{ old('client', $project->title ?? '') }}" placeholder="Enter Project Client" />
                </div>

                <div class="mb-3">
                <x-input type="date" name="project_date" label="Project Date" oldval="{{ old('project_date', $project->project_date ?? '') }}" placeholder="Enter Project date" />
                </div>
                
                <div class="mb-3">
                <x-input type="url" name="project_url" label="Project URL" oldval="{{ old('project_url', $project->project_url ?? '') }}" placeholder="Enter Project URL" />
                </div>

                {{-- عرض الصور القديمة --}}
    @if(isset($project) && $project->images)
        @foreach($project->images as $image)
            <div class="mb-2 existing-image" style="position:relative; display:inline-block; margin-right:5px;">
                <img src="{{ asset('uploads/' . $image->image) }}" 
                     alt="Extra Image" 
                     style="width:80px; height:80px; object-fit:cover; border-radius:4px;">
                <button type="button" class="btn btn-sm btn-danger remove-image" 
                        style="position:absolute; top:-5px; right:-5px; border-radius:50%; padding:2px 6px;">&times;</button>
                <input type="hidden" name="existing_images[]" value="{{ $image->id }}">
            </div>
        @endforeach
    @endif

                <div id="extra-images-container">
                    <div class="mb-3">
                        <label>Extra Image</label>
                        <input type="file" name="images[]" class="form-control">
                    </div>
                </div>

                <button type="button" id="add-image-btn" class="btn btn-info mb-3">Add Image</button> <br>

                <button class="btn btn-success" type="submit"><i class="fas fa-save" ></i>Save</button>
            </form>
        </div>
    </div>


</x-dashboard>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // زر إضافة حقول جديدة
        document.getElementById('add-image-btn').addEventListener('click', function() {
            let container = document.getElementById('extra-images-container');
            let newInput = document.createElement('div');
            newInput.classList.add('mb-3');
            newInput.innerHTML = `
                <input type="file" name="images[]" class="form-control">
            `;
            container.appendChild(newInput);
        });

        // زر إزالة الصور القديمة
        document.querySelectorAll('.remove-image').forEach(btn => {
            btn.addEventListener('click', function() {
                this.parentElement.remove();
            });
        });
    });
</script>

