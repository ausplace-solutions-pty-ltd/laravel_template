<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Booking System' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        :root {
            --bg: #f4f6fb;
            --nav-bg: #ffffff;
            --card: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --line: #e5e7eb;
            --primary: #2563eb;
            --primary-hover: #1e4ed8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        /* ================= NAVBAR ================= */

        .navbar {
            background: var(--nav-bg);
            border-bottom: 1px solid var(--line);
            padding: 0 24px;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            font-weight: 700;
            font-size: 18px;
            letter-spacing: 0.3px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--muted);
            font-size: 14px;
            font-weight: 500;
            transition: 0.15s ease;
        }

        .nav-links a:hover {
            color: var(--text);
        }

        .nav-cta {
            padding: 8px 14px;
            border-radius: 8px;
            background: var(--primary);
            color: white !important;
            font-weight: 600;
        }

        .nav-cta:hover {
            background: var(--primary-hover);
        }

        /* ================= PAGE WRAPPER ================= */

        .page-wrapper {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 24px;
        }

        /* Optional footer styling */

        .footer {
            border-top: 1px solid var(--line);
            padding: 20px 24px;
            margin-top: 60px;
            font-size: 13px;
            color: var(--muted);
            text-align: center;
        }

        /* Responsive */

        @media (max-width: 768px) {
            .nav-links {
                gap: 16px;
            }

            .page-wrapper {
                margin: 24px auto;
            }
        }
    </style>
</head>
<body>

    <!-- ================= NAVBAR ================= -->
    <!-- <nav class="navbar">
        <div class="nav-container">
            <div class="brand">
                Booking & Scheduling
            </div>

            <div class="nav-links">
                <a href="#">Home</a>
                <a href="#">Services</a>
                <a href="#">Bookings</a>
                <a href="#">Support</a>
                <a href="#" class="nav-cta">Sign In</a>
            </div>
        </div>
    </nav> -->

    <!-- ================= CONTENT ================= -->
    <main class="page-wrapper">
        @yield('content')
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="footer">
        © {{ date('Y') }} {{ config('app.name', 'Bookly') }}. Demo booking interface.
    </footer>

</body>
</html>
