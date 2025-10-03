<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset('resources/css/lichsu.css') }}" />
    <title>Lịch sử mua hàng</title>
</head>

<body>

    <div class="header">
        <h2>Lịch Sử Mua Hàng</h2>
        <a href="{{ url('/') }}">Trang Chủ</a>
    </div>
    <table id="historyTable">
        <thead>
            <tr>
                <th>Người mua</th>
                <th>Sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thời gian</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <!-- ----- js --- -->
    <script src="./lichsu.js"></script>
</body>

</html>