<?php $year = date('Y'); ?>
<footer class="page-footer">
    <div class="container page-footer__inner">
        <div class="footer-left">
            <small>&copy; <?= $year ?> <?= e(APP_NAME) ?> - Sistema de gestao de medicamentos</small>
        </div>

        <div class="footer-right">
            <?php if (defined('APP_VERSION')): ?>
                <small>Versão <?= e(APP_VERSION) ?></small>
            <?php endif; ?>
            <small><a href="sobre.php">Sobre</a></small>
        </div>
    </div>
</footer>
</body>
</html>
