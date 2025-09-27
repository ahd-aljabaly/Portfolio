<x-dashboard>
    <h1>Settings Page</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.settings') }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <x-input name="name" label="Name" oldval="{{ $settings['name'] ?? '' }}" placeholder="Enter Your Name" />
                <x-file  name="image"  label="Image" oldimage="{{ $settings['image'] ?? '' }}" />
                <x-input name="facebook" label="Facebook" oldval="{{ $settings['facebook'] ?? '' }}" placeholder="Enter Your Facebook" />
                <x-input name="instagram" label="Instagram" oldval="{{ $settings['instagram'] ?? '' }}" placeholder="Enter Your Instagram" />
                <x-input name="twitter" label="Twitter" oldval="{{ $settings['twitter'] ?? '' }}" placeholder="Enter Your Twitter" />
                <x-input name="linkedin" label="Linkedin" oldval="{{ $settings['linkedin'] ?? '' }}" placeholder="Enter Your Linkedin" />
                <x-textarea name="copyright" label="Copyright" oldval="{!! $settings['copyright'] ?? '' !!}" placeholder="Enter Your Copyright" />

                <button class="btn btn-success" type="submit"><i class="fas fa-save" ></i>Save</button>
            </form>
        </div>
    </div>


</x-dashboard>