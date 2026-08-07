<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Information</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f8;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .intro {
            text-align: center;
            margin-bottom: 24px;
        }

        .intro h2 {
            margin: 0 0 6px 0;
            font-size: 26px;
            color: #1a1a1a;
        }

        .intro p {
            margin: 0;
            color: #555;
            font-size: 15px;
        }

        .developed-by {
            margin-top: 4px;
            font-size: 14px;
            color: #4f46e5;
            font-weight: 600;
        }

        .card {
            background: #ffffff;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            width: 400px;
        }

        h1 {
            margin-top: 0;
            margin-bottom: 24px;
            font-size: 22px;
            color: #1a1a1a;
            border-bottom: 2px solid #4f46e5;
            padding-bottom: 12px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .row:last-child {
            border-bottom: none;
        }

        .label {
            font-weight: 600;
            color: #555;
        }

        .value {
            color: #111;
        }
    </style>
</head>
<body>

    <div class="intro">
        <h2>Hello Laravel!</h2>
        <p>Welcome to Client-Server Technologies.</p>
        <p class="developed-by">Developed by: Ernest James R. De Leon</p>
    </div>

    <div class="card">
        <h1>Student Information</h1>

        <div class="row">
            <span class="label">Name</span>
            <span class="value">Ernest James R. De Leon</span>
        </div>

        <div class="row">
            <span class="label">Student No.</span>
            <span class="value">0124-0541</span>
        </div>

        <div class="row">
            <span class="label">Course</span>
            <span class="value">BSIT</span>
        </div>

        <div class="row">
            <span class="label">Section</span>
            <span class="value">BSIT 3C</span>
        </div>

        <div class="row">
            <span class="label">Subject</span>
            <span class="value">ITST 302 - Client-Server Technologies</span>
        </div>

        <div class="row">
            <span class="label">Date</span>
            <span class="value">{{ date('F j, Y') }}</span>
        </div>
    </div>

</body>
</html>