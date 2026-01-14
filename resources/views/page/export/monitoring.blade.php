<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monitoring Report</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <center>
        <h1>Monitoring Report</h1>
    </center>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>SN</th>
                <th>Light</th>
                <th>pH</th>
                <th>TDS</th>
                <th>Humidity</th>
                <th>Temperature</th>
                <th>Water Level</th>
                <th>Date</th>
                <th>Time</th>
                <th>Delay</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['sn'] }}</td>
                    <td>{{ $item['light'] }}</td>
                    <td>{{ $item['ph'] }}</td>
                    <td>{{ $item['tds'] }}</td>
                    <td>{{ $item['humidity'] }}</td>
                    <td>{{ $item['temperature'] }}</td>
                    <td>{{ $item['water_level'] }}</td>
                    <td>{{ $item['dgw_format'] }}</td>
                    <td>{{ $item['tgw_format'] }}</td>
                    <td>{{ $item['delay'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>