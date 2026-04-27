<?php
// Estudiante: Manuel de Jesús Hurtado Peinado
require_once 'autoload.php';
use CONTROLLERS\ProductoController;

$controller = new ProductoController();

// Capturar el término de búsqueda
$terminoBusqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

// Lógica de visualización
if ($terminoBusqueda !== '') {
    $productos = $controller->buscar($terminoBusqueda);
} else {
    $productos = $controller->listar();
}
?>

<form method="GET" action="" class="row g-2 mb-3">
    <input type="text" name="buscar" value="<?php echo htmlspecialchars($terminoBusqueda); ?>" placeholder="Buscar por nombre o descripción">
    <button type="submit" class="btn btn-primary">Buscar</button>
    <?php if ($terminoBusqueda !== ''): ?>
        <a href="index.php" class="btn btn-secondary">Mostrar todos</a>
    <?php endif; ?>
</form>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($productos as $producto): ?>
            <tr>
                <td><?php echo $producto['id']; ?></td>
                <td><?php echo $producto['nombre']; ?></td>
                <td>
                    <a href="index.php?editar=<?php echo $producto['id']; ?>">Editar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>