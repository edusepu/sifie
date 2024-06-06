<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>FIE</title>

  <!-- Favicon -->

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/selectize@0.12.6/dist/css/selectize.default.css">

  <style>
    body {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
    }

    .container {
      text-align: center;
    }

    img {
      width: 500px;
    }

    footer {
      background-color: #335b98;
      color: white;
      position: absolute;
      bottom: 0;
      width: 100%;
    }
  </style>
</head>
<body>

<!-- Navbar Light -->
<nav class="{{-- py-3 bg-white navbar navbar-expand-lg navbar-light z-index-3 --}}">
    <div class="container text-center">
        <div class="row  text-center" style="justify-content: center; align-items: center;">
        <img alt="{{ config('app.name', 'SIFIE') }}" class="px-3 h-5/6 " style="width:500px" src={{ asset('imagenes/' . config('app.logosm', 'Logo_FIE_hor.png')) }}>
        </div>
    </div>
</nav>

@yield('content')

<footer class="sticky-footer">
  <div class="flex flex-row justify-center my-auto">
    <div class="flex items-center justify-center my-auto text-center copyright">
      {{-- logo --}}
      <span>Copyright &copy; Facultad de Ingeniería del Ejército 2023</span>
    </div>
  </div>
</footer>

<!--   Core JS Files   -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/selectize@0.12.6/dist/js/standalone/selectize.min.js"></script>

@stack('js')
</body>
</html>
