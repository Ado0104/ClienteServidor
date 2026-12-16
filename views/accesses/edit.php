<?php
require_once __DIR__ . '/../layouts/header.php';
$selectedMember = (string) ($accessLog['member_id'] ?? '');
$selectedType = (string) ($accessLog['access_type'] ?? 'entry');
$selectedMethod = (string) ($accessLog['access_method'] ?? 'qr');
$selectedStatus = (string) ($accessLog['access_status'] ?? 'granted');
$formattedTime = date('Y-m-d\TH:i', strtotime((string) ($accessLog['access_time'] ?? 'now')));
?>

<div class="page-header">
    <div>
        <h2>Editar Registro de Acceso</h2>
        <p class="page-subtitle">Actualizar evento de control de acceso</p>
    </div>
</div>

<form method="POST" action="/index.php?controller=access&amp;action=update" class="form" data-validate="true">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $accessLog['id'], ENT_QUOTES, 'UTF-8'); ?>">

    <div class="form-group">
        <label for="member_id">Miembro *</label>
        <select id="member_id" name="member_id" required>
            <?php foreach ($members as $member) : ?>
                <option value="<?php echo htmlspecialchars((string) $member['id'], ENT_QUOTES, 'UTF-8'); ?>"
                        <?php echo htmlspecialchars($selectedMember === (string) $member['id'] ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>
                    <?php echo htmlspecialchars((string) $member['name'] . ' [' . $member['status'] . ']', ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="access_type">Tipo de movimiento *</label>
            <select id="access_type" name="access_type" required>
                <option value="entry" <?php echo htmlspecialchars($selectedType === 'entry' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Entrada</option>
                <option value="exit" <?php echo htmlspecialchars($selectedType === 'exit' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Salida</option>
            </select>
        </div>

        <div class="form-group">
            <label for="access_method">Método *</label>
            <select id="access_method" name="access_method" required>
                <option value="qr" <?php echo htmlspecialchars($selectedMethod === 'qr' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Código QR</option>
                <option value="card" <?php echo htmlspecialchars($selectedMethod === 'card' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Tarjeta RFID</option>
                <option value="biometric" <?php echo htmlspecialchars($selectedMethod === 'biometric' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Biométrico</option>
                <option value="manual" <?php echo htmlspecialchars($selectedMethod === 'manual' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Manual</option>
            </select>
        </div>
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="zone">Zona de acceso *</label>
            <input type="text" id="zone" name="zone" required maxlength="60"
                   value="<?php echo htmlspecialchars((string) ($accessLog['zone'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="form-group">
            <label for="access_status">Resultado *</label>
            <select id="access_status" name="access_status" required>
                <option value="granted" <?php echo htmlspecialchars($selectedStatus === 'granted' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Concedido</option>
                <option value="denied" <?php echo htmlspecialchars($selectedStatus === 'denied' ? 'selected' : '', ENT_QUOTES, 'UTF-8'); ?>>Denegado</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label for="access_time">Fecha y hora *</label>
        <input type="datetime-local" id="access_time" name="access_time" required
               value="<?php echo htmlspecialchars($formattedTime, ENT_QUOTES, 'UTF-8'); ?>">
    </div>

    <div class="form-group">
        <label for="notes">Observaciones</label>
        <textarea id="notes" name="notes" rows="2"><?php echo htmlspecialchars((string) ($accessLog['notes'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar Acceso</button>
        <a href="/index.php?controller=access&amp;action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
