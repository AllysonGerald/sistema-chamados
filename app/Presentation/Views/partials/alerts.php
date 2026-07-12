<?php

/**
 * @var array<string, string[]> $flash
 * @var array<string, string> $errors
 */

use App\Support\View;

$flash = $flash ?? [];
$errors = $errors ?? [];
?>
<div class="alerts-stack mb-3">
    <?php foreach (($flash['success'] ?? []) as $message) : ?>
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <div><?= View::e($message) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    <?php endforeach; ?>

    <?php foreach (($flash['error'] ?? []) as $message) : ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><?= View::e($message) ?></div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    <?php endforeach; ?>

    <?php if ($errors !== []) : ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill mt-1"></i>
            <div>
                <strong class="d-block mb-1">Corrija os campos destacados:</strong>
                <ul class="mb-0 ps-3">
                    <?php foreach ($errors as $fieldError) : ?>
                        <li><?= View::e($fieldError) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    <?php endif; ?>
</div>
