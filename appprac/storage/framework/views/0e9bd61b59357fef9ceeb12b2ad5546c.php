<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $__env->yieldContent('title'); ?></title>

    <!-- CDN de Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        header {
            background-color: #4d3c58;
            color: white;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        header i {
            font-size: 24px;
        }

        header h1 {
            margin: 0;
            font-size: 22px;
        }
    </style>
</head>
<body>

<header>
    <img src="<?php echo e(asset('images/icono.png')); ?>" alt="Logo" width="100">
    <h1>Angel Santiago Figueroa Romero</h1>
</header>
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/"></a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#">Elemento 1</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Elemento 2</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Elemento 3</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main style="padding:20px;">
    <?php echo $__env->yieldContent('content'); ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<footer class="bg-dark text-white text-center py-3 mt-4">
    <div class="container">
        <p class="mb-0">
            © 2026 Angel Santiago Figueroa Romero
        </p>
    </div>
</footer>

</body>
</html><?php /**PATH C:\Users\UES UAM\laravel\appprac\resources\views/layouts/app.blade.php ENDPATH**/ ?>