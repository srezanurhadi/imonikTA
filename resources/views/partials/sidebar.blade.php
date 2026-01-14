<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar Example</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            background: linear-gradient(to bottom, #4A90E2, #007AFF);
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
            width: 200px;
            transition: width 0.3s ease;
            z-index: 1000;
            overflow-x: hidden;
        }
        .sidebar.collapsed {
            width: 80px;
        }
        .sidebar .logo {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            white-space: nowrap;
        }
        .sidebar .logo img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            flex-shrink: 0;
        }
        .sidebar .logo span {
            font-size: 200%;
            font-weight: bold;
            transition: opacity 0.2s ease;
        }
        .sidebar.collapsed .logo span {
            opacity: 0;
            width: 0;
            visibility: hidden;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 10px;
            margin-bottom: 5px;
            border-radius: 10px;
            white-space: nowrap;
            transition: background-color 0.3s ease;
        }
        .sidebar a:not(.collapse-btn) img {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            flex-shrink: 0;
            transition: filter 0.3s ease;
        }
        .sidebar a:hover {
            background-color: #ffffff;
            color: black;
        }
        .sidebar a:hover img {
            filter: brightness(0);
        }
        .sidebar a span {
            transition: opacity 0.2s ease;
        }
        .sidebar.collapsed a:not(.collapse-btn) span {
            opacity: 0;
            width: 0;
            visibility: hidden;
        }
        .sidebar .collapse-btn {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            cursor: pointer;
        }
        .sidebar .collapse-btn img {
            width: 24px;
            height: 24px;
            transition: transform 0.3s ease;
        }
        .sidebar.collapsed .collapse-btn img {
            transform: rotate(180deg);
        }
        .sidebar .collapse-text {
            transition: opacity 0.2s ease, width 0.2s ease, visibility 0.2s ease;
            white-space: nowrap;
        }

        .sidebar.collapsed .collapse-text {
            opacity: 0;
            width: 0;
            visibility: hidden;
            display: none;
        }
        .sidebar .collapse-btn i.fa-bars {
            display: none !important;
        }

        /* Mobile styles */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 10px;
            }

            .sidebar a {
                padding-left: 15px; 
            }

            .sidebar.collapsed {
                width: 100%;
                height: 60px;
                overflow: hidden;
            }

            .sidebar::before {
                content: '';
                display: flex;
                justify-content: space-between;
                align-items: center;
                height: 40px;
            }

            .sidebar .logo {
                position: absolute;
                top: 10px;
                right: 20px;
                display: flex;
                align-items: center;
            }

            .sidebar .logo img {
                width: 30px;
                height: 30px;
            }

            .sidebar.collapsed .logo span {
                display: inline-block;
                opacity: 1;
                height: auto;
                overflow: visible;
            }

            .sidebar .collapse-btn {
                position: absolute;
                top: 10px;
                left: 15px;
                width: 40px;
                height: 40px;
                padding: 5px;
                display: flex;
                align-items: center;
                justify-content: center;
                background-color: transparent;
                border: none;
            }

            .sidebar .collapse-btn span {
                display: none;
            }

            .sidebar .collapse-icon {
                width: 20px;
                height: 20px;
                margin-right: 0;
            }

            .sidebar > a:not(.collapse-btn) {
                margin-top: 5px;
            }

            .sidebar a span {
                display: inline-block;
            }

            .sidebar.collapsed > a:not(.collapse-btn) {
                display: none;
            }

            .sidebar .collapse-btn:hover {
                border-radius: 5px;
            }

            /* New styles for mobile collapse icon */
            .sidebar .collapse-btn img {
                display: none;
            }

            .sidebar .collapse-btn i.fa-bars {
                display: inline-block !important;
                font-size: 24px;
                color: white;
            }

            /* Remove rotation for mobile */
            .sidebar.collapsed .collapse-icon {
                transform: none;
            }
            .sidebar .collapse-btn:hover i.fa-bars {
                color: black;
            }

        }

        /* Additional new styles */
        .sidebar a img {
            transition: filter 0.3s;
        }
        .sidebar a:hover img {
            filter: brightness(0);
        }
        .sidebar .collapse-icon {
            transition: transform 0.3s, filter 0.3s;
        }
        .sidebar.collapsed .collapse-icon {
            transform: rotate(180deg);
        }
        .sidebar .collapse-btn {
            display: flex;
            align-items: center;
            cursor: pointer;
        }
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <div class="logo" style="display: flex; align-items: center;">
            <img src="/assets/images/logop2v.png" alt="Logo" style="max-width:100%; height:auto; width: 40px; height: 40px; border-radius: 50%; margin-right: 10px;" />
            <span style="font">i-Monik</span>
        </div>
        <a href="/" data-bs-toggle="tooltip" data-bs-placement="right" title="Dashboard" style="display: flex; align-items: center;">
            <img src="/assets/images/gauge123.png" alt="Dashboard" style="max-width:100%; height:auto; margin-right: 10px; border-radius: 0;" />
            <span style="font-size: 120%">Dashboard</span>
        </a>
        <a href="/camera" data-bs-toggle="tooltip" data-bs-placement="right" title="Camera" style="display: flex; align-items: center;">
            <img src="/assets/images/camera123.png" alt="Camera" style="max-width:100%; height:auto; margin-right: 10px; border-radius: 0;" />
            <span style="font-size: 120%">Camera</span>
        </a>
        <a href="#" onclick="toggleSidebar()" class="collapse-btn" title="Collapse" style="display: flex; align-items: center;">
            <img src="/assets/images/collapse_icon.png" alt="Collapse" class="collapse-icon" style="width: 24px; height: 24px;" />
            <i class="fas fa-bars" style="display: inline-block;"></i>
            <span class="collapse-text" style="font-size: 120%">Collapse</span>
        </a>
    </div>

    <script>
       function toggleSidebar() {
    var sidebar = document.getElementById('sidebar');
    var bodyWrapper = document.getElementById('content-area');
    var header = document.querySelector('.app-header');

    // Toggle the sidebar's collapsed state
    sidebar.classList.toggle('collapsed');
    if (bodyWrapper) bodyWrapper.classList.toggle('sidebar-collapsed');
    if (header) header.classList.toggle('sidebar-collapsed');

    // Check if the sidebar is collapsed
    if (sidebar.classList.contains('collapsed')) {
        // Destroy and reinitialize tooltips after toggling
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function (tooltipTriggerEl) {
            var tooltip = bootstrap.Tooltip.getInstance(tooltipTriggerEl);
            if (tooltip) {
                tooltip.dispose();
            }
        });

        // Reinitialize tooltips
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
}

// Initialize tooltips on page load
document.addEventListener('DOMContentLoaded', function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

    </script>
</body>
</html>