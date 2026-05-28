<div id="layoutSidenav_content">
    <main>
    <div class="container-fluid px-4">
        <h1 class="mt-4"><?= $titulo ?> Usuario</h1>

        <?php if (isset($_SESSION['mensaje_exito'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?= $_SESSION['mensaje_exito'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['mensaje_exito']); ?>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-user-plus me-1"></i> Formulario de Usuario
            </div>
            <div class="card-body">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="index.php?c=usuario&a=Guardar" method="post" class="row g-3" id="formUsuario">
                    <input type="hidden" name="id" value="<?= $usuario->getId(); ?>">

                    <div class="col-md-6">
                        <label for="nombre_completo" class="form-label">Nombre Completo (*)</label>
                        <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" 
                               value="<?= htmlspecialchars($usuario->getNombre_completo()); ?>" 
                               pattern="[A-Za-záéíóúÁÉÍÓÚñÑ\s]{2,50}" required>
                        <div class="form-text">Solo letras y espacios, mínimo 2 caracteres</div>
                    </div>

                    <div class="col-md-6">
                        <label for="usuario" class="form-label">Usuario (*)</label>
                        <input type="text" class="form-control" id="usuario" name="usuario" 
                               value="<?= htmlspecialchars($usuario->getUsuario()); ?>" 
                               pattern="[a-zA-Z0-9_]{3,30}" required>
                        <div class="invalid-feedback" id="error-usuario">Este usuario ya está registrado</div>
                        <div class="form-text">Solo letras, números y guión bajo (3-30 caracteres)</div>
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label">
                            <?= $usuario->getId() > 0 ? 'Nueva Contraseña (opcional)' : 'Contraseña (*)' ?>
                        </label>
                        <input type="password" class="form-control" id="password" name="password" 
                               <?= $usuario->getId() == 0 ? 'required' : '' ?>
                               pattern=".{6,}" title="Mínimo 6 caracteres">
                        <div class="form-text">
                            <?= $usuario->getId() > 0 ? 'Dejar en blanco para mantener la actual' : 'Mínimo 6 caracteres' ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="rol_id" class="form-label">Rol (*)</label>
                        <select id="rol_id" name="rol_id" class="form-select" required>
                            <option value="">Seleccione un Rol</option>
                            <?php foreach ($roles as $rol): ?>
                                <option value="<?= $rol->id; ?>" <?= $usuario->getRol_id() == $rol->id ? 'selected' : ''; ?>>
                                    <?= ucfirst($rol->nombre); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 mt-4 text-end">
                        <a href="index.php?c=usuario" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary" id="btn-guardar">
                            <?= $usuario->getId() > 0 ? 'Actualizar Usuario' : 'Registrar Usuario'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
</div>
<script>
// Validación en tiempo real del usuario
const usuarioInput = document.getElementById('usuario');
const btnGuardar = document.getElementById('btn-guardar');
const errorDiv = document.getElementById('error-usuario');

usuarioInput.addEventListener('blur', function() {
    const usuario = this.value.trim();
    const idActual = document.querySelector('input[name="id"]').value;

    if (usuario.length >= 3) {
        fetch('index.php?c=usuario&a=verificarUsuario&usuario=' + encodeURIComponent(usuario) + '&id=' + idActual)
            .then(response => response.json())
            .then(data => {
                if (data.existe) {
                    usuarioInput.classList.remove('is-valid');
                    usuarioInput.classList.add('is-invalid');
                    errorDiv.style.display = 'block';
                    btnGuardar.disabled = true;
                } else {
                    usuarioInput.classList.remove('is-invalid');
                    usuarioInput.classList.add('is-valid');
                    errorDiv.style.display = 'none';
                    btnGuardar.disabled = false;
                }
            });
    }
});

usuarioInput.addEventListener('focus', function() {
    this.classList.remove('is-invalid', 'is-valid');
    errorDiv.style.display = 'none';
    btnGuardar.disabled = false;
});

// Validación del formulario
document.getElementById('formUsuario').addEventListener('submit', function(e) {
    const nombre = document.getElementById('nombre_completo').value.trim();
    const usuario = usuarioInput.value.trim();
    const password = document.getElementById('password').value;
    
    const nombreRegex = /^[A-Za-záéíóúÁÉÍÓÚñÑ\s]{2,50}$/;
    if (!nombreRegex.test(nombre)) {
        e.preventDefault();
        alert('El nombre debe contener solo letras y espacios');
        return false;
    }
    
    const usuarioRegex = /^[a-zA-Z0-9_]{3,30}$/;
    if (!usuarioRegex.test(usuario)) {
        e.preventDefault();
        alert('El usuario debe tener 3-30 caracteres (letras, números, guión bajo)');
        return false;
    }
    
    const idActual = document.querySelector('input[name="id"]').value;
    if (idActual == 0 && password.length < 6) {
        e.preventDefault();
        alert('La contraseña debe tener al menos 6 caracteres');
        return false;
    }
    
    if (usuarioInput.classList.contains('is-invalid')) {
        e.preventDefault();
        alert('El usuario ya está registrado');
        return false;
    }
    
    return true;
});
</script>