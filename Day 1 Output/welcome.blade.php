<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>

    <title>Admission System</title>
</head>
<body>

@if (session('success'))
    <div class="alert theme-success">
        {{ session('success') }}
    </div>
@endif

<nav class="navbar md:navbar-expand bg-1" data-bs-theme="dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Admission System</a>

            <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#navbarDarkDrawer" aria-controls="navbarDarkDrawer" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" aria-hidden="true"></span>
            </button>

            <dialog class="drawer drawer-end" tabindex="-1" id="navbarDarkDrawer" aria-labelledby="navbarDarkDrawerLabel">
                <div class="drawer-header">
                    <h5 class="drawer-title" id="navbarDarkDrawerLabel">Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Close"></button>
                </div>
                <div class="drawer-body mb-2 mb-0">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
                        </li>
                    </ul>
                </div>
            </dialog>
        </div>
    </nav>

    <main class="container py-4">
        <div class="bg-1 p-5 rounded-3 mb-5">
            <h1 class="text-4xl fw-bold mb-3">Welcome to Admission System</h1>
            <p class="mb-0">
                Each application is reviewed by the admissions office once all
                requirements are complete. You will be notified by email at every
                stage of the evaluation, so check the address you registered with.
            </p>
            <p>
                @isset($name)
                    <p>Hello {{ $name }}. You are {{ $age }} years old.</p>
                @endisset

                @empty($name)
                    <p>Hello Guest. Please fill out the form.</p>
                @endempty

                @if(count($programs) == 1)
                    <p>We have {{ count($programs) }} program available.</p>
               @elseif(count($programs) > 1)
                     <p>We have {{ count($programs) }} programs available.</p>
                @else
                   <p>We have no programs available.</p>
                @endif

                 <p>Today is {{ now()->format('F d, Y') }}</p>
        
        </p>
        </div>

        <h2 class="text-2xl mb-4">Apply online in three steps</h2>

        <div class="grid gap-4">
            <div class="g-col-12 md:g-col-4">
                <div class="card h-100">
                    <div class="card-body">
                    <i class="bi bi-person-plus text-2xl"></i>
                    <h4 class="mt-2">1. Apply</h4>
                    <p class="mb-0">Submit your application for admission.</p>
                </div>
            </div>
        </div>

        <div class="g-col-12 md:g-col-4">
            <div class="card h-100">
                <div class="card-body">
                    <i class="bi bi-cloud-upload text-2xl"></i>
                    <h4 class="mt-2">2. Upload</h4>
                    <p class="mb-0">Upload your admission requirements.</p>
                </div>
            </div>
        </div>

        <div class="g-col-12 md:g-col-4">
            <div class="card h-100">
                <div class="card-body">
                    <i class="bi bi-envelope-check text-2xl"></i>
                    <h4 class="mt-2">3. Get Notified</h4>
                    <p class="mb-0">Receive an email once evaluated.</p>
                </div>
            </div>
        </div>
    </div>

    <a href="#" class="btn btn-lg btn-solid theme-primary mt-5">Apply Now</a>

</main>

</body>
</html>