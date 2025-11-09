<?php

// Definición de la clase Formulario
class Formulario {
    // Atributos privados: solo accesibles dentro de la clase
    private $nombre; // Guarda el nombre ingresado por el usuario
    private $edad;   // Guarda la edad ingresada
    private $correo; // Guarda el correo electrónico ingresado

    // Constructor: se ejecuta al crear una instancia de la clase
    // Recibe tres parámetros: $nombre, $edad, $correo
    public function __construct($nombre, $edad, $correo) {
        $this->nombre = $nombre; // Asigna el valor del parámetro $nombre al atributo $nombre
        $this->edad = $edad;     // Asigna $edad al atributo $edad
        $this->correo = $correo; // Asigna $correo al atributo $correo
    }

    // Método para validar si hay campos vacíos
    public function validarDatos() {
        $error = ""; // Variable que almacenará el mensaje de error si hay campos vacíos

        // Usamos switch(true) para evaluar múltiples condiciones booleanas
        switch (true) {
            case (empty($this->correo) && empty($this->edad) && empty($this->nombre)):
                // Si los tres campos están vacíos
                $error = "Todos los campos están vacíos.<br>";
                break;
            case (empty($this->nombre)):
                // Si solo el nombre está vacío
                $error = "El campo <strong>nombre</strong> está vacío.<br>";
                break;
            case (empty($this->edad)):
                // Si solo la edad está vacía
                $error = "El campo <strong>edad</strong> está vacío.<br>";
                break;
            case (empty($this->correo)):
                // Si solo el correo está vacío
                $error = "El campo <strong>correo</strong> está vacío.<br>";
                break;
        }

        return $error; // Devuelve el mensaje de error o cadena vacía si no hay errores
    }

    // Método para clasificar la edad en categorías
    public function clasificarEdad() {
        // Guardamos la edad del usuario en una variable local $edad
        // Esto solo sirve para que sea más fácil de usar dentro del método, no cambia nada fuera
        $edad = $this->edad; 
        switch (true) {
            case ($edad >= 1 && $edad < 12):
                return "Niño."; // Retorna "Niño" si la edad está entre 1 y 11
            case ($edad >= 12 && $edad < 18):
                return "Joven."; // Retorna "Joven" si la edad está entre 12 y 17
            case ($edad >= 18 && $edad < 60):
                return "Adulto."; // Retorna "Adulto" si la edad está entre 18 y 59
            case ($edad >= 60 && $edad < 110):
                return "Adulto mayor."; // Retorna "Adulto mayor" si la edad está entre 60 y 109
            default:
                return "Edad no válida."; // Retorna advertencia si la edad es negativa o muy alta
        }
    }

    // Método para generar las alertas HTML con la información del formulario
    public function mostrarInformacion() {
        $alertas = ""; // Inicializamos variable que guardará todo el HTML de alertas

        // Validamos los datos usando el método validarDatos
        // Llamamos al método validarDatos para revisar si hay errores en los campos
        $error = $this->validarDatos();

        if ($error != "") {
            // Si hay errores, mostramos alerta de tipo "danger"
            $alertas .= "<div class='alert alert-danger'>{$error}</div>";
        } else {
            // Si no hay errores, mostramos los datos ingresados en una alerta "success"
            $alertas .= "<div class='alert alert-success'>";
            $alertas .= "<strong>Tu nombre es:</strong> " . htmlspecialchars($this->nombre) . "<br>"; // htmlspecialchars previene inyección de HTML
            $alertas .= "<strong>Tu edad es:</strong> " . htmlspecialchars($this->edad) . "<br>";
            $alertas .= "<strong>Tu correo electrónico es:</strong> " . htmlspecialchars($this->correo) . "<br>";
            $alertas .= "</div>";

            // Obtenemos la clasificación de edad usando el método clasificarEdad
            $clasificacion = $this->clasificarEdad();

            if ($clasificacion != "Edad no válida.") {
                // Si la edad es válida, mostramos alerta informativa
                $alertas .= "<div class='alert alert-info'>";
                $alertas .= "<strong>Tu edad dice que eres un:</strong> " . $clasificacion;
                $alertas .= "</div>";
            } else {
                // Si la edad no es válida, mostramos alerta de advertencia
                $alertas .= "<div class='alert alert-warning'>";
                $alertas .= "<strong>Advertencia:</strong> " . $clasificacion;
                $alertas .= "</div>";
            }
        }

        return $alertas; // Devuelve todo el HTML generado
    }
}


// ===== PROCESO DEL FORMULARIO =====
// Verificamos si el formulario fue enviado usando POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtenemos los valores enviados del formulario usando $_POST
    // Si no existe la variable, usamos cadena vacía (operador null coalescing ??)
    $nombre = $_POST['nombre'] ?? '';
    $edad = $_POST['edad'] ?? '';
    $correo = $_POST['correo'] ?? '';

    // Creamos una instancia de la clase Formulario, pasando los datos recibidos
    $formulario = new Formulario($nombre, $edad, $correo);

    // Llamamos al método mostrarInformacion para generar el HTML de resultados
    $resultado = $formulario->mostrarInformacion();
}

?>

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
