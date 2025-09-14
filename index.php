<!DOCTYPE html>
<html lang="fa">
<head>
  <meta charset="UTF-8">
  <title>سامانه مدیریت و ارتباطات مدرسه</title>
  <style>
    body {
      font-family: Tahoma, sans-serif;
      background-color: #ddd;
      text-align: center;
      direction: rtl;
    }
    .header {
      background-color: #4b0082;
      color: white;
      padding: 20px;
      font-size: 22px;
      margin-bottom: 30px;
    }
    .container {
      display: flex;
      justify-content: center;
      gap: 20px;
    }
    .card {
      background-color: #3366aa;
      color: white;
      padding: 30px 20px;
      width: 220px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .card h3 {
      margin-bottom: 15px;
    }
    .card input {
      display: block;
      width: 100%;
      padding: 8px;
      margin-bottom: 10px;
      border: none;
      border-radius: 5px;
    }
    .card button {
      padding: 8px 20px;
      background-color: #eee;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .card button:hover {
      background-color: #ccc;
    }
  </style>
</head>
<body>

  <div class="header">سامانه مدیریت و ارتباطات مدرسه</div>

  <div class="container">
    <div class="card">
      <h3>ورود مدیر</h3>
      <form action="admin/login.php" method="post">
        <input type="text" name="username" placeholder="نام کاربری">
        <input type="password" name="password" placeholder="رمز عبور">
        <button type="submit">ورود</button>
      </form>
    </div>

    <div class="card">
      <h3>ورود معلم</h3>
      <form action="teacher/login.php" method="post">
        <input type="text" name="username" placeholder="نام کاربری">
        <input type="password" name="password" placeholder="رمز عبور">
        <button type="submit">ورود</button>
      </form>
    </div>

    <div class="card">
      <h3>ورود دانش‌آموز</h3>
      <form action="student/login.php" method="post">
        <input type="text" name="username" placeholder="نام کاربری" required>
        <input type="password" name="code" placeholder="کد ملی (رمز عبور)" required>
        <button type="submit">ورود</button>
    </form>
  </div>
  </div>

</body>
</html>
