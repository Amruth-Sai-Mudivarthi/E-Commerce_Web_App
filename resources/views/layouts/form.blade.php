<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{asset('css/sidebar.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <div id="mySidebar" class="sidebar">
        <div class="sidebar-header">
            <h3>Menu</h3>
            <button class="toggle-btn" onclick="toggleNav()">
                <i class="fa fa-bars" aria-hidden="true"></i>
            </button>
        </div>
        <a href="{{route('front.index')}}"><i  class="fa fa-user-circle" aria-hidden="true"></i> <span>User Panel</span></a>
        <a href="{{route('productlist.index')}}"><i class="fa fa-bolt" aria-hidden="true"></i> <span>Section 1</span></a>
        <a href="{{route('products.index')}}"><i class="fa fa-bolt" aria-hidden="true"></i> <span>Section 2</span></a>
    </div>

    <div id="main">
        @yield('content')
    </div>

    
    <script src="{{asset('js/sidebar.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>