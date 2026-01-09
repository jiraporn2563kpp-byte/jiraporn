<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <form method="POST" action="{{ route('studentdb.update',$studentdb->id) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">รหัสนักศึกษา</label>
                <input type="text" class="form-control" name="stdid" value="{{ $studentdb->stdid}}" placeholder="กรอกรหัสนักศึกษา">
            </div>
            <div class="mb-3">
                <label class="form-label">ชื่อนักศึกษา</label>
                <input type="text" class="form-control" name="stdname" value="{{ $studentdb->stdname}}" placeholder="กรอกชื่อนักศึกษา">
            </div>
            <div class="mb-3">
                <label class="form-label">สาขาวิชา</label>
                <input type="text" class="form-control" name="major" value="{{ $studentdb->major }}" placeholder="กรอกสาขาวิชา">
            </div>
            <div class="mb-3">
                <label class="form-label">เบอร์</label>
                <input type="text" class="form-control" name="telephone" value="{{ $studentdb->telephone}}" placeholder="กรอกเบอร์">
            </div>
            <div class="mb-3">
                <input type="submit" class="form-control" value="บันทึก">
            </div>
        </form>
    </div>
</body>
</html>