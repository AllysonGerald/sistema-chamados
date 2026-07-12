<?php

/** @var string $userName */

use App\Support\View;

$csrfField = $csrfField ?? '';
$userName = $userName ?? '';
?>
<nav class="navbar navbar-expand-lg app-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="/solicitacoes">
            <i class="bi bi-headset"></i>
            <span>Sistema de Chamados</span>
        </a>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <span class="navbar-user d-none d-sm-flex align-items-center gap-2">
                <i class="bi bi-person-circle"></i>
                <?= View::e($userName) ?>
            </span>
            <form method="POST" action="/logout" class="mb-0">
                <?= $csrfField ?>
                <button type="submit" class="btn btn-outline-light btn-sm d-flex align-items-center gap-2">
                    <i class="bi bi-box-arrow-right"></i>
                    Sair
                </button>
            </form>
        </div>
    </div>
</nav>
