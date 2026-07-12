<?php

/**
 * @var string $userName
 * @var string $csrfField
 * @var array<string, string> $errors
 * @var array<string, string> $oldInput
 */

use App\Support\View;

$oldInput = $oldInput ?? [];
?>
<?= View::renderRaw('partials/alerts', ['flash' => [], 'errors' => $errors ?? []]) ?>

<div class="card app-card">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h1 class="h4 mb-0">Nova solicitação</h1>
            <a href="/solicitacoes" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i>
                Voltar
            </a>
        </div>

        <form method="POST" action="/solicitacoes" novalidate>
            <?= $csrfField ?>

            <div class="mb-3">
                <label for="title" class="form-label">Título</label>
                <input
                    type="text"
                    class="form-control"
                    id="title"
                    name="title"
                    value="<?= View::e($oldInput['title'] ?? '') ?>"
                    minlength="3"
                    maxlength="150"
                    required
                    autofocus
                >
            </div>

            <div class="mb-2">
                <label for="description" class="form-label">Descrição</label>
                <textarea
                    class="form-control"
                    id="description"
                    name="description"
                    rows="6"
                    minlength="10"
                    maxlength="5000"
                    required
                ><?= View::e($oldInput['description'] ?? '') ?></textarea>
                <div class="form-text d-flex justify-content-end">
                    <span id="description-counter">0</span>/5000
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary d-flex align-items-center gap-2 btn-loading-on-submit">
                    <i class="bi bi-check2-circle"></i>
                    Cadastrar
                </button>
                <a href="/solicitacoes" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
