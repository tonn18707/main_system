@props(['type' => 'info', 'message'])

@php
    $classes = [
        'success' => 'alert-success',
        'error' => 'alert-error',
        'warning' => 'alert-warning',
        'info' => 'alert-info',
    ];
@endphp

<div id="custom-alert" class="alert {{ $classes[$type] ?? 'alert-info' }}" x-data="{ show: true }" x-show="show">
    <span>{{ $message }}</span>
    <div onclick="this.parentElement.remove()" class="close-btn">&times;</div>
</div>
<style>
    .alert {
        position: fixed;
        top: 30px;
        right: 30px;
        z-index: 9999;
        padding: 14px 20px;
        border-radius: 8px;
        font-weight: bold;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        color: #333;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        min-width: 250px;
        animation: fadeSlideIn 0.4s forwards;
        font-size: 16px;
    }

    .alert-success {
        background-color: #e6f9ec;
        border-left: 6px solid #66bb6a;
        color: #2e7d32;
    }

    .alert-error {
        background-color: #ffebee;
        border-left: 6px solid #ef5350;
        color: #c62828;
    }

    .alert-warning {
        background-color: #fff8e1;
        border-left: 6px solid #fbc02d;
        color: #f57f17;
    }

    .alert-info {
        background-color: #e3f2fd;
        border-left: 6px solid #42a5f5;
        color: #1565c0;
    }

    .close-btn {
        background: none;
        border: none;
        font-size: 18px;
        font-weight: bold;
        color: inherit;
        cursor: pointer;
    }

    @keyframes fadeSlideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alertBox = document.getElementById('custom-alert');
        if (alertBox) {
            setTimeout(() => {
                alertBox.style.transition = 'opacity 0.5s';
                alertBox.style.opacity = '0';
                setTimeout(() => alertBox.remove(), 500);
            }, 3000); // หายไปใน 3 วินาที
        }
    });
</script>
