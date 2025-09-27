<x-dashboard>

    <div class="d-flex justify-content-between align-items-center mb-4">
         <h1 class="h3 text-gray-800">Edit Skill</h1>
         <a href="{{ route('admin.skills.index') }}" class="btn btn-info">All Skills</a>
     </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.skills.update', $skill->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="mb-3">
                <x-input name="name" label="Skill Name" oldval="{{ old('name', $skill->name ?? '') }}" placeholder="Enter Skill Name" />
                </div>

                <div class="mb-3">
                <x-input type="number" min="0" max="100" name="percentage" label="Percentage" oldval="{{ old('percentage', $skill->percentage ?? '') }}" placeholder="The Percentage" />
                </div>

                <button class="btn btn-success" type="submit"><i class="fas fa-save" ></i>Save</button>
            </form>
        </div>
    </div>


</x-dashboard>
