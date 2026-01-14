<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Camera Report</title>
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
        .foto-url-column {
            max-width: 200px;
            word-wrap: break-word;
            white-space: normal;
        }
    </style>
</head>
<body>
    <center>
        <h1>Camera Report</h1>
    </center>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>SN</th>
                <th class="foto-url-column">URL Foto</th>
                <th>Date</th>
                <th>Time</th>
                <th>Delay</th>
                <th>Hasil</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['sn'] }}</td>
                    <td class="foto-url-column">{{ $item['foto_url'] }}</td>
                    <td>{{ $item['dgw_format'] }}</td>
                    <td>{{ $item['tgw_format'] }}</td>
                    <td>{{ $item['delay'] }}</td>
                    <td>{{ $item['hasil'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>