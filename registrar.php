<?php
$serverName = "DESKTOP-16HJQFH"; // Cambia si tu servidor tiene otro nombre
$connectionInfo = [
    "Database" => "ExamenF2P",
    "UID" => "sa",
    "PWD" => "12345678",
    "CharacterSet" => "UTF-8"
];

$conn = sqlsrv_connect($serverName, $connectionInfo);
if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}

// === CREAR ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'crear') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $cedula = $_POST['cedula'];
    $edad = $_POST['edad'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $ciudad = $_POST['ciudad'];

    $sql = "INSERT INTO Clientes (Nombre, Cedula, Apellido, Edad, CorreoElectronico, Telefono, Ciudad)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $params = [$nombre, $cedula, $apellido, $edad, $correo, $telefono, $ciudad];

    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    echo "Cliente registrado correctamente.<br>";
}

// === ACTUALIZAR ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] === 'editar') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $cedula = $_POST['cedula'];
    $edad = $_POST['edad'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $ciudad = $_POST['ciudad'];

    $sql = "UPDATE Clientes SET Nombre=?, Cedula=?, Apellido=?, Edad=?, CorreoElectronico=?, Telefono=?, Ciudad=?
            WHERE IDCliente=?";
    $params = [$nombre, $cedula, $apellido, $edad, $correo, $telefono, $ciudad, $id];

    $stmt = sqlsrv_query($conn, $sql, $params);
    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    echo " Cliente actualizado correctamente.<br>";
    echo "<script>location.href='crud.php';</script>";
}

// === ELIMINAR ===
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $sql = "DELETE FROM Clientes WHERE IDCliente = ?";
    $stmt = sqlsrv_query($conn, $sql, [$id]);
    if ($stmt === false) {
        die(print_r(sqlsrv_errors(), true));
    }
    echo "Cliente eliminado.<br>";
    echo "<script>location.href='crud.php';</script>";
}

// === FORMULARIO CREAR/EDITAR ===
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];
    $sql = "SELECT * FROM Clientes WHERE IDCliente = ?";
    $stmt = sqlsrv_query($conn, $sql, [$id]);
    $cliente = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    ?>
    <h2>Editar Cliente</h2>
    <form method="post">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= $cliente['IDCliente'] ?>">
        <input type="text" name="nombre" value="<?= $cliente['Nombre'] ?>" required>
        <input type="text" name="apellido" value="<?= $cliente['Apellido'] ?>" required>
        <input type="text" name="cedula" value="<?= $cliente['Cedula'] ?>" required>
        <input type="number" name="edad" value="<?= $cliente['Edad'] ?>" required>
        <input type="email" name="correo" value="<?= $cliente['CorreoElectronico'] ?>" required>
        <input type="text" name="telefono" value="<?= $cliente['Telefono'] ?>" required>
        <input type="text" name="ciudad" value="<?= $cliente['Ciudad'] ?>" required>
        <button type="submit">Actualizar</button>
    </form>
    <?php
} else {
    ?>
    <h2>Registrar Nuevo Cliente</h2>
    <form method="post">
        <input type="hidden" name="accion" value="crear">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="apellido" placeholder="Apellido" required>
        <input type="text" name="cedula" placeholder="Cédula" required>
        <input type="number" name="edad" placeholder="Edad" required>
        <input type="email" name="correo" placeholder="Correo Electrónico" required>
        <input type="text" name="telefono" placeholder="Teléfono" required>
        <input type="text" name="ciudad" placeholder="Ciudad" required>
        <button type="submit">Guardar</button>
    </form>
    <?php
}

// === LEER ===
echo "<h2>Lista de Clientes</h2>";
$sql = "SELECT * FROM Clientes";
$stmt = sqlsrv_query($conn, $sql);
echo "<table border='1'>
<tr>
    <th>ID</th><th>Nombre</th><th>Apellido</th><th>Cédula</th><th>Edad</th><th>Correo</th><th>Teléfono</th><th>Ciudad</th><th>Acciones</th>
</tr>";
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
            <a href='?editar={$row['IDCliente']}'>✏️</a> 
            <a href='?eliminar={$row['IDCliente']}'>🗑️</a>
        </td>
    </tr>";
}
echo "</table>";

sqlsrv_close($conn);
?>
