<?php 

// ===== PROCESO DEL FORMULARIO =====
// Verificamos si el formulario fue enviado usando POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtenemos los valores enviados del formulario usando $_POST
    // Si no existe la variable, usamos cadena vacía (operador null)
    $nombre = $_POST['nombre'] ?? '';
    $edad = $_POST['edad'] ?? '';
    $correo = $_POST['correo'] ?? '';

    // Creamos una instancia de la clase Formulario, pasando los datos recibidos
    $formulario = new Formulario($nombre, $edad, $correo);

    // Llamamos al método mostrarInformacion para generar el HTML de resultados
    $resultado = $formulario->mostrarInformacion();
}