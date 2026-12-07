<!DOCTYPE html>
<html>
    <head>
        <title>Keep Clone</title>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    </head>

    <body>

        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">

            <a class="navbar-brand" href="{{ route('notes.index') }}">
                <i class="fas fa-sticky-note"></i> Keep Clone
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-toggle="collapse"
                data-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav mr-auto">

                    <li class="nav-item {{ request()->routeIs('notes.*') ? 'active' : '' }}">

                        <a class="nav-link" href="{{ route('notes.index') }}">
                            <i class="fas fa-sticky-note"></i> Notes
                        </a>

                    </li>

                    <li class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">

                        <a class="nav-link" href="{{ route('categories.index') }}">
                            <i class="fas fa-folder"></i> Categories
                        </a>

                    </li>

                </ul>

            </div>

        </nav>

        <div class="container">

            @include('partials.messages')

            @yield('content')

        </div>

        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

    </body>
</html>