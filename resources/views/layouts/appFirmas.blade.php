<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <title>FIE</title>

  <!-- Favicon -->

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">

  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

</head>
<body>
<!-- Navbar Light -->
<nav class="{{-- py-3 bg-white navbar navbar-expand-lg navbar-light z-index-3 --}}">
    <div class="container text-center">
        <div class="row">
        <img  alt="{{ config('app.name', 'Laravel') }}" class="px-3 h-5/6 " src={{ URL::asset('imagenes/' . config('app.logosm', 'Logo_FIE_hor.png')) }}/>
        </div>
    </div>
</nav>
    @yield('content')


    <footer class="sticky-footer" style="background-color: #853398; color: white; position: absolute; bottom: 0px; width: 100%;">
        <div class="flex flex-row justify-center my-auto">
            <div class="flex items-center justify-center my-auto text-center copyright">
                {{-- logo --}}

                <span>Copyright &copy; Facultad de Ingeniería del Ejército 2023</span>
            </div>
        </div>
    </footer>





  <!--   Core JS Files   -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>


  </body>
  @stack('js')
</html>

