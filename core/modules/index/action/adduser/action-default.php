<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar que los campos esenciales no estén vacíos
    if (isset($_POST['cedula'], $_POST['nombres'], $_POST['apellidos'], $_POST['email'], $_POST['password'])) {
        
        // Llamar al método add de UserData
        UserData::add($_POST, $_FILES['foto'] ?? null);

    } else {
        // Opcional: manejar el error si no llegan los datos esperados
    }
}

// Redirigir siempre a la lista de usuarios
Core::redir("./?view=administracion/usuarios");