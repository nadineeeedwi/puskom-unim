<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> | PUSKOM UNIM</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #FFF7ED 0%, #FEF3C7 100%);
            min-height: 100vh;
        }

        .card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #F97316, #EA580C);
            border: none;
            padding: 1.75rem;
            text-align: center;
        }

        .card-header i {
            font-size: 2.5rem;
            color: white;
            margin-bottom: 0.5rem;
        }

        .card-header h4 {
            color: white;
            font-weight: 700;
            margin: 0;
        }

        .card-header small {
            color: rgba(255, 255, 255, 0.8);
        }

        .btn-primary {
            background-color: #F97316;
            border-color: #F97316;
            border-radius: 50px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background-color: #EA580C;
            border-color: #EA580C;
            transform: translateY(-1px);
        }

        .form-control {
            border-radius: 50px;
            border: 1px solid #e5e7eb;
            padding: 12px 20px;
        }

        .form-control:focus {
            border-color: #F97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
        }

        a {
            color: #F97316;
            font-weight: 500;
        }

        a:hover {
            color: #EA580C;
            text-decoration: none;
        }

        .alert {
            border-radius: 50px;
            border: none;
        }
    </style>
</head>

<body>