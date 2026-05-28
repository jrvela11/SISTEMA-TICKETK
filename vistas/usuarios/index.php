<div id="layoutSidenav_content">
    <main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Gestión de Usuarios</h1>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-users me-1"></i>
                    Lista de Usuarios Registrados
                </div>
                <a class="btn btn-primary btn-sm" href="?c=usuario&a=FrmInsertar">
                    <i class="fas fa-plus-circle"></i> Nuevo Usuario
                </a>
            </div>
            
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-12 d-flex justify-content-end">
                        <div class="me-3 mt-1 fw-bold">Filtrar por:</div>
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="?c=usuario&filtro=activos" class="btn btn-outline-success <?= (!isset($_GET['filtro']) || $_GET['filtro'] == 'activos') ? 'active' : '' ?>">
                                <i class="fas fa-check-circle"></i> Activos
                            </a>
                            <a href="?c=usuario&filtro=inactivos" class="btn btn-outline-danger <?= (isset($_GET['filtro']) && $_GET['filtro'] == 'inactivos') ? 'active' : '' ?>">
                                <i class="fas fa-times-circle"></i> Inactivos
                            </a>
                        </div>
                    </div>
                </div>

                <table id="datatablesSimple">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Usuario</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $filtro = $_GET['filtro'] ?? 'activos';
                        $listaUsuarios = ($filtro == 'inactivos') 
                            ? $this->modelo->ListarInactivos() 
                            : $this->modelo->Listar();
                        
                        foreach($listaUsuarios as $r): 
                        ?>
                        <tr>
                            <td><?= $r->id ?></td>
                            <td><?= htmlspecialchars($r->nombre_completo) ?></td>
                            <td><?= htmlspecialchars($r->usuario) ?></td>
                            <td><?= htmlspecialchars($r->nombre_rol) ?></td>
                            <td>
                                <?php if ($r->activo == 1): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($r->activo == 1): ?>
                                    <a href="?c=usuario&a=FrmInsertar&id=<?= $r->id ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?c=usuario&a=Eliminar&id=<?= $r->id ?>" 
                                        class="btn btn-danger btn-sm" 
                                        onclick="return confirm('¿Desactivar a <?= htmlspecialchars($r->nombre_completo) ?>?');">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="?c=usuario&a=Reactivar&id=<?= $r->id ?>" 
                                        class="btn btn-success btn-sm" 
                                        onclick="return confirm('¿Reactivar a <?= htmlspecialchars($r->nombre_completo) ?>?');">
                                        <i class="fas fa-check-circle"></i> Reactivar
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>
</div>