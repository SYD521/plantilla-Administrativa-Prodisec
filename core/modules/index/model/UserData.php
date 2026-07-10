<?php
class UserData
{
    public static function getLogin($cedula, $upass)
    {
        try {
            $sql = "SELECT * FROM personas p, usuarios u
                       WHERE p.cedula=u.persona_cedula
                       AND u.persona_cedula=:pcedula LIMIT 1";
            $conexion = Database::getCon();
            $stmt = $conexion->prepare($sql);
            $stmt->bindparam(":pcedula", $cedula);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $userRow = $stmt->fetch(PDO::FETCH_ASSOC);
                if (password_verify($upass, $userRow['upassword'])) {
                    if ($userRow['activo'] == 1) {


                        $sql_roles = "SELECT idrol 
                                            FROM usuario_roles 
                                            WHERE persona_cedula = :pcedula";

                        $stmt_roles = $conexion->prepare($sql_roles);
                        $stmt_roles->execute([':pcedula' => $cedula]);

                        $lista_de_ids_roles = $stmt_roles->fetchAll(PDO::FETCH_COLUMN, 0);

                        // --- PASO 3: Guardar en la Sesión ---

                        // Aquí está lo que pediste: un array de IDs
                        $_SESSION['roles'] = $lista_de_ids_roles; // Ej: [1, 4, 6]
                        $_SESSION['user_idrol'] = $_SESSION['roles'][0] ?? null;
                        $_SESSION['user_cedula'] = $userRow['persona_cedula'];
                        $_SESSION['user_apenom'] = $userRow['apellidos'] . ' ' . $userRow['nombres'];
                        $_SESSION['user_foto'] = $userRow['foto'];

                        $_SESSION['user_error'] = null;
                        $_SESSION['last_time'] = time();

                        //******************* Cargar perfil ***************

                        $sql = "SELECT * FROM roles WHERE idrol=:pidrol";
                        $conexion = Database::getCon();
                        $stmt = $conexion->prepare($sql);
                        $stmt->bindparam(":pidrol", $_SESSION['user_idrol']);
                        $stmt->execute();
                        $row = $stmt->fetch(PDO::FETCH_ASSOC);
                        $_SESSION['user_rol'] = $row['rol_nombre'];

                        //******* actualiza acceso al sistema *******

                        $sql = "UPDATE usuarios SET ultimo_acceso=CURRENT_TIMESTAMP
                                WHERE persona_cedula=:pcedula";
                        $conexion = Database::getCon();
                        $stmt = $conexion->prepare($sql);
                        $stmt->bindparam(":pcedula", $_SESSION['user_cedula']);
                        $stmt->execute();



                        //******************* AUXILIARES ************************************
 
                        $_SESSION['mensaje'] = "";



                        return true;
                    } else {
                        $_SESSION['user_error'] = "Estimado usuario, usted NO tiene autorización para utilizar el sistema, consulte al Administrador";
                        return false;
                    }
                } else {
                    $_SESSION['user_error'] = "Usuario y/o Contraseña incorrectas..!!!";
                    return false;
                }
            } else {
                $_SESSION['user_error'] = "Usuario y/o Contraseña incorrectas..!!!";
                return false;
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }




    public static function verificaSession()
    {

        if (isset($_SESSION['user_idrol']) && $_SESSION['user_idrol'] != null) {
            if ((time() - $_SESSION['last_time']) < 1800) {
                $_SESSION['last_time'] = time();
            } else
                Core::redir("./?view=logout");
        } else {
            Core::redir("./?view=logout");
        }
    }

    public static function getAll()
    {
        try {
            $sql = "SELECT 
                        p.cedula,
                        p.apellidos,
                        p.nombres,
                        p.email,
                        p.foto,
                        u.persona_cedula as username,
                        u.activo,
                        u.ultimo_acceso,
                        r.rol_nombre
                    FROM personas p
                    JOIN usuarios u ON p.cedula = u.persona_cedula
                    LEFT JOIN usuario_roles ur ON p.cedula = ur.persona_cedula
                    LEFT JOIN roles r ON ur.idrol = r.idrol
                    ORDER BY p.apellidos, p.nombres";
            $conexion = Database::getCon();
            $stmt = $conexion->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            echo $e->getMessage();
            return [];
        }
    }

    public static function getById($cedula)
    {
        try {
            $sql = "SELECT 
                        p.cedula,
                        p.apellidos,
                        p.nombres,
                        p.email,
                        p.foto,
                        u.activo
                    FROM personas p
                    JOIN usuarios u ON p.cedula = u.persona_cedula
                    WHERE p.cedula = :cedula";
            $conexion = Database::getCon();
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':cedula' => $cedula]);
            return $stmt->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public static function update($user)
    {
        try {
            $sql = "UPDATE personas 
                    SET apellidos = :apellidos, nombres = :nombres, email = :email 
                    WHERE cedula = :cedula";
            $conexion = Database::getCon();
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':apellidos', $user['apellidos']);
            $stmt->bindParam(':nombres', $user['nombres']);
            $stmt->bindParam(':email', $user['email']);
            $stmt->bindParam(':cedula', $user['cedula']);
            $stmt->execute();
            // Podríamos añadir una actualización a la tabla usuarios si fuera necesario
            return true;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public static function deactivate($cedula)
    {
        try {
            $sql = "UPDATE usuarios SET activo = 0 WHERE persona_cedula = :cedula";
            $conexion = Database::getCon();
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':cedula' => $cedula]);
            return true;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public static function activate($cedula)
    {
        try {
            $sql = "UPDATE usuarios SET activo = 1 WHERE persona_cedula = :cedula";
            $conexion = Database::getCon();
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':cedula' => $cedula]);
            return true;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public static function add($userData, $photo)
    {
        $conexion = Database::getCon();
        $conexion->beginTransaction();
        try {
            // 1. Manejar la subida de la foto
            $photoName = null;
            if (isset($photo) && $photo['error'] == UPLOAD_ERR_OK) {
                $uploadDir = ROOT_PATH . 'uploads/fotos/';
                // Generar un nombre único para evitar sobreescrituras
                $photoName = uniqid('user_') . '_' . basename($photo['name']);
                $uploadFile = $uploadDir . $photoName;

                if (!move_uploaded_file($photo['tmp_name'], $uploadFile)) {
                    throw new Exception("Error al subir la fotografía.");
                }
            }

            // 2. Insertar en la tabla 'personas'
            $sql_persona = "INSERT INTO personas (cedula, nombres, apellidos, email, foto) 
                            VALUES (:cedula, :nombres, :apellidos, :email, :foto)";
            $stmt_persona = $conexion->prepare($sql_persona);
            $stmt_persona->execute([
                ':cedula' => $userData['cedula'],
                ':nombres' => $userData['nombres'],
                ':apellidos' => $userData['apellidos'],
                ':email' => $userData['email'],
                ':foto' => $photoName
            ]);

            // 3. Hashear la contraseña de forma segura
            $hashedPassword = password_hash($userData['password'], PASSWORD_DEFAULT);

            // 4. Insertar en la tabla 'usuarios'
            $sql_usuario = "INSERT INTO usuarios (persona_cedula, upassword, activo) 
                            VALUES (:persona_cedula, :upassword, 1)"; // Activo por defecto
            $stmt_usuario = $conexion->prepare($sql_usuario);
            $stmt_usuario->execute([
                ':persona_cedula' => $userData['cedula'],
                ':upassword' => $hashedPassword
            ]);

            // Si todo fue bien, confirmar la transacción
            $conexion->commit();
            return true;

        } catch (Exception $e) {
            // Si algo falla, revertir la transacción
            $conexion->rollBack();
            error_log("Error al agregar usuario: " . $e->getMessage());
            // Opcional: eliminar la foto si se subió pero la BDD falló
            if (isset($uploadFile) && file_exists($uploadFile)) {
                unlink($uploadFile);
            }
            return false;
        }
    }

    public static function redirect($url)
    {
        View::load("login");
    }


}