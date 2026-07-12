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

<form method="POST" action="/usuarios" novalidate>
    <?= $csrfField ?>

    <div class="mb-3">
        <label for="name" class="form-label">Nome</label>
        <input
            type="text"
            class="form-control"
            id="name"
            name="name"
            value="<?= View::e($oldInput['name'] ?? '') ?>"
            minlength="3"
            maxlength="150"
            autocomplete="name"
            required
            autofocus
        >
    </div>

    <div class="mb-3">
        <label for="cep" class="form-label">CEP</label>
        <input
            type="text"
            class="form-control"
            id="cep"
            name="cep"
            value="<?= View::e($oldInput['cep'] ?? '') ?>"
            inputmode="numeric"
            placeholder="00000-000"
            maxlength="9"
            autocomplete="postal-code"
            required
        >
        <div class="form-text" id="cep-feedback"></div>
    </div>

    <div class="mb-3">
        <label for="login" class="form-label">Login</label>
        <input
            type="text"
            class="form-control"
            id="login"
            name="login"
            value="<?= View::e($oldInput['login'] ?? '') ?>"
            minlength="4"
            maxlength="100"
            autocomplete="username"
            required
        >
        <div class="form-text">Entre 4 e 100 caracteres, sem espaços.</div>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Senha</label>
        <div class="input-group">
            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                minlength="8"
                autocomplete="new-password"
                required
            >
            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password" aria-label="Mostrar ou ocultar senha">
                <i class="bi bi-eye"></i>
            </button>
        </div>
        <div class="form-text">Mínimo de 8 caracteres, com ao menos uma letra e um número.</div>
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label">Confirmar senha</label>
        <div class="input-group">
            <input
                type="password"
                class="form-control"
                id="password_confirmation"
                name="password_confirmation"
                minlength="8"
                autocomplete="new-password"
                required
            >
            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password_confirmation" aria-label="Mostrar ou ocultar senha">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2 btn-loading-on-submit">
        <i class="bi bi-check2-circle"></i>
        Cadastrar
    </button>

    <a href="/login" class="btn btn-link w-100 mt-2 d-flex align-items-center justify-content-center gap-2">
        <i class="bi bi-arrow-left"></i>
        Voltar para login
    </a>
</form>
