<?php
require_once "../includes/validar_admin.php";
require_once "../config/db.php";

$query = $db->query("SELECT id, nombre_completo, email FROM usuarios");
$usuarios = $query->fetchAll(PDO::FETCH_ASSOC);

$path_prefix = '../';
include '../includes/header.php';
?>

<div class="contenedor mt-20" style="padding-bottom: 40px;">
    <div class="tarjeta-formulario" style="max-width: 1000px; margin: 0 auto;">
        <h1 class="titulo-formulario">Administración de la Manada</h1>
        
        <div style="text-align: right; margin-bottom: 20px;">
            <a href="usuario-agregar.php" class="boton-formulario" style="display: inline-block; width: auto; padding: 10px 20px; text-decoration: none;">
                <i class="fas fa-user-plus"></i> Agregar Miembro
            </a>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--morado-principal);">
                        <th style="padding: 12px; color: var(--morado-principal);">ID</th>
                        <th style="padding: 12px; color: var(--morado-principal);">Nombre</th>
                        <th style="padding: 12px; color: var(--morado-principal);">Email</th>
                        <th style="padding: 12px; text-align: center; color: var(--morado-principal);">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                    <tr style="border-bottom: 1px solid var(--borde);">
                        <td style="padding: 12px;"><?= $u['id'] ?></td>
                        <td style="padding: 12px;"><?= htmlspecialchars($u['nombre_completo']) ?></td>
                        <td style="padding: 12px;"><?= htmlspecialchars($u['email']) ?></td>
                        <td style="padding: 12px; text-align: center;">
                            <a href="usuario-editar.php?id=<?= $u['id'] ?>" title="Editar" style="color: var(--morado-principal); margin-right: 15px; font-size: 1.1rem;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="usuario-eliminar.php?id=<?= $u['id'] ?>" 
                               title="Eliminar"
                               onclick="return confirm('¿Estás seguro de que deseas eliminar a este miembro de la manada?')"
                               style="color: var(--rojo-error); font-size: 1.1rem;">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if(empty($usuarios)): ?>
            <p class="texto-centro mt-20">No hay usuarios registrados en la manada.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>