<div class="container d-flex justify-content-center align-items-center flex-grow-1 py-4">
    <div class="card shadow p-4" style="width: 100%; max-width: 420px; border-radius: 12px; border: none;">
        <div class="text-center mb-4">
            <img src="<?= BASE_URL ?>/public/img/logo.png?v=<?= time() ?>" alt="Logo UPA" class="img-fluid mb-3"
                style="max-height: 220px; border-radius: 8px;">
            <h3 class="fw-bold" style="color: #6A0D25;">Iniciar sesión</h3>
            <p class="text-muted">Sistema Integral de Control Patrimonial</p>
        </div>

        <?php if (!empty($data['error'])): ?>
            <div class="alert alert-danger text-center" role="alert">
                <?= htmlspecialchars($data['error']) ?>
            </div>
        <?php endif; ?>

        <!-- Mostrar formulario de acceso -->
        <form action="<?= BASE_URL ?>/process_login" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                <input type="email" class="form-control px-4 py-2" id="email" name="email" required
                    placeholder="correo@upatlacomulco.edu.mx">
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Contraseña</label>
                <input type="password" class="form-control px-4 py-2" id="password" name="password" required
                    placeholder="••••••••">
            </div>

            <button type="submit" class="btn w-100 py-2 text-white fw-bold shadow-sm"
                style="background-color: #6A0D25; border-radius: 8px;">Entrar</button>
        </form>

        <div class="text-center mt-4">
            <p class="mb-0 text-muted">¿No tienes cuenta? <a href="<?= BASE_URL ?>/register"
                    class="fw-bold text-decoration-none" style="color: #6A0D25;">Regístrate aquí</a></p>
        </div>
    </div>
</div>X