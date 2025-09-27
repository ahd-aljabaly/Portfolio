<x-dashboard>

    <div class="d-flex justify-content-between align-items-center mb-4">
         <h1 class="h3 text-gray-800">Edit Resume</h1>
         <a href="{{ route('admin.resume.index') }}" class="btn btn-info">All Resumes</a>
     </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.resume.update', $resume->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="mb-3">
                <x-input name="type" label="Type" oldval="{{ old('type', $resume->type ?? '') }}" placeholder="Enter Resume Type" />
                </div>

                <div class="mb-3">
                <x-input name="title" label="Title" oldval="{{ old('title', $resume->title ?? '') }}" placeholder="Enter Resume Title" />
                </div>

                <div class="mb-3">
                <x-input name="place" label="Place" oldval="{{ old('place', $resume->place ?? '') }}" placeholder="Enter Resume Place" />
                </div>
                
                <div class="mb-3">
                <x-input name="start_year" label="Start Year" oldval="{{ old('start_year', $resume->start_year ?? '') }}" placeholder="Enter Resume Start Year" />
                </div>

                <div class="mb-3">
                <x-input name="end_year" label="End Year" oldval="{{ old('end_year', $resume->end_year ?? '') }}" placeholder="Enter Resume End Year" />
                </div>

                <div class="mb-3">
                <x-textarea name="description" label="Description" oldval="{!! old('description', $resume->description ?? '') !!}" placeholder="Enter Resume Description" />
                </div>

                 <!-- Details Dynamic Fields -->
                <div class="mb-3">
                    <label>Details</label>
                    <div id="details-wrapper"></div>
                    <button type="button" class="btn btn-sm btn-primary mt-2" onclick="addDetail()">Add Detail</button>
                </div>

                  <!-- Extra Info Dynamic Fields -->
                <div class="mb-3">
                    <label>Extra Info</label>
                    <div id="extra-wrapper"></div>
                    <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="addExtra()">Add Extra Info</button>
                </div>

                <button class="btn btn-success" type="submit"><i class="fas fa-save" ></i>Save</button>
            </form>
        </div>
    </div>


</x-dashboard>

<!-- Scripts -->
<script>
    // Details
    function addDetail() {
        const wrapper = document.getElementById('details-wrapper');
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'details[]';
        input.className = 'form-control mb-2';
        input.placeholder = 'Enter a detail';
        wrapper.appendChild(input);
    }

    // Extra Info
    function addExtra() {
        const wrapper = document.getElementById('extra-wrapper');
        const row = document.createElement('div');
        row.className = 'mb-2';

        const key = document.createElement('input');
        key.type = 'text';
        key.name = 'extra_keys[]';
        key.placeholder = 'Key (e.g., phone)';
        key.className = 'form-control mb-1';

        const value = document.createElement('input');
        value.type = 'text';
        value.name = 'extra_values[]';
        value.placeholder = 'Value';
        value.className = 'form-control';

        row.appendChild(key);
        row.appendChild(value);
        wrapper.appendChild(row);
    }
</script>
