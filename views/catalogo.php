<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- CSS propio -->
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<!-- HEADER -->
<header class="bg-dark text-white py-3 mb-4">
    <div class="container d-flex align-items-center justify-content-between">

        <!-- Logo izquierda -->
        <div>
            <img src="img/logo1.webp" class="logo">
        </div>

        <!-- Título -->
        <div class="text-center flex-grow-1">
            <h1 class="m-0">Catálogo de Productos</h1>
        </div>

        <!-- Logo derecha -->
        <div>
            <img src="img/logo2.webp" class="logo">
        </div>

    </div>
</header>

<!-- CONTENIDO -->
<main class="container">
    <div class="row g-4">

        <?php foreach ($productos as $producto): ?>

            <div class="col-md-3 col-sm-6">
                <div class="card h-100 shadow">

                    <!-- Imagen -->
                    <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" 
                         class="card-img-top producto-img" 
                         alt="<?php echo htmlspecialchars($producto['nombre']); ?>">

                    <!-- Info -->
                    <div class="card-body d-flex flex-column text-center">

                        <h5 class="card-title">
                            <?php echo htmlspecialchars($producto['nombre']); ?>
                        </h5>

                        <p class="card-text">
                            <?php echo htmlspecialchars($producto['descripcion']); ?>
                        </p>

                        <div class="mt-auto">
                            
                        <p class="precio">
                            $<?php echo number_format($producto['precio'], 2); ?>
                        </p>

                        <button class="btn btn-primary w-100">
                            Ver producto
                        </button>
                    </div>

                    </div>
                </div>
            </div>

        <?php endforeach; ?>

    </div>
</main>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    Tecnológico Nacional de México campus Pachuca - 
    Negocios electrónicos II - 
    Llanderal Arteaga Axel
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>