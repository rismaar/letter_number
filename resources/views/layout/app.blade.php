<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet"> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="{{ asset('/plugins/DataTables/datatables.min.css') }}">
    <title>Penomoran Surat</title>
    <style>
        .card{
            outline: none;
            border: none;
            height: 230px;
            border-radius: 13px;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }
        h2{
            font-weight: 700;
        }
        .card-body{
            margin-left: 40px;
            margin-top: 27px;
        }
        a[type=button]{
            background-color: whitesmoke;
            border-radius: 5px;
            outline: none;
            color: #164B60;
            font-weight: 500;
        }
        a[type=button]:hover{
            box-shadow: 0 4px 8px 0 rgb(255, 244, 244), 0 6px 20px 0 rgba(255, 242, 242, 0.19);
        }
        button[type=button]{
            
        }
    </style>
</head>
<body>
    @include('layout.header')
    <div class="container-fluid">
        <div class="row">
            @include('layout.navbar')
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 p-3">
                @yield('content')
            </main>
            @include('layout._modal')
        </div>
    </div>
    <script>
        var loginUrl = "{{ route('login') }}"
    </script>
    <script src="{{ asset('/jQuery-3.7.0/jquery-3.7.0.min.js') }}"></script>
    <script src="{{ asset('/js/app.js') }}"></script>
    <script src="{{ asset('/plugins/DataTables/datatables.min.js') }}"></script>
    @stack('js')
    @stack('scripts')
</body>
</html>