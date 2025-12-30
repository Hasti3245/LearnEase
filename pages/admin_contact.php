<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Contact Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
        }

        .sidenav {
            height: 100%;
            width: 0;
            position: fixed;
            z-index: 1;
            top: 0;
            left: 0;
            background-color: #ebfaf9;
            overflow-x: hidden;
            transition: 0.5s;
            padding-top: 60px;
        }

        .sidenav a {
            padding: 8px 8px 8px 32px;
            text-decoration: none;
            font-size: 25px;
            color: black;
            display: block;
            transition: 0.3s;
        }

        .sidenav a:hover {
            color: #000000;
            text-decoration: underline;
        }

        .sidenav .closebtn {
            position: absolute;
            top: 0;
            font-size: 36px;
            margin-left: 90px;
        }

        #main {
            transition: margin-left .5s;
            padding: 8px;
            background-color: #f8f9fa;
        }

        #main a {
            text-decoration: none;
        }

        #main a:hover {
            text-decoration: underline;
        }

        @media screen and (max-height: 450px) {
            .sidenav { padding-top: 15px; }
            .sidenav a { font-size: 18px; }
        }

        .flip-card {
            background-color: transparent;
            width: 200px;
            height: 200px;
            perspective: 1000px;
            margin-top: 40px;
            margin-left: 40px;
        }

        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
            transition: transform 0.6s;
            transform-style: preserve-3d;
            box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
        }

        .flip-card:hover .flip-card-inner {
            transform: rotateY(180deg);
        }

        .flip-card-front, .flip-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
        }

        .flip-card-front {
            background-color: #bbb;
            color: black;
        }

        .flip-card-back {
            background-color: #2980b9;
            color: white;
            transform: rotateY(180deg);
        }

        .main-footer {
            height: 60px;
            padding: 16px;
            background-color: #f8f9fa;
            margin-top: 70px;
        }

        table {
            width: 900px;
            margin: 4% auto;
            text-align: center;
        }

        th {
            border: 3px solid gray;
            background-color: black;
            color: white;
        }

        td {
            border: 3px solid gray;
        }

        .pagination {
            display: inline-block;
            margin-top: 50px;
            margin-left: auto;
            margin-right: auto;
        }

        .pagination a {
            color: black;
            float: left;
            padding: 8px 16px;
            text-decoration: none;
            transition: background-color .3s;
            border: 1px solid #ddd;
            margin: 0 4px;
        }

        .pagination a:hover:not(.active) {
            background-color: #ebfaf9;
        }
    </style>
</head>
<body>
    <nav id="mySidenav" class="sidenav">
        <img src="elogo.png" width="80px" height="80px" alt="Logo" class="brand-image img-circle elevation-3" style="margin-top:-40px;margin-left:20px;">
        <p style="font-size:25px;margin-top:-70px;margin-left:120px;">LearnEase</p>
        <br>
        <a href="admin.html">Home</a>
        <a href="admin.html">Assessment</a>
        <a href="admin_contact.php">Contact</a>
    </nav>

    <div id="main">
        <span style="font-size:30px;cursor:pointer;" onclick="toggleNav()">&#9776;</span>
        <a href="admin_user.html" style="margin-left:30px;font-size:30px;color:black;">Home</a>
        <span style="font-size:28px;color:black;display: flex;justify-content: flex-end;">
            <a href="adminlogin.php" style="color:black;margin-right:50px;">Logout</a>
        </span>
        <br><br>
        <h1>User Contact Details</h1>
        <?php
            include("conn.php");

            $sql = "SELECT * FROM contact";
            $result = mysqli_query($conn, $sql) or die("Query Error");

            if(mysqli_num_rows($result) > 0) {
        ?>
        <table cellpadding="7px">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NAME</th>
                    <th>ADDRESS</th>
                    <th>NUMBER</th>
                    <th>MESSAGE</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['sr_no']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                    <td><?php echo htmlspecialchars($row['number']); ?></td>
                    <td><?php echo htmlspecialchars($row['message']); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <?php } ?>
        <footer class="main-footer">
            <strong>&copy; 2024-2025 <a href="#">LearnEase</a></strong>
            All rights reserved.
        </footer>
    </div>

    <script>
        let isNavOpen = localStorage.getItem('isNavOpen') === 'true';

        function toggleNav() {
            if (isNavOpen) {
                closeNav();
            } else {
                openNav();
            }
            isNavOpen = !isNavOpen;
            localStorage.setItem('isNavOpen', isNavOpen);
        }

        function openNav() {
            document.getElementById("mySidenav").style.width = "250px";
            document.getElementById("main").style.marginLeft = "250px";
        }

        function closeNav() {
            document.getElementById("mySidenav").style.width = "0";
            document.getElementById("main").style.marginLeft = "0";
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (isNavOpen) {
                openNav();
            }
        });
    </script>
</body>
</html>
