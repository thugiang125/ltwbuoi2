<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>So sánh GET và POST</title>
    <style>
        .box {
            border: 1px solid black;
            padding: 15px;
            margin: 20px 0;
            width: 350px;
        }
        table {
            border-collapse: collapse;
            width: 70%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
    <h2>Phương thức GET</h2>
    <div class="box">
        <form method="get" action="">
            <label>Tên đăng nhập:</label>
            <input type="text" name="user"><br><br>
            <label>Mật khẩu:</label>
            <input type="password" name="pass"><br><br>
            <input type="submit" value="Gửi GET">
        </form>

        <?php
        if (isset($_GET["user"])) {
            echo "<p><b>Dữ liệu nhận bằng GET:</b></p>";
            echo "User: " . htmlspecialchars($_GET["user"]) . "<br>";
            echo "Pass: " . htmlspecialchars($_GET["pass"]) . "<br>";
        }
        ?>
    </div>

    <h2>Phương thức POST</h2>
    <div class="box">
        <form method="post" action="">
            <label>Tên đăng nhập:</label>
            <input type="text" name="user"><br><br>
            <label>Mật khẩu:</label>
            <input type="password" name="pass"><br><br>
            <input type="submit" value="Gửi POST">
        </form>

        <?php
        if (isset($_POST["user"])) {
            echo "<p><b>Dữ liệu nhận bằng POST:</b></p>";
            echo "User: " . htmlspecialchars($_POST["user"]) . "<br>";
            echo "Pass: " . htmlspecialchars($_POST["pass"]) . "<br>";
        }
        ?>
    </div>

    <h2>Bảng so sánh GET và POST</h2>
    <table>
        <tr>
            <th>Tiêu chí</th>
            <th>GET</th>
            <th>POST</th>
        </tr>
        <tr>
            <td>Cách gửi dữ liệu</td>
            <td>Gửi qua URL (tham số)</td>
            <td>Gửi ngầm trong request</td>
        </tr>
        <tr>
            <td>Bảo mật</td>
            <td>Kém bảo mật (dễ thấy trên URL)</td>
            <td>Bảo mật hơn, không hiển thị trên URL</td>
        </tr>
        <tr>
            <td>Kích thước dữ liệu</td>
            <td>Giới hạn (tùy trình duyệt, ~2000 ký tự)</td>
            <td>Không giới hạn lớn</td>
        </tr>
        <tr>
            <td>Dùng khi nào</td>
            <td>Truy vấn, tìm kiếm, truyền tham số</td>
            <td>Gửi form đăng nhập, thông tin nhạy cảm</td>
        </tr>
    </table>
</body>
</html>
