<?php
$errores = $errores ?? [];
$datos = $datos ?? [];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro de Colaborador</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Registro de Colaborador</h3>
        </div>

        <div class="card-body">

            <form action="index.php?accion=guardar_colaborador" method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Identidad</label>

                        <input
                            type="text"
                            name="identidad"
                            class="form-control"
                            value="<?= htmlspecialchars($datos['identidad'] ?? '') ?>"
                            required>

                        <?php if(isset($errores['identidad'])): ?>
                            <small class="text-danger">
                                <?= $errores['identidad']; ?>
                            </small>
                        <?php endif; ?>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Nombre</label>

                        <input
                            type="text"
                            name="nombre"
                            class="form-control"
                            value="<?= htmlspecialchars($datos['nombre'] ?? '') ?>"
                            required>

                        <?php if(isset($errores['nombre'])): ?>
                            <small class="text-danger">
                                <?= $errores['nombre']; ?>
                            </small>
                        <?php endif; ?>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Apellido</label>

                        <input
                            type="text"
                            name="apellido"
                            class="form-control"
                            value="<?= htmlspecialchars($datos['apellido'] ?? '') ?>"
                            required>

                        <?php if(isset($errores['apellido'])): ?>
                            <small class="text-danger">
                                <?= $errores['apellido']; ?>
                            </small>
                        <?php endif; ?>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Edad</label>

                        <input
                            type="number"
                            min="18"
                            max="80"
                            name="edad"
                            class="form-control"
                            value="<?= htmlspecialchars($datos['edad'] ?? '') ?>"
                            required>

                        <?php if(isset($errores['edad'])): ?>
                            <small class="text-danger">
                                <?= $errores['edad']; ?>
                            </small>
                        <?php endif; ?>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">Tipo de Sangre</label>

                        <select
                            class="form-select"
                            name="id_tiposangre"
                            required>

                            <option value="">Seleccione...</option>

                            <?php foreach($tiposSangre as $tipo): ?>

                                <option
                                    value="<?= $tipo['id']; ?>"

                                    <?= (($datos['id_tiposangre'] ?? '') == $tipo['id']) ? 'selected' : ''; ?>>

                                    <?= $tipo['Nombre']; ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">Sexo</label>

                        <select
                            class="form-select"
                            name="id_sexo"
                            required>

                            <option value="">Seleccione...</option>

                            <?php foreach($sexos as $sexo): ?>

                                <option
                                    value="<?= $sexo['id']; ?>"

                                    <?= (($datos['id_sexo'] ?? '') == $sexo['id']) ? 'selected' : ''; ?>>

                                    <?= $sexo['nombre']; ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">Ruta</label>

                        <select
                            class="form-select"
                            name="id_ruta"
                            required>

                            <option value="">Seleccione...</option>

                            <?php foreach($rutas as $ruta): ?>

                                <option
                                    value="<?= $ruta['id']; ?>"

                                    <?= (($datos['id_ruta'] ?? '') == $ruta['id']) ? 'selected' : ''; ?>>

                                    <?= $ruta['Nombre']; ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">Nacionalidad</label>

                    <input
                        type="text"
                        name="nacionalidad"
                        class="form-control"
                        value="<?= htmlspecialchars($datos['nacionalidad'] ?? '') ?>"
                        required>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Correo</label>

                        <input
                            type="email"
                            name="correo"
                            class="form-control"
                            value="<?= htmlspecialchars($datos['correo'] ?? '') ?>"
                            required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Celular</label>

                        <input
                            type="text"
                            maxlength="8"
                            name="celular"
                            class="form-control"
                            value="<?= htmlspecialchars($datos['celular'] ?? '') ?>"
                            required>

                    </div>

                </div>

                <div class="text-end">

                    <button
                        type="reset"
                        class="btn btn-secondary">

                        Limpiar

                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        Guardar Colaborador

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>