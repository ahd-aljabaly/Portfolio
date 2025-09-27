<x-dashboard>
    <h1>About Page</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.about') }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                <x-input name="title" label="Title" oldval="{{ old('title', $about->title ?? '') }}" placeholder="Enter Your Title" />
                </div>

                <div class="mb-3">
                <x-file  name="image"  label="Image" oldimage="{{ old('image', $about->image ?? '') }}" />
                </div>

                <div class="mb-3">
                <x-input name="email" label="Email" oldval="{{ old('email', $about->email ?? '') }}" placeholder="Enter Your Email" />
                </div>

                <div class="mb-3">
                <x-textarea name="description" label="Description" oldval="{{ old('description', $about->description ?? '') }}" placeholder="Enter Your Description" />
                </div>

                <div class="mb-3">
                <x-input name="job_title" label="Job Title" oldval="{!! old('job_title', $about->job_title ?? '') !!}" placeholder="Enter Your Job Title" />
                </div>

                <div class="mb-3">
                <x-textarea name="short_description" label="Short Description" oldval="{!! old('short_description', $about->short_description ?? '') !!}" placeholder="Enter Your Short Description" />
                </div>

                <div class="mb-3">
                <x-input name="birthday" label="Bithday" oldval="{{ old('birthday', $about->birthday ?? '') }}" placeholder="Enter Your Bithday" />
                </div>

                <div class="mb-3">
                <x-input name="website" label="Website" oldval="{{ old('website', $about->website ?? '') }}" placeholder="Enter Your Website" />
                </div>

                <div class="mb-3">
                <x-input name="phone" label="phone" oldval="{{ old('phone', $about->phone ?? '') }}" placeholder="Enter Your phone" />
                </div>

                <div class="mb-3">
                <x-input name="city" label="City" oldval="{{ old('city', $about->city ?? '') }}" placeholder="Enter Your City" />
                </div>

                <div class="mb-3">
                <x-input name="age" label="Age" oldval="{{ old('age', $about->age ?? '') }}" placeholder="Enter Your Age" />
                </div>

                <div class="mb-3">
                <x-input name="degree" label="Degree" oldval="{{ old('degree', $about->degree ?? '') }}" placeholder="Enter Your Degree" />
                </div>

                <div class="mb-3">
                <x-input name="freelance" label="Freelance" oldval="{{ old('freelance', $about->freelance ?? '') }}" placeholder="Enter Your Freelance" />
                </div>

                <button class="btn btn-success" type="submit"><i class="fas fa-save" ></i>Save</button>
            </form>
        </div>
    </div>


</x-dashboard>
