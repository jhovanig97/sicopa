<div class="container d-flex justify-content-center align-items-center flex-grow-1 py-4">
    <div class="card shadow p-4" style="width: 100%; max-width: 550px; border-radius: 12px; border: none;">
        <div class="text-center mb-3">
            <img src="<?= BASE_URL ?>/public/img/logo.png?v=<?= time() ?>" alt="Logo UPA" class="img-fluid mb-2"
                style="max-height: 180px; border-radius: 8px;">
            <h3 class="fw-bold" style="color: #6A0D25;">Registro de usuario</h3>
            <p class="text-muted">Sistema Integral de Control Patrimonial</p>
        </div>

        <?php if (!empty($data['error'])): ?>
            <div class="alert alert-danger text-center" role="alert">
                <?= htmlspecialchars($data['error']) ?>
            </div>
        <?php endif; ?>

        <!-- Mostrar formulario de registro -->
        <form action="<?= BASE_URL ?>/process_register" method="POST" id="formRegistro"
            onsubmit="return validarRegistro()">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="first_name" class="form-label fw-semibold">Nombre(s)</label>
                    <input type="text" class="form-control text-uppercase px-3 py-2" id="first_name" name="first_name"
                        required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="last_name" class="form-label fw-semibold">Apellidos</label>
                    <input type="text" class="form-control text-uppercase px-3 py-2" id="last_name" name="last_name"
                        required>
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                <input type="email" class="form-control px-3 py-2" id="email" name="email" required
                    placeholder="correo@upatlacomulco.edu.mx">
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Contraseña</label>
                <input type="password" class="form-control px-3 py-2" id="password" name="password" required>
                <div class="form-text small" style="color: #6c757d;">Tu contraseña debe tener mínimo 6 caracteres, incluyendo una mayúscula, una minúscula y un número.</div>
            </div>

            <button type="submit" class="btn w-100 py-2 text-white fw-bold shadow-sm"
                style="background-color: #6A0D25; border-radius: 8px;">Crear cuenta</button>
        </form>

        <div class="text-center mt-4">
            <p class="mb-0 text-muted">¿Ya tienes cuenta? <a href="<?= BASE_URL ?>/login"
                    class="fw-bold text-decoration-none" style="color: #6A0D25;">Inicia sesión</a></p>
        </div>
    </div>
</div>