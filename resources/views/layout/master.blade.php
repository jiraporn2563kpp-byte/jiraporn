<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width =, initial-scale=1.0">
        <title>@yield('content')</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    </head>
    <body>
        <center><h1>Welcome to Project Devops</h1></center>
        <center>
            <a href="{{ url('/') }}"><button class="btn btn-primary">หน้าหลัก</button></a> | 
            <a href="{{ url('/people') }}"><button class="btn btn-primary">บุคลากร</button></a> | 
            <a href="{{ url('/major') }}"><button class="btn btn-primary">สาขาวิชา</button></a> | 
            <a href="{{ url('/contact') }}"><button class="btn btn-primary">ติดต่อเรา</button></a> |
            <a href="{{ url('/students') }}"><button class="btn btn-primary">นักศึกษา</button></a> 
            <!--<a href="{{ url('/index') }}"><button class="btn btn-primary">ไป</button></a>-->
        </center>
        <div class="container">
            @yield('content')
        </div>
        <!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Grayscale - Start Bootstrap Theme</title>
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Font Awesome icons (free version)-->
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Varela+Round" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
       
    </head>


    </body>
</html>