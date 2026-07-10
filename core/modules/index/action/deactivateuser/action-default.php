<?php

if (isset($_GET['id'])) {
    UserData::deactivate($_GET['id']);
}

Core::redir("./?view=administracion/usuarios");