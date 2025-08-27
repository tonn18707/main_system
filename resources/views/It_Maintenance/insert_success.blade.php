<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Success</title>
</head>
<body>
    <script>
        window.onload = function () {
            if (window.opener) {
                window.opener.postMessage({
                    type: 'insert_success',
                    message: "{{ $message }}",
                    jobStatus: "{{ $jobStatus }}"
                }, '*');
            }

            // รอแป๊บก่อนปิด (เพื่อให้มีเวลา alert / redirect หน้าแม่)
            setTimeout(() => {
                window.close();
            }, 500); // ปรับเวลาได้ตามต้องการ
        };
    </script>
</body>
</html>
