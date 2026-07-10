<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cedula']) && isset($_POST['nombres']) && isset($_POST['apellidos']) && isset($_POST['email'])) {
        
        $userData = [
            'cedula' => $_POST['cedula'],
            'nombres' => $_POST['nombres'],
            'apellidos' => $_POST['apellidos'],
            'email' => $_POST['email']
        ];

        UserData::update($userData);
    }
}

Core::redir("./?view=administracion/usuarios");
