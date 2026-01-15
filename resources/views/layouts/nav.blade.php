<!-- resources/views/layouts/app.blade.php -->

<html>
    <head>
        <title>@yield('title')</title>
        <meta charset="utf-8">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
      <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">موقعي</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href='/home2'>المنزل</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href='/user'>المستخدم</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href=>المنشورات</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
@yield('cont')
@section('sidbare')
<h1>I am from Parent</h1>
 @show


    </body>
</html>