<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" integrity="sha384-pvBshWk2BC7r2xNUGIjRql3KMZ9IeTMG8OV9FkWUr5aGQYRpKKLewVHbph+It+48" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js" integrity="sha384-AHP9+OV3Z6kNQeHX8K3A+PFuWVKcKvh/LH5Q/R5C2YiLd2Xq6Wl2iSpvjMSyyGkS" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

    <title>@yield("title")</title>
    <style>
        .navbar {
            width: 100%;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Brand */
        .nav-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-logo {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #60a5fa, #34d399);
            display: grid;
            place-items: center;
            font-weight: 700;
            color: white;
        }

        .nav-brand {
            font-weight: 600;
            font-size: 16px;
            color: #1f2937;
        }

        /* Links */
        .nav-links {
            display: flex;
            gap: 24px;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 14px;
            color: #4b5563;
            font-weight: 500;
            padding: 6px 0;
            border-bottom: 2px solid transparent;
        }

        .nav-links a.active {
            color: #2563eb;
            border-color: #2563eb;
        }

        .nav-links a:hover {
            color: #2563eb;
        }

        /* Right Section */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .icon-btn {
            border: none;
            background: transparent;
            font-size: 18px;
            cursor: pointer;
        }

        .profile-dropdown {
            position: relative;
        }

        .profile-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 14px;
        }

        .avatar-sm {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #e5e7eb;
            display: grid;
            place-items: center;
            font-weight: 600;
            font-size: 12px;
        }

        .dropdown-menu {
            position: absolute;
            top: 42px;
            right: 0;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            display: none;
            flex-direction: column;
            min-width: 160px;
        }

        .dropdown-menu a {
            padding: 10px 14px;
            text-decoration: none;
            font-size: 13px;
            color: #374151;
        }

        .dropdown-menu a:hover {
            background: #f3f4f6;
        }

        /* Mobile Toggle */
        .menu-toggle {
            display: none;
            border: none;
            background: transparent;
            font-size: 22px;
            cursor: pointer;
        }

        /* Responsive */
        @media (max-width: 900px) {

            .nav-links {
                position: absolute;
                top: 64px;
                left: 0;
                width: 100%;
                background: #ffffff;
                flex-direction: column;
                gap: 0;
                border-bottom: 1px solid #e5e7eb;
                display: none;
            }

            .nav-links a {
                padding: 12px 20px;
                border-bottom: 1px solid #f3f4f6;
            }

            .menu-toggle {
                display: block;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="nav-container" style="width:100%">
            <!-- Center: Links -->
             <div>

             </div>
            <div class="nav-links" id="navLinks">
                <a href="#" class="active">Dashboard</a>
                <a href="#">Orders</a>
                <a href="#">Customers</a>
                <a href="#">Inventory</a>
                <a href="#">Reports</a>
            </div>

            <!-- Right: Actions -->
            <div class="nav-right">
                <button class="icon-btn">🔔</button>

                <div class="profile-dropdown">
                    <button class="profile-btn" onclick="toggleDropdown()">
                        <span class="avatar-sm">JD</span>
                        <span class="profile-name">John</span>
                    </button>

                    <div class="dropdown-menu" id="dropdownMenu">
                        <a href="#">Profile</a>
                        <a href="#">Settings</a>
                        <a href="#">Logout</a>
                    </div>
                </div>

                <!-- Mobile Toggle -->
                <button class="menu-toggle" onclick="toggleMenu()">☰</button>
            </div>

        </div>
    </nav>
    <div>@yield("content")</div>

    <script>
        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            menu.style.display = menu.style.display === 'flex' ? 'none' : 'flex';
        }

        function toggleMenu() {
            const links = document.getElementById('navLinks');
            links.style.display = links.style.display === 'flex' ? 'none' : 'flex';
        }

        window.addEventListener('click', function(e) {
            if (!e.target.closest('.profile-dropdown')) {
                document.getElementById('dropdownMenu').style.display = 'none';
            }
        });
    </script>

</body>

</html>