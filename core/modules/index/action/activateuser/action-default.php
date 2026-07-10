<?php

if (isset($_GET['id'])) {
    UserData::activate($_GET['id']);
}

Core::redir("./?view=administracion/usuarios");