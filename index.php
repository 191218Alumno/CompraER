<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Compras</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; }
        .container { width: 80%; margin: 20px auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0px 2px 8px rgba(0,0,0,0.2); }
        h2 { text-align: center; }
        form { display: flex; gap: 15px; justify-content: center; margin-bottom: 20px; }
        select, button { padding: 8px; border-radius: 5px; border: 1px solid #ccc; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background: #007BFF; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
    </style>
</head>
<body>
<div class="container">
    <h2>Registro de Compras</h2>
    <form method="POST" action="">
        <select name="cliente" required>
            <option value="">Seleccione un cliente</option>
            <?php
            $clientes = $conn->query("SELECT dni, nombre FROM cliente");
            while($c = $clientes->fetch_assoc()) {
                echo "<option value='{$c['dni']}'>{$c['nombre']}</option>";
            }
            ?>
        </select>
        <select name="producto" required>
            <option value="">Seleccione un producto</option>
            <?php
            $productos = $conn->query("SELECT p.codigo, p.nombre, pr.nombre AS proovedor 
                                       FROM producto p 
                                       JOIN proovedor pr ON p.nif_proovedor = pr.nif");
            while($p = $productos->fetch_assoc()) {
                echo "<option value='{$p['codigo']}'>{$p['nombre']} (Proovedor: {$p['proovedor']})</option>";
            }
            ?>
        </select>
        <button type="submit" name="registrar">Registrar Compra</button>
    </form>

    <?php
    if(isset($_POST['registrar'])) {
        $cliente = $_POST['cliente'];
        $producto = $_POST['producto'];
        $sql = "INSERT INTO compras (dni_cliente, codigo_producto) VALUES ('$cliente', '$producto')";
        if($conn->query($sql)) {
            echo "<p style='color:green; text-align:center;'>Compra registrada correctamente.</p>";
        } else {
            echo "<p style='color:red; text-align:center;'>Error: " . $conn->error . "</p>";
        }
    }
    ?>

    <h3>Compras Registradas</h3>
    <table>
        <tr>
            <th>Cliente</th>
            <th>Producto</th>
            <th>Proveedor</th>
            <th>Precio</th>
        </tr>
        <?php
        $compras = $conn->query("SELECT c.nombre AS cliente, p.nombre AS producto, pr.nombre AS proovedor, p.precio 
                                 FROM compras co
                                 JOIN cliente c ON co.dni_cliente = c.dni
                                 JOIN producto p ON co.codigo_producto = p.codigo
                                 JOIN proovedor pr ON p.nif_proovedor = pr.nif");
        while($row = $compras->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['cliente']}</td>
                    <td>{$row['producto']}</td>
                    <td>{$row['proovedor']}</td>
                    <td>\${$row['precio']}</td>
                  </tr>";
        }
        ?>
    </table>
</div>
</body>
</html>
