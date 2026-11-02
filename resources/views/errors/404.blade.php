<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        body {
            /* background: linear-gradient(135deg, #4f46e5, #7c3aed); */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-family: "Segoe UI", sans-serif;
        }

        .error-card {
            background: #fff;
            border-radius: 20px;
            padding: 50px 40px;
            max-width: 650px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 45px rgba(0, 0, 0, .2);
            animation: fadeIn .7s ease;
        }

        .error-number {
            font-size: 110px;
            font-weight: 800;
            /* color: #4f46e5; */
            line-height: 1;
        }

        .error-icon {
            font-size: 70px;
            color: #dc3545;
            margin-bottom: 20px;
            animation: float 2.5s ease-in-out infinite;
        }

        .btn-custom {
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
        }

        .btn-primary {
            /* background: #4f46e5; */
            border: none;
        }

        .btn-primary:hover {
            /* background: #4338ca; */
        }

        .illustration {
            font-size: 120px;
            color: rgba(79, 70, 229, .08);
            position: absolute;
            top: -30px;
            right: -20px;
            transform: rotate(-15deg);
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media(max-width:576px) {
            .error-number {
                font-size: 80px;
            }

            .error-card {
                margin: 20px;
                padding: 35px 25px;
            }

            .btn-custom {
                width: 100%;
            }
        }
    </style>

</head>

<body>

    <div class="error-card position-relative">

        <i class="fa-solid fa-circle-exclamation illustration"></i>

        <div class="error-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <div class="error-number">
            404
        </div>

        <h5 class="text-danger mt-3 mb-4">
            <i class="fa-solid fa-circle-exclamation me-2"></i> Please Give Correct Client Code!
        </h5>

    </div>

</body>

</html>
