@extends('layout/master')
@section('title', 'หน้าหลัก')
    @section('content')
        <h2>รายชื่อครูแผนกไอที</h2>
        <table border="1"  >
            <thead>
                <tr>
                    <th>teaid</th>
                    <th>teaname</th>
                    <th>major</th>
                </tr>
            </thead>
            @foreach ($teacher as $row)
            <tbody>
                <tr>
                    <td>{{ $row['teaid'] }}</td>
                    <td>{{ $row['teaname'] }}</td>
                    <td>{{ $row['major'] }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
@endsection