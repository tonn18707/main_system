<!-- Page: รายการเครื่องจักร - Light Theme - No Bootstrap -->
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการเครื่องจักร - PM System</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Sarabun', sans-serif;
        }

        body {
            background-color: #f4f6f8;
            color: #333;
            min-height: 100vh;
        }

        .navbar {
            background-color: #ffffff;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar .title {
            font-size: 20px;
            font-weight: bold;
            color: #00bcd4;
        }

        .navbar .back-btn {
            background-color: #00bcd4;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .container {
            padding: 40px;
        }

        h2 {
            margin-bottom: 24px;
            color: #00bcd4;
        }

        .search-bar {
            margin-bottom: 20px;
        }

        .search-bar input {
            padding: 10px 16px;
            width: 100%;
            max-width: 400px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        .machine-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-radius: 12px;
            overflow: hidden;
        }

        .machine-table th,
        .machine-table td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .machine-table th {
            background-color: #e0f7fa;
            color: #007c91;
            font-weight: bold;
        }

        .machine-table tr:hover {
            background-color: #f1f1f1;
        }

        .actions button {
            margin-right: 6px;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-view {
            background-color: #4caf50;
            color: white;
        }

        .btn-edit {
            background-color: #2196f3;
            color: white;
        }

        .btn-delete {
            background-color: #f44336;
            color: white;
        }

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
            gap: 10px;
        }

        .pagination button {
            padding: 8px 14px;
            border: none;
            border-radius: 6px;
            background-color: #ddd;
            cursor: pointer;
            font-weight: bold;
        }

        .pagination button.active {
            background-color: #00bcd4;
            color: white;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(3px);
            display: none;
            z-index: 10;
        }

        #machineDetailPanel {
            position: fixed;
            top: -100%;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 800px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.2);
            transition: top 0.4s ease;
            z-index: 20;
        }

        #machineDetailPanel.active {
            top: 60px;
        }

        .btn-close-panel {
            display: inline-block;
            margin-bottom: 20px;
            background: #f44336;
            color: white;
            padding: 6px 14px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        h2 {
            color: #00bcd4;
            margin-bottom: 24px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail-item {
            margin-bottom: 12px;
        }

        .detail-item label {
            display: block;
            font-weight: bold;
            color: #555;
        }

        .detail-item span {
            display: block;
            color: #222;
            margin-top: 4px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        td.col-dt {
            line-height: 1.1;
            text-align: center;
        }

        td.col-dt small {
            color: #607d8b;
            font-size: 12px;
        }

        /* table {
            text-align: center;
        } */

        .detail-item input[type="text"],
        .detail-item input[type="date"],
        .detail-item input[type="number"],
        .detail-item input[type="file"],
        .detail-item select {
            height: 38px;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 8px 10px;
            outline: none;
            transition: border-color .15s, box-shadow .15s
        }

        #sub-edit {
            padding: 6px 25px;
            background-color: #00bcd4;
            color: #fff;
            border: none !important;
            font-size: 17px;
            border-radius: 10px;
            font-weight: bold;
        }

        #sub-edit:hover {
            padding: 6px 25px;
            background-color: #03d1ec;
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="navbar">
        <div class="title">📋 รายการเครื่องจักร</div>
        <button class="back-btn" onclick="window.history.back()">← กลับ</button>
    </div>
    <div class="container">
        <h2>รายการเครื่องจักรทั้งหมด</h2>
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="🔍 ค้นหาเครื่องจักร...">
        </div>
        <table class="machine-table" id="machineTable">
            <thead>
                <tr>
                    <th>รหัสเครื่อง</th>
                    <th>ชื่อเครื่องจักร</th>
                    {{-- <th>ประเภท</th> --}}
                    <th>สถานที่</th>
                    <th style="text-align: center;">วันที่ติดตั้ง</th>
                    <th>สถานะ</th>
                    {{-- <th>ผู้รับผิดชอบ</th> --}}
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody id="machineTableBody">
                @foreach ($listmc as $rows)
                    <tr>
                        <td>{{ $rows->asset_no }}</td>
                        <td>{{ $rows->asset_name }}</td>
                        {{-- <td>{{ $rows-> }}</td> --}}
                        <td>{{ $rows->location_id }}</td>
                        <td class="col-dt">
                            @php $d2 = $rows->doc_date ? \Carbon\Carbon::parse($rows->doc_date) : null; @endphp
                            {{ $d2?->format('d/m/Y') ?? '-' }}<br>
                            <small>{{ $d2?->format('H:i') ?? '' }}</small>
                        </td>
                        <td>{{ $rows->status }}</td>
                        <td class="actions">
                            {{-- <button class="btn-view">ดู</button> --}}
                            <button class="btn-edit" onclick="showDetail('{{ $rows->asset_no }}')">แก้ไข</button>
                            <button class="btn-delete">ลบ</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="pagination">
            <button class="active">1</button>
            <button>2</button>
            <button>3</button>
        </div>
    </div>
    <div class="overlay" id="overlay" onclick="hideDetail()"></div>

    <div id="machineDetailPanel">
        <button class="btn-close-panel" onclick="hideDetail()"> ปิด</button>
        <h2 id="h2"></h2>
        <form>
            <div class="detail-grid">
                <div class="detail-item">
                    <label>รหัสเครื่องจักร</label>
                    <input type="text" name="asset_no" id="asset_no">
                    <input type="hidden" name="asset_name" id="asset_name">
                </div>
                <div class="detail-item">
                    <label>สถานที่</label>
                    <input type="text" name="location_id" id="location_id">
                </div>
                <div class="detail-item">
                    <label>วันที่ติดตั้ง</label>
                    <input type="date" name="doc_date" id="doc_date">
                </div>
                <div class="detail-item">
                    <label>สถานะ</label>
                    <input type="text" name="status" id="status">
                </div>
            </div>
            <button type="submit" id="sub-edit">บันทึก</button>
        </form>
    </div>
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script>
        const searchInput = document.getElementById('searchInput');
        const table = document.getElementById('machineTable');
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

        searchInput.addEventListener('keyup', function() {
            const keyword = this.value.toLowerCase();
            for (let row of rows) {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            }
        });

        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, m =>
            ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            } [m])
        );

        const toDate = (s) => (s ?? '').toString().slice(0, 10) || '';

        function showDetail(asset_no) {


            $.ajax({
                url: '/pm/get-detail-mc',
                method: 'GET',
                dataType: 'json',
                data: {
                    asset_no: asset_no,
                },
                success: function(response) {
                    const {
                        data,
                    } = response;

                    const h = (data && (data.header ?? data)) || (response.header ?? response);

                    $('#asset_no').val(esc((h.asset_no ?? '')));
                    $('#asset_name').val(esc((h.asset_name ?? '')));
                    $('#h2').text(esc((h.asset_name ?? '')));
                    $('#location_id').val(toDate(h.location_id));
                    $('#doc_date').val(toDate(h.doc_date));
                    $('#status').val(esc(h.status));

                    // });
                    $('.checklist-container').html();

                    // เปิด panel
                    document.getElementById('machineDetailPanel').classList.add('active');
                    document.getElementById('overlay').style.display = 'block';
                },
                error: function error(xhr) {
                    console.error(xhr.responseText || xhr.statusText);
                    $('.checklist-container').html('<p style="color:#c00">โหลดข้อมูลไม่สำเร็จ</p>');
                }
            });

        }

        function hideDetail() {
            document.getElementById('machineDetailPanel').classList.remove('active');
            document.getElementById('overlay').style.display = 'none';
        }
    </script>
</body>

</html>
