<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <div class="container" >
    <h3> ข้อมูลนักศึกษา </h3>
    <table class = "table table-stript">
       
        <thead>
            <th><a href="{{ route('studentdb.create')}}"><button class="btn btn-success btn-sm"> เพิ่ม </button></a href></th>
            <th>id</th>
            <th>stdid</th>
            <th>stdname</th>
            <th>major</th>
            <th>telephone</th>
        </thead>
        <tbody>
        @foreach ($studentdb as $rw)
            <tr>
                <td></td>
                <td>{{ $rw->id }}</td>
                <td>{{ $rw->stdid }}</td>
                <td>{{ $rw->stdname }}</td>
                <td>{{ $rw->major }}</td>
                <td>{{ $rw->telephone }}</td>
                <td>
                    
                
        <a href="{{ route('studentdb.edit', $rw->id) }}"><button class="btn btn-primary btn-sm"> แก้ไข </button></a>
        <form method="POST" action="{{ route('studentdb.destroy', $rw->id)}}" style="display: inline;">
         @csrf
         @method('DELETE')
         <button type="submit" class="btn btn-danger btn-sm"> ลบ </button>
        </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
</body>
</html>