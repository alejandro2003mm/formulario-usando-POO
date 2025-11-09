<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario (POO)</title>
    <link rel="stylesheet" href="../css/bootstrap-v5.3.3.css">
    <link rel="stylesheet" href="../css/formulariopoo.css">
</head>

<body>
    <div class="container">
        <div class="form-container">
            <h1 class="text-center mb-4 text-primary">Registro de Usuario (POO)</h1>

            <!-- Formulario que envía datos a sí mismo (PHP_SELF) usando POST -->
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                <div class="mb-3">
                    <label class="form-label">Ingrese su nombre:</label>
                    <input name="nombre" type="text" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Ingrese su edad:</label>
                    <input name="edad" type="number" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Ingrese su correo electrónico:</label>
                    <input name="correo" type="email" class="form-control">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Mostrar datos</button>
                </div>
            </form>

            <hr class="my-4">

            <h4 class="text-secondary">Datos ingresados:</h4>
            <div class="mt-3">
                <?php
                // Si $resultado existe, mostramos el HTML generado por mostrarInformacion
                if (isset($resultado)) {
                    echo $resultado; // Aquí se imprimen las alertas (errores o datos)
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>