<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>สรุปใบสั่งงาน | IT Report Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Prompt', sans-serif;
            background: linear-gradient(135deg, #eef1f5, #dbe9f4);
            color: #333;
            padding: 20px;
        }

        header {
            text-align: right;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 20px;
            color: #444;
        }

        .dashboard {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .card {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .card h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            text-align: center;
        }

        .filter-container {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .filter-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: center;
            /* justify-content: space-between; */
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            min-width: 250px;
        }

        .filter-group label {
            font-size: 14px;
            margin-bottom: 6px;
            color: #666;
        }

        .filter-group input,
        .filter-group select {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        .radio-section,
        .view-type-section {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            color: #444;
        }

        .button-group {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .btn {
            padding: 10px 65px;
            font-size: 14px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: 0.2s;
        }

        .btn-search {
            background-color: #1976d2;
            color: white;
            margin-top: 27px;
        }

        .btn-print {
            background-color: #4caf50;
            color: white;
        }

        .btn-exit {
            background-color: #d32f2f;
            color: white;
        }


        @media (max-width: 600px) {
            .filter-bar {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media print {
            body * {
                visibility: hidden;
            }

            .print-area,
            .print-area * {
                visibility: visible;
            }

            .print-area {
                text-align: center;
                justify-content: center;
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            .dashboard {
                display: flex;
                justify-content: center;
                align-items: flex-start;
                flex-wrap: wrap;
                gap: 20px;
                margin-top: 20px;
            }

            .btn-print {
                display: none !important;
            }

            .print-area>.chart-box {
                background: #fff;
                border-radius: 12px;
                padding: 16px;
                box-shadow: 0 0 6px rgba(0, 0, 0, 0.1);
                text-align: center;
            }

            .card {
                width: 300px !important;
                height: 460px !important;
            }

            #chart-status,
            #chart-type,
            #chart-problem,
            #chart-user {
                width: 250px !important;
                height: 250px !important;
            }

            #btn-print, #btn-exit, #btn-saerch{
                display: none;
            }
        }
    </style>
</head>

<body>

    <header>บริษัท โนวา ออร์แกนิค จำกัด (มหาชน)</header>
    <div class="print-area">
        <h2>รายงานสรุปงาน IT</h2>
        <div class="dashboard">
            <div class="card">
                <h3>แยกตามสถานะ</h3>
                <canvas id="chart-status"></canvas>
            </div>
            <div class="card">
                <h3>แยกตามประเภท</h3>
                <canvas id="chart-type"></canvas>
            </div>
            <div class="card">
                <h3>แยกตามสาเหตุ/อาการ</h3>
                <canvas id="chart-problem"></canvas>
            </div>
            <div class="card">
                <h3>แยกตามผู้รับงาน</h3>
                <canvas id="chart-user"></canvas>
            </div>
        </div>
        <form action="{{ route('report_graph.search') }}" method="POST">
            @csrf
            <input type="hidden" name="JOB_STATUS" value="{{ $jobStatus }}">
            <div class="filter-container">
                <!-- Row 1: Date + Officer -->
                <div class="filter-row">
                    <div class="filter-group">
                        <label>วันที่เริ่ม</label>
                        <input type="date" name="start-date" id="start-date">
                    </div>
                    <div class="filter-group">
                        <label>ถึงวันที่</label>
                        <input type="date" id="end-date" name="end-date">
                    </div>
                    <div class="filter-group">
                        <label>ผู้รับ</label>
                        <select id="officer" name="officer">
                            <option value="all">ทั้งหมด</option>
                            @foreach ($offName as $officer)
                                <option value="{{ $officer->emp_id }}" data-name="{{ $officer->emp_name }}">
                                    {{ $officer->emp_id }} - {{ $officer->emp_name }}
                                </option>
                            @endforeach
                            <!-- เพิ่ม options จาก backend -->
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>ประเภทงาน</label>
                        <select id="job-type" name="job-type">
                            <option value="all">ทั้งหมด</option>
                            <option value="SOFTWARE">Software</option>
                            <option value="HARDWARE">Hardware</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <button class="btn btn-search" type="submit" id="btn-saerch">ค้นหา</button>
                    </div>
                </div>

                <!-- Row 2: View type + Work type -->
                <div class="filter-row">
                    <div class="button-group">
                        {{-- <button class="btn btn-search">ค้นหา</button> --}}
                        <button class="btn btn-print" id="btn-print">Print</button>
                        <button type="button" class="btn btn-exit" id="btn-exit"
                            data-url="{{ route('itservice_main_menu') }}" onclick="clearLocal()">Exit</button>
                    </div>
                </div>

                <!-- Row 3: Buttons -->


            </div>
        </form>
    </div>


    <script>
        const typeData = @json($by_type ?? []);
        const officerData = @json($by_officer ?? []);
        const statusData = @json($status ?? []);
        const problem = @json($problem ?? []);

        // เก็บ instance ของแต่ละ chart เพื่อ destroy ได้
        let chartStatusInstance = null;
        let chartUserInstance = null;
        let chartTypeInstance = null;
        let chartProblemInstance = null;

        // ===== แยกตามสถานะ =====
        if (statusData.length > 0) {
            const statusLabels = statusData.map(item => item.status_name);
            const statusValues = statusData.map(item => item.total);

            const total = statusValues.reduce((a, b) => a + b, 0);

            // const statusLabelsWithPercent = statusLabels.map((label, idx) => {
            //     const percent = ((statusValues[idx] / total) * 100).toFixed(1);
            //     return `${label} (${percent}%)`;
            // });

            if (chartStatusInstance) {
                chartStatusInstance.destroy();
            }

            chartStatusInstance = new Chart(document.getElementById('chart-status'), {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusValues,
                        backgroundColor: ['#42a5f5', '#ffb74d', '#66bb6a', '#ef5350']
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            position: 'bottom',
                            align: 'center',
                            labels: {
                                boxWidth: 20,
                                padding: 12,
                                font: {
                                    size: 18,
                                    weight: 'normal',
                                },
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    const total = statusValues.map(Number).reduce((a, b) => a + b, 0);

                                    return data.labels.map((label, i) => {
                                        const value = data.datasets[0].data[i];
                                        const percent = ((value / total) * 100).toFixed(1);

                                        return {
                                            text: `${label} ${value}/งาน(${percent}%)`,
                                            fillStyle: data.datasets[0].backgroundColor[i],
                                            strokeStyle: data.datasets[0].borderColor?.[i] || '',
                                            lineWidth: 1,
                                            hidden: false,
                                            index: i
                                        };
                                    });
                                }
                            }
                        },
                        // ❌ ปิด datalabels ไม่ต้องโชว์ใน chart
                        datalabels: {
                            display: false
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        }


        // ===== แยกตามประเภท =====
        if (typeData.length > 0) {
            const typeLabels = typeData.map(item => item.REQUEST_TYPE);
            const typeValues = typeData.map(item => item.total);

            const total = typeValues.reduce((a, b) => a + b, 0);



            if (chartTypeInstance) {
                chartTypeInstance.destroy();
            }

            chartTypeInstance = new Chart(document.getElementById('chart-type'), {
                type: 'doughnut',
                data: {
                    labels: typeLabels,
                    datasets: [{
                        data: typeValues,
                        backgroundColor: ['#7e57c2', '#26a69a', '#42a5f5', '#ef5350']
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            position: 'bottom',
                            align: 'center',
                            labels: {
                                boxWidth: 20,
                                padding: 12,
                                font: {
                                    size: 18,
                                    weight: 'normal',
                                },
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    const total = typeValues.map(Number).reduce((a, b) => a + b, 0);

                                    return data.labels.map((label, i) => {
                                        const value = data.datasets[0].data[i];
                                        const percent = ((value / total) * 100).toFixed(1);

                                        return {
                                            text: `${label} ${value}/งาน(${percent}%)`,
                                            fillStyle: data.datasets[0].backgroundColor[i],
                                            strokeStyle: data.datasets[0].borderColor?.[i] || '',
                                            lineWidth: 1,
                                            hidden: false,
                                            index: i
                                        };
                                    });
                                }
                            }
                        },
                        // ❌ ปิด datalabels ไม่ต้องโชว์ใน chart
                        datalabels: {
                            display: false
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        }

        // ===== แยกตามพนักงาน =====
        if (officerData.length > 0) {
            const officerLabels = officerData.map(item => item.OFFICER_EMPNAME);
            const officerValues = officerData.map(item => item.total);

            const total = officerValues.reduce((a, b) => a + b, 0);

            if (chartUserInstance) {
                chartUserInstance.destroy();
            }

            chartUserInstance = new Chart(document.getElementById('chart-user'), {
                type: 'doughnut',
                data: {
                    labels: officerLabels,
                    datasets: [{
                        data: officerValues,
                        backgroundColor: ['#f06292', '#7986cb', '#81c784', '#ffa726', '#ba68c8']
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            position: 'bottom',
                            align: 'center',
                            labels: {
                                boxWidth: 20,
                                padding: 12,
                                font: {
                                    size: 18,
                                    weight: 'normal',
                                },
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    const total = officerValues.map(Number).reduce((a, b) => a + b, 0);

                                    return data.labels.map((label, i) => {
                                        const value = data.datasets[0].data[i];
                                        const percent = ((value / total) * 100).toFixed(1);

                                        return {
                                            text: `${label} ${value}/งาน(${percent}%)`,
                                            fillStyle: data.datasets[0].backgroundColor[i],
                                            strokeStyle: data.datasets[0].borderColor?.[i] || '',
                                            lineWidth: 1,
                                            hidden: false,
                                            index: i
                                        };
                                    });
                                }
                            }
                        },
                        // ❌ ปิด datalabels ไม่ต้องโชว์ใน chart
                        datalabels: {
                            display: false
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        }

        if (problem.length > 0) {
            const problemLabels = problem.map(item => `${item.problem_name}`);
            const problemValues = problem.map(item => Number(item.total));

            const total = problemValues.reduce((a, b) => a + b, 0);

            if (chartProblemInstance) {
                chartProblemInstance.destroy();
            }

            chartProblemInstance = new Chart(document.getElementById('chart-problem'), {
                type: 'doughnut',
                data: {
                    labels: problemLabels,
                    datasets: [{
                        data: problemValues,
                        backgroundColor: ['#f06292', '#7986cb', '#81c784', '#ffa726', '#ba68c8']
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            position: 'bottom',
                            align: 'center',
                            labels: {
                                boxWidth: 20,
                                padding: 12,
                                font: {
                                    size: 18,
                                    weight: 'normal',
                                },
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    const total = problemValues.map(Number).reduce((a, b) => a + b, 0);

                                    return data.labels.map((label, i) => {
                                        const value = data.datasets[0].data[i];
                                        const percent = ((value / total) * 100).toFixed(1);

                                        return {
                                            text: `${label} ${value}/งาน(${percent}%)`,
                                            fillStyle: data.datasets[0].backgroundColor[i],
                                            strokeStyle: data.datasets[0].borderColor?.[i] || '',
                                            lineWidth: 1,
                                            hidden: false,
                                            index: i
                                        };
                                    });
                                }
                            }
                        },
                        // ❌ ปิด datalabels ไม่ต้องโชว์ใน chart
                        datalabels: {
                            display: false
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        }

        document.getElementById('btn-exit').addEventListener('click', function() {
            const job_status = document.querySelector('input[name="JOB_STATUS"]').value;
            const baseUrl = this.dataset.url;
            const url = `${baseUrl}?job_status=${encodeURIComponent(job_status)}`;
            window.location.href = url;
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const startDateInput = document.getElementById('start-date');
            const endDateInput = document.getElementById('end-date');
            const officerSelect = document.getElementById('officer');
            const jobTypeSelect = document.getElementById('job-type');

            // 🔁 โหลดค่าจาก localStorage (ถ้ามี)
            if (localStorage.getItem('filter-start-date')) {
                startDateInput.value = localStorage.getItem('filter-start-date');
            }
            if (localStorage.getItem('filter-end-date')) {
                endDateInput.value = localStorage.getItem('filter-end-date');
            }
            if (localStorage.getItem('filter-officer')) {
                officerSelect.value = localStorage.getItem('filter-officer');
            }
            if (localStorage.getItem('filter-job-type')) {
                jobTypeSelect.value = localStorage.getItem('filter-job-type');
            }

            // ✅ บันทึกค่าลง localStorage เมื่อมีการเปลี่ยน
            startDateInput.addEventListener('change', () => {
                localStorage.setItem('filter-start-date', startDateInput.value);
            });

            endDateInput.addEventListener('change', () => {
                localStorage.setItem('filter-end-date', endDateInput.value);
            });

            officerSelect.addEventListener('change', () => {
                localStorage.setItem('filter-officer', officerSelect.value);
            });

            jobTypeSelect.addEventListener('change', () => {
                localStorage.setItem('filter-job-type', jobTypeSelect.value);
            });
        });

        document.getElementById('btn-print').addEventListener('click', () => {
            window.print();
        });

        // public/js/main.js

function clearLocal() {
    localStorage.clear();
}

    </script>


</body>

</html>
