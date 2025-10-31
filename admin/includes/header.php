<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2e7d32;
            --secondary-color: #1b5e20;
            --accent-color: #f0f4f7;
            --text-color: #333;
        }

        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--accent-color);
            color: var(--text-color);
            height: 100%;
        }
        
        .main-layout {
            display: flex;
            height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            background: linear-gradient(180deg, var(--primary-color), var(--secondary-color));
            color: #fff;
            padding: 2rem 1rem;
            box-shadow: 2px 0 8px rgba(0,0,0,0.1);
            flex-shrink: 0;
            overflow-y: auto;
        }

        .sidebar h4 {
            font-weight: bold;
            margin-bottom: 2.5rem;
        }

        .sidebar .nav-link {
            color: #e8f5e9;
            font-size: 1rem;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            transition: 0.3s;
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
        }
        
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.3);
            color: #fff;
            font-weight: bold;
        }

        .sidebar .logout {
            color: #ffcdd2 !important;
        }

        .sidebar .logout:hover {
            background: rgba(255, 255, 255, 0.15);
        }
        
        /* Content Area */
        .content-area {
            flex-grow: 1;
            overflow-y: auto;
            padding: 1.5rem;
        }

        .welcome-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: #fff;
            padding: 2.5rem 1.5rem;
            border-radius: 16px;
            margin-bottom: 2rem;
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }

        .welcome-section h2 {
            margin: 0;
            font-weight: bold;
            font-size: 2rem;
        }

        .welcome-section p {
            margin-top: 0.5rem;
            font-size: 1rem;
            opacity: 0.9;
        }

        .card {
            border: none;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            padding: 1.5rem;
            text-align: center;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.12);
        }

        .card h5 {
            font-size: 0.875rem;
            color: #666;
            margin-bottom: 0.5rem;
        }

        .card h2 {
            font-size: 1.75rem;
            font-weight: bold;
        }

        .card.berita h2 { color: #2e7d32; }
        .card.galeri h2 { color: #558b2f; }
        .card.penduduk h2 { color: #8d6e63; }
        .card.wisata h2 { color: #00695c; }
        .card.umkm h2 { color: #6a1b9a; }
        .card.potensi h2 { color: #c62828; }

        .chart-container {
            position: relative;
            height: 320px;
            background: #fff;
            border-radius: 12px;
            padding: 1rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 767.98px) {
            .main-layout {
                flex-direction: column;
                height: auto;
            }
            .sidebar {
                min-height: auto;
                padding: 1rem;
                position: relative;
            }
            .sidebar h4, .sidebar ul {
                text-align: center;
            }
            .content-area {
                overflow-y: visible;
            }
            .card h2 {
                font-size: 1.25rem;
            }
            .card h5 {
                font-size: 0.75rem;
            }
        }
    </style>
</head>
<body>
<div class="main-layout">
