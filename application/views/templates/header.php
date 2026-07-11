<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title><?= $title ?? 'PUSKOM UNIM' ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: #fef9f5;
            overflow-x: hidden;
        }

        /* MODERN & MINIMALIST SCROLLBAR GLOBAL */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(249, 115, 22, 0.4);
            border-radius: 10px;
            transition: background 0.3s;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(249, 115, 22, 0.8);
        }

        /* LAYOUT */
        .app-layout {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* SIDEBAR MINIMALIS */
        .sidebar-white {
            width: 100%;
            max-width: 260px;
            /* Diperkecil dari 380px agar proporsional */
            background: #ffffff;
            color: #333;
            height: 100vh;
            position: sticky;
            top: 0;
            left: 0;
            overflow-y: auto;
            /* Hanya muncul jika konten meluap */
            flex-shrink: 0;
            box-shadow: 2px 0 12px rgba(0, 0, 0, 0.03);
            border-right: 1px solid #f0e6df;
        }

        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid #f0e6df;
            margin-bottom: 15px;
        }

        .sidebar-header h3 {
            font-weight: 700;
            font-size: 1.3rem;
            margin: 0;
            color: #f97316;
            display: flex;
            align-items: center;
        }

        .sidebar-header p {
            font-size: 0.75rem;
            color: #888;
            margin: 3px 0 0;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        /* NAVIGASI MENU WITH SOFT HOVER EFFECT */
        .sidebar-white .nav-item {
            margin: 4px 14px;
        }

        .sidebar-white .nav-link {
            color: #555;
            padding: 10px 14px;
            border-radius: 10px;
            /* Border-radius komponen halus */
            font-weight: 500;
            transition: all 0.25s ease-in-out;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.9rem;
        }

        .sidebar-white .nav-link i {
            width: 20px;
            font-size: 1.1rem;
            color: #f97316;
            transition: transform 0.25s ease;
        }

        .sidebar-white .nav-link:hover {
            background: #fff5f0;
            color: #f97316;
            padding-left: 18px;
            /* Efek bergeser halus saat di-hover */
        }

        .sidebar-white .nav-link:hover i {
            transform: scale(1.1);
        }

        .sidebar-white .nav-link.active {
            background: #f97316;
            color: white;
            font-weight: 600;
        }

        .sidebar-white .nav-link.active i {
            color: white;
        }

        .sidebar-white hr {
            background: #f0e6df;
            margin: 15px 14px;
        }

        /* LOGOUT BUTTON */
        .logout-btn {
            margin: 15px 14px;
            padding: 10px 14px;
            background: #fff5f0;
            border-radius: 10px;
            color: #f97316;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: all 0.25s;
            border: 1px solid #ffe0d0;
            font-size: 0.9rem;
        }

        .logout-btn:hover {
            background: #f87171;
            color: white;
            border-color: #f87171;
            text-decoration: none;
        }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            min-width: 0;
            background: #fef9f5;
        }

        /* TOPBAR */
        .topbar-white {
            background: white;
            padding: 0.8rem 2rem;
            border-bottom: 1px solid #f0e6df;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-avatar {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 6px 14px;
            border-radius: 30px;
            background: #fff5f0;
            border: 1px solid #ffe0d0;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .user-avatar:hover {
            background: #ffe0d0;
        }

        .user-avatar i {
            font-size: 1.1rem;
            color: #f97316;
        }

        /* CONTENT AREA */
        .content-area {
            padding: 24px;
            /* Disesuaikan agar spacing lebih simetris */
            flex: 1;
        }

        /* RESPONSIVE & MOBILE TOGGLE REPAIR */
        @media (max-width: 768px) {
            .sidebar-white {
                position: fixed;
                transform: translateX(-100%);
                z-index: 1050;
                transition: transform 0.3s ease;
                max-width: 260px;
            }

            .sidebar-white.open {
                transform: translateX(0);
            }

            .mobile-toggle {
                display: block !important;
                position: fixed;
                top: 12px;
                left: 15px;
                z-index: 1060;
                background: #f97316;
                border: none;
                color: white;
                font-size: 1.3rem;
                padding: 6px 10px;
                border-radius: 8px;
            }

            .topbar-white {
                padding: 0.8rem 1rem;
                padding-left: 60px;
            }

            .content-area {
                padding: 16px;
            }
        }

        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #f97316;
            cursor: pointer;
        }

        /* FLASH MESSAGE */
        .alert-flash {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1100;
            border-radius: 10px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
</head>

<body>

    <div class="app-layout">