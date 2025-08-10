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

// Crear cliente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'crear') {
    $sql = "INSERT INTO Clientes (Nombre, Cedula, Apellido, Edad, CorreoElectronico, Telefono, Ciudad)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $params = [
        $_POST['nombre'], $_POST['cedula'], $_POST['apellido'], $_POST['edad'],
        $_POST['correo'], $_POST['telefono'], $_POST['ciudad']
    ];
    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) die(print_r(sqlsrv_errors(), true));
    echo "<div class='alert alert-success'>Cliente registrado correctamente.</div>";
}

// Actualizar cliente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'editar') {
    $sql = "UPDATE Clientes SET Nombre=?, Cedula=?, Apellido=?, Edad=?, CorreoElectronico=?, Telefono=?, Ciudad=?
            WHERE IDCliente=?";
    $params = [
        $_POST['nombre'], $_POST['cedula'], $_POST['apellido'], $_POST['edad'],
        $_POST['correo'], $_POST['telefono'], $_POST['ciudad'], $_POST['id']
    ];
    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) die(print_r(sqlsrv_errors(), true));
    echo "<div class='alert alert-warning'>Cliente actualizado correctamente.</div>";
    echo "<script>location.href='crud.php';</script>";
}

// Eliminar cliente
if (isset($_GET['eliminar'])) {
    $stmt = sqlsrv_query($conn, "DELETE FROM Clientes WHERE IDCliente = ?", [$_GET['eliminar']]);
    echo "<div class='alert alert-danger'>Cliente eliminado correctamente.</div>";
    echo "<script>location.href='crud.php';</script>";
}

// Obtener cliente para editar
$cliente = null;
if (isset($_GET['editar'])) {
    $stmt = sqlsrv_query($conn, "SELECT * FROM Clientes WHERE IDCliente = ?", [$_GET['editar']]);
    $cliente = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
}
?>

<!-- HTML -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Clientes - ExamenF2P</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .btn {
            border-radius: 20px;
        }
        table th, table td {
            vertical-align: middle;
        }
        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="card p-4">
        <h2 class="text-center mb-4 text-primary"><?= $cliente ? 'Editar Cliente' : 'Registrar Cliente' ?></h2>

        <!-- Formulario -->
        <form method="post" class="row g-3">
            <input type="hidden" name="accion" value="<?= $cliente ? 'editar' : 'crear' ?>">
            <?php if ($cliente): ?>
                <input type="hidden" name="id" value="<?= $cliente['IDCliente'] ?>">
            <?php endif; ?>

            <div class="col-md-6">
                <label class="form-label">Nombre</label>
                <input type="text" class="form-control" name="nombre" value="<?= $cliente['Nombre'] ?? '' ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Apellido</label>
                <input type="text" class="form-control" name="apellido" value="<?= $cliente['Apellido'] ?? '' ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Cédula</label>
                <input type="text" class="form-control" name="cedula" value="<?= $cliente['Cedula'] ?? '' ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Edad</label>
                <input type="number" class="form-control" name="edad" value="<?= $cliente['Edad'] ?? '' ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control" name="correo" value="<?= $cliente['CorreoElectronico'] ?? '' ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Teléfono</label>
                <input type="text" class="form-control" name="telefono" value="<?= $cliente['Telefono'] ?? '' ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Ciudad</label>
                <input type="text" class="form-control" name="ciudad" value="<?= $cliente['Ciudad'] ?? '' ?>" required>
            </div>
            <div class="col-12 text-center mt-3">
                <button class="btn btn-<?= $cliente ? 'warning' : 'primary' ?> px-5" type="submit">
                    <i class="bi bi-<?= $cliente ? 'arrow-repeat' : 'person-plus-fill' ?>"></i>
                    <?= $cliente ? 'Actualizar' : 'Registrar' ?>
                </button>
            </div>
        </form>
    </div>

    <!-- Tabla -->
    <div class="card p-4 mt-5">
        <h3 class="text-center text-dark mb-4">Clientes Registrados</h3>
        <table class="table table-hover table-bordered text-center">
            <thead class="table-primary">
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
                        <a href='crud.php?editar={$row['IDCliente']}' class='btn btn-sm btn-outline-warning me-1'><i class='bi bi-pencil-square'></i></a>
                        <a href='crud.php?eliminar={$row['IDCliente']}' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"¿Eliminar este cliente?\")'><i class='bi bi-trash-fill'></i></a>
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
