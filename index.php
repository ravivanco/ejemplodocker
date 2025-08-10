<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }
        .form-label {
            font-weight: 600;
        }
        .btn {
            border-radius: 20px;
        }
        table th, table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
<div class="container mt-5">

    <div class="card p-4 mb-4">
        <h2 class="text-center mb-4 text-primary">
            <?= isset($_GET['editar']) ? 'Editar Cliente' : 'Registrar Cliente' ?>
        </h2>

        <?php
        $serverName = "DESKTOP-16HJQFH";
        $connectionInfo = [
            "Database" => "ExamenF2P",
            "UID" => "sa",
            "PWD" => "12345678",
            "CharacterSet" => "UTF-8"
        ];

        $conn = sqlsrv_connect($serverName, $connectionInfo);
        if ($conn === false) die(print_r(sqlsrv_errors(), true));

        // Insertar nuevo cliente
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'crear') {
            $sql = "INSERT INTO Clientes (Nombre, Cedula, Apellido, Edad, CorreoElectronico, Telefono, Ciudad) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $params = [$_POST['nombre'], $_POST['cedula'], $_POST['apellido'], $_POST['edad'], $_POST['correo'], $_POST['telefono'], $_POST['ciudad']];
            $stmt = sqlsrv_query($conn, $sql, $params);
            if ($stmt === false) die(print_r(sqlsrv_errors(), true));
            echo '<div class="alert alert-success">Cliente registrado correctamente.</div>';
        }

        // Actualizar cliente
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'editar') {
            $sql = "UPDATE Clientes SET Nombre=?, Cedula=?, Apellido=?, Edad=?, CorreoElectronico=?, Telefono=?, Ciudad=? WHERE IDCliente=?";
            $params = [$_POST['nombre'], $_POST['cedula'], $_POST['apellido'], $_POST['edad'], $_POST['correo'], $_POST['telefono'], $_POST['ciudad'], $_POST['id']];
            $stmt = sqlsrv_query($conn, $sql, $params);
            if ($stmt === false) die(print_r(sqlsrv_errors(), true));
            echo '<div class="alert alert-warning">Cliente actualizado correctamente.</div>';
            echo "<script>location.href='crud.php';</script>";
        }

        // Eliminar cliente
        if (isset($_GET['eliminar'])) {
            $stmt = sqlsrv_query($conn, "DELETE FROM Clientes WHERE IDCliente = ?", [$_GET['eliminar']]);
            echo '<div class="alert alert-danger">Cliente eliminado.</div>';
            echo "<script>location.href='crud.php';</script>";
        }

        // Obtener datos para edición
        if (isset($_GET['editar'])) {
            $stmt = sqlsrv_query($conn, "SELECT * FROM Clientes WHERE IDCliente = ?", [$_GET['editar']]);
            $cliente = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        }
        ?>

        <!-- Formulario -->
        <form method="post" class="row g-3">
            <input type="hidden" name="accion" value="<?= isset($cliente) ? 'editar' : 'crear' ?>">
            <?php if (isset($cliente)): ?>
                <input type="hidden" name="id" value="<?= $cliente['IDCliente'] ?>">
            <?php endif; ?>

            <div class="col-md-6">
                <label class="form-label">Nombres</label>
                <input type="text" class="form-control" name="nombre" required value="<?= $cliente['Nombre'] ?? '' ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Apellidos</label>
                <input type="text" class="form-control" name="apellido" required value="<?= $cliente['Apellido'] ?? '' ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Cédula</label>
                <input type="text" class="form-control" name="cedula" required value="<?= $cliente['Cedula'] ?? '' ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Edad</label>
                <input type="number" class="form-control" name="edad" required value="<?= $cliente['Edad'] ?? '' ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control" name="correo" required value="<?= $cliente['CorreoElectronico'] ?? '' ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input type="text" class="form-control" name="telefono" required value="<?= $cliente['Telefono'] ?? '' ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Ciudad</label>
                <input type="text" class="form-control" name="ciudad" required value="<?= $cliente['Ciudad'] ?? '' ?>">
            </div>

            <div class="col-12 text-center mt-3">
                <button class="btn btn-<?= isset($cliente) ? 'warning' : 'primary' ?> px-4" type="submit">
                    <i class="bi bi-<?= isset($cliente) ? 'arrow-repeat' : 'person-plus-fill' ?>"></i>
                    <?= isset($cliente) ? 'Actualizar' : 'Registrar' ?>
                </button>
            </div>
        </form>
    </div>

    <!-- Tabla de clientes -->
    <div class="card p-4">
        <h3 class="text-center mb-4 text-dark">Clientes Registrados</h3>
        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th><th>Nombre</th><th>Apellido</th><th>Cédula</th><th>Edad</th><th>Correo</th><th>Teléfono</th><th>Ciudad</th><th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = sqlsrv_query($conn, "SELECT * FROM Clientes");
                while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                    echo "<tr>
                            <td>{$row['IDCliente']}</td>
                            <td>{$row['Nombre']}</td>
                            <td>{$row['Apellido']}</td>
                            <td>{$row['Cedula']}</td>
                            <td>{$row['Edad']}</td>
                            <td>{$row['CorreoElectronico']}</td>
                            <td>{$row['Telefono']}</td>
                            <td>{$row['Ciudad']}</td>
                            <td>
                                <a href='?editar={$row['IDCliente']}' class='btn btn-sm btn-outline-warning me-1'><i class='bi bi-pencil-square'></i></a>
                                <a href='?eliminar={$row['IDCliente']}' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"¿Eliminar este cliente?\")'><i class='bi bi-trash-fill'></i></a>
                            </td>
                        </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>