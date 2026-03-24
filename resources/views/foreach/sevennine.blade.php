<!DOCTYPE html> 
<html> 
<head> 
<title>My view</title> 
</head> 
<body>
<ul>
    @foreach ($sevennine as $employee)
        <li>{{ $employee['name'] }} {{ $employee['surname'] }} — ${{ $employee['salary'] }}</li>
    @endforeach
</ul>
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Surname</th>
            <th>Salary</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($sevennine as $employee)
            <tr>
                <td>{{ $employee['name'] }}</td>
                <td>{{ $employee['surname'] }}</td>
                <td>${{ $employee['salary'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
</body> 
</html>
