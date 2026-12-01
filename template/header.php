
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Aplikasi Modular PHP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f6f9;
        }

        header {
            background-color: #263b50;
            color: white;
            padding: 20px;
        }

        .layout {
            display: flex;
            min-height: 80vh;
        }

        nav {
            width: 200px;
            background-color: #34495e;
            padding: 20px;
        }

        nav a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
        }

        nav a:hover {
            background-color: #526b83;
        }

        main {
            flex: 1;
            padding: 25px;
        }

        footer {
            background-color: #263b50;
            color: white;
            padding: 15px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background-color: #dce6f1;
        }

        input, textarea {
            padding: 10px;
            width: 100%;
            box-sizing: border-box;
            margin: 5px 0 15px;
        }

        .btn {
            background-color: #2874a6;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            display: inline-block;
        }

        .pesan {
            background-color: #d5f5e3;
            padding: 10px;
        }
    </style>
</head>

<body>

<header>
    <h1>Aplikasi Modular PHP</h1>
    <p>Praktikum 10 - PHP OOP dan Framework Modular</p>
</header>

<div class="layout">

    <?php include __DIR__ . "/sidebar.php"; ?>

    <main>
