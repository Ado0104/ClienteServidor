<?php
require_once __DIR__ . '/../../config/AppHelper.php';

if (!AppHelper::isPartialRequest()) :
    ?>
    </main>

    <dialog id="confirm-delete-dialog" class="confirm-dialog" aria-labelledby="confirm-delete-title">
        <h2 id="confirm-delete-title">Confirmar eliminación</h2>
        <p id="confirm-delete-message">Esta acción eliminará el registro seleccionado.</p>
        <form method="dialog" class="confirm-dialog-actions">
            <button type="submit" value="cancel" class="btn btn-secondary" autofocus>Cancelar</button>
            <button type="submit" value="confirm" class="btn btn-danger">Eliminar</button>
        </form>
    </dialog>

    <footer class="footer">
        <div class="container">
            <p>Sistema de Gestión de Gimnasio - Arquitectura Cliente-Servidor con MVC</p>
            <p><small>CLIENTE: Navegador Web | SERVIDOR: PHP + PostgreSQL</small></p>
        </div>
    </footer>

    <script src="/assets/js/main.js"></script>
</body>
</html>
<?php endif; ?>
