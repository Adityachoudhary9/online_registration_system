<!DOCTYPE html>
<html lang="en">
<head>
    <!-- dashboard.blade.php -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">My Application</a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2>Welcome to your Dashboard</h2>
                        <p class="text-muted">You are successfully logged in!</p>

                        <hr>

                        <h5 class="mb-3">Application Steps</h5>
                        <div class="list-group">

                            <a href="{{ route('post') }}" class="list-group-item list-group-item-action">Step 1: Post Details</a>

                            <a href="{{ route('general') }}" class="list-group-item list-group-item-action">Step 2: General Details</a>
                            <a href="{{ route('address') }}" class="list-group-item list-group-item-action">Step 3: Address Details</a>
                            <a href="{{ route('qualification') }}" class="list-group-item list-group-item-action">Step 4: Qualification Details</a>
                            <a href="{{ route('documents') }}" class="list-group-item list-group-item-action">Step 5: Documents Upload</a>
                            <a href="{{ route('preview') }}" class="list-group-item list-group-item-action">Step 6: Preview & Submit</a>

                            <a href="{{ route('acknowledgement') }}" class="list-group-item list-group-item-action bg-success text-white fw-bold">
                                🖨️ Print Acknowledgment
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
