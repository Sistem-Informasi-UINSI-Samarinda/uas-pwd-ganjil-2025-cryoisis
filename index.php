<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>myJurnal</title>
    <link rel="stylesheet" href="aset/tampilan/dashboard.css">
</head>
<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #333;
    }

    .container {
        text-align: center;
        padding: 40px;
        max-width: 600px;
    }

    h1 {
        font-size: 4rem;
        margin-bottom: 10px;
        color: #2c3e50;
    }

    .subtitle {
        font-size: 1.4rem;
        margin-bottom: 50px;
        color: #555;
        font-weight: 300;
    }

    .btn-primary {
        display: inline-block;
        padding: 16px 40px;
        font-size: 1.3rem;
        background-color: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 50px;
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #2980b9;
        transform: translateY(-3px);
        box-shadow: 0 12px 20px rgba(0,0,0,0.15);
    }

    .footer {
        margin-top: 100px;
        color: #777;
    }
</style>
<body>
    <div class="container">
        <h1>myJurnal</h1>
        <p class="subtitle">Catat hidup berharga Anda, satu momen pada satu waktu.</p>
        
        <div class="button-wrapper">
            <a href="halaman/user/desember2025(1).php" class="btn-primary">
                Buka Planner Saya
            </a>
        </div>
        
        <footer class="footer">
            <small>made by zikry</small>
        </footer>
    </div>
</body>
</html>