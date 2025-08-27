<!DOCTYPE html>
<html>

<head>
    <title>Archive Results</title>
</head>

<body>
    <h1>📦 รายการ Packing Date เก่า</h1>

    @if (isset($error))
        <p style="color:red;">{{ $error }}</p>
    @elseif (isset($success))
    <p style="color:green;">{{ $success }}</p>

@endif

<table border="1">
    <thead>
        <tr>
            <th>ปี</th>
            <th>เดือน</th>
            <th>CRM</th>
            <th>BIGDATA</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($monthlyCountsCRM as $crm)
            @php
                $big = $monthlyCountsBIG->first(function ($b) use ($crm) {
                    return $b->year == $crm->year && $b->month == $crm->month;
                });
            @endphp
            <tr>
                <td>{{ $crm->year }}</td>
                <td>{{ str_pad($crm->month, 2, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $crm->total }}</td>
                <td>{{ $big ? $big->total : 0 }}</td>
            </tr>
        @endforeach
    </tbody>
</table>


</body>


</html>
