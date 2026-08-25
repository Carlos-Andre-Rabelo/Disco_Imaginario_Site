<?php
use App\Core\Session;
$flash = Session::getFlash();
?>
<?php if ($flash): ?>
    <div class="flash-alert flash-<?= htmlspecialchars($flash['type']) ?>" id="flashMessage">
        <div class="flash-content">
            <span class="flash-text"><?= htmlspecialchars($flash['text']) ?></span>
            <button type="button" class="flash-close" onclick="document.getElementById('flashMessage').remove();">&times;</button>
        </div>
    </div>
<?php endif; ?>
