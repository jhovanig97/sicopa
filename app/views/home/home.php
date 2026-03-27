<!-- Generar barra de navegación -->
<nav class="navbar navbar-expand-lg navbar-dark shadow" style="background-color: #6A0D25;">
    <div class="container">
        <span class="navbar-brand d-flex align-items-center mb-0 h1 fs-5 text-uppercase" style="cursor: default;">
            <i class="bi bi-box-seam me-3 fs-2"></i>
            <span class="d-none d-md-inline ms-2">SISTEMA INTEGRAL DE CONTROL PATRIMONIAL</span>
        </span>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <div class="d-flex align-items-center">
                <a href="<?= BASE_URL ?>/profile" class="d-flex align-items-center text-decoration-none text-light me-3">
                    <!-- Mostrar foto de perfil -->
                    <?php if (!empty($data['profile_photo'])): ?>
                        <img src="<?= htmlspecialchars($data['profile_photo']) ?>" alt="Foto de Perfil"
                            class="rounded-circle me-2 object-fit-cover shadow-sm"
                            style="width: 38px; height: 38px; border: 2px solid white;">
                    <?php else: ?>
                        <div class="rounded-circle bg-light d-flex justify-content-center align-items-center me-2 shadow-sm"
                            style="width: 38px; height: 38px; color: #6A0D25; border: 2px solid white;">
                            <i class="bi bi-person-fill fs-5"></i>
                        </div>
                    <?php endif; ?>
                    <!-- Mostrar nombre -->
                    <span class="navbar-text text-light fw-medium" style="line-height: 1;">
                        ¡Hola, <?= htmlspecialchars($data['first_name']) ?>!
                    </span>
                </a>

                <!-- Mostrar botón de salida -->
                <a href="<?= BASE_URL ?>/logout"
                    class="btn btn-outline-light btn-sm rounded-circle d-flex justify-content-center align-items-center"
                    style="width: 35px; height: 35px;" title="Cerrar sesión">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Mostrar panel principal -->
<div class="container my-5 fade-in">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
                <!-- Generar encabezado -->
                <div class="p-5 text-white d-flex flex-column flex-md-row align-items-md-center justify-content-between" style="background: linear-gradient(135deg, #6A0D25, #9c1538);">
                    <h2 class="fw-bold mb-2 mb-md-0">Bienvenido al panel de administración del SICOPA</h2>
                </div>

                <!-- Mostrar cuerpo -->
                <div class="card-body p-5 bg-white">
                    <h4 class="fw-bold mb-4" style="color: #333;">¿Qué deseas hacer hoy?</h4>

                    <div class="row g-4">
                        <?php
                        // Definir opciones del menú
                        $opciones = [
                            ['titulo' => 'Registrar bienes', 'icono' => 'bi-pc-display'],
                            ['titulo' => 'Resguardos', 'icono' => 'bi-file-earmark-person'],
                            ['titulo' => 'Ubicaciones', 'icono' => 'bi-geo-alt-fill'],
                            ['titulo' => 'Bajas', 'icono' => 'bi-journal-x'],
                            ['titulo' => 'Movimientos', 'icono' => 'bi-arrow-left-right'],
                            ['titulo' => 'Mantenimiento', 'icono' => 'bi-tools'],
                            ['titulo' => 'Préstamos', 'icono' => 'bi-calendar-check'],
                            ['titulo' => 'Reportes', 'icono' => 'bi-file-earmark-bar-graph']
                        ];

                        foreach ($opciones as $opcion): ?>
                            <!-- Renderizar elemento dinámico -->
                            <div class="col-md-3 col-sm-6">
                                <div class="card h-100 text-center menu-card shadow-sm border-0"
                                    style="border-radius: 12px; cursor: pointer;">
                                    <div
                                        class="card-body py-4 d-flex flex-column justify-content-center align-items-center">
                                        <div class="icon-circle mb-3 d-flex justify-content-center align-items-center"
                                            style="width: 60px; height: 60px; border-radius: 50%; background-color: rgba(106, 13, 37, 0.1); color: #6A0D25;">
                                            <i class="bi <?= htmlspecialchars($opcion['icono']) ?> fs-2"></i>
                                        </div>
                                        <h6 class="fw-bold mb-0" style="color: #333;">
                                            <?= htmlspecialchars($opcion['titulo']) ?>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
