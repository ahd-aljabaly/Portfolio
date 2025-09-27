<x-app-layout>


    <div class="container py-5">
    <div class="card shadow">
        <div class="card-body">
            <h5 class="card-title">Dashboard</h5>
            <p class="card-text">{{ __("You're logged in!") }}</p>
        </div>
    </div>
</div>
</x-app-layout>


{{-- <body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">{{ config('app.name', 'Laravel') }}</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link text-white">{{ Auth::user()->name }}</span>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link text-white p-0">Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="card shadow">
        <div class="card-body">
            <h5 class="card-title">Dashboard</h5>
            <p class="card-text">{{ __("You're logged in!") }}</p>
        </div>
    </div>
</div>

</body> --}}
