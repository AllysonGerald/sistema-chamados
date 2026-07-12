<?php

/**
 * @var string $csrfField
 * @var array<string, string> $errors
 * @var array<string, string> $oldInput
 * @var array<string, string[]> $flash
 */

use App\Support\View;

$oldInput = $oldInput ?? [];
?>
<?= View::renderRaw('partials/alerts', ['flash' => $flash ?? [], 'errors' => $errors ?? []]) ?>

<form method="POST" action="/login" novalidate>
    <?= $csrfField ?>

    <div class="mb-3">
        <label for="login" class="form-label">Usuário</label>
        <input
            type="text"
            class="form-control"
            id="login"
            name="login"
            value="<?= View::e($oldInput['login'] ?? '') ?>"
            autocomplete="username"
            required
            autofocus
        >
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Senha</label>
        <div class="input-group">
            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                autocomplete="current-password"
                required
            >
            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password" aria-label="Mostrar ou ocultar senha">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2 btn-loading-on-submit">
        <i class="bi bi-box-arrow-in-right"></i>
        Entrar
    </button>

    <hr class="my-4">

    <a href="/cadastro" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2">
        <i class="bi bi-person-plus"></i>
        Cadastrar
    </a>
</form>
