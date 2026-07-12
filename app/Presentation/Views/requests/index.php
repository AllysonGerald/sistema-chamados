<?php

/**
 * @var \App\Domain\Request\Entities\Request[] $requests
 * @var string $userName
 * @var string $csrfField
 * @var array<string, string[]> $flash
 */

use App\Support\View;

$requests = $requests ?? [];
?>
<?= View::renderRaw('partials/alerts', ['flash' => $flash ?? [], 'errors' => []]) ?>

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <h1 class="h4 mb-0">Minhas solicitações</h1>
    <a href="/solicitacoes/cadastro" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>
        Nova solicitação
    </a>
</div>

<div class="card app-card">
    <div class="card-body p-0">
        <?php if ($requests === []) : ?>
            <div class="empty-state text-center py-5 px-3">
                <i class="bi bi-inbox display-5 text-muted d-block mb-3"></i>
                <p class="mb-1 fw-semibold">Nenhuma solicitação cadastrada.</p>
                <p class="text-muted small mb-4">Cadastre a primeira solicitação para iniciar o acompanhamento.</p>
                <a href="/solicitacoes/cadastro" class="btn btn-primary d-inline-flex align-items-center gap-2">
                    <i class="bi bi-plus-lg"></i>
                    Cadastrar solicitação
                </a>
            </div>
        <?php else : ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 requests-table">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Título</th>
                            <th scope="col">Descrição</th>
                            <th scope="col">Status</th>
                            <th scope="col">Data</th>
                            <th scope="col" class="text-end">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request) : ?>
                            <?php
                                $id = $request->id();
                                $description = $request->description();
                                $shortDescription = mb_strlen($description) > 80
                                    ? mb_substr($description, 0, 80) . '…'
                                    : $description;
                            ?>
                            <tr>
                                <td class="text-muted">#<?= (int) $id ?></td>
                                <td class="fw-semibold"><?= View::e($request->title()) ?></td>
                                <td class="text-muted"><?= View::e($shortDescription) ?></td>
                                <td>
                                    <span class="badge <?= $request->status()->badgeClass() ?>">
                                        <?= View::e($request->status()->label()) ?>
                                    </span>
                                </td>
                                <td class="text-nowrap text-muted small">
                                    <?= View::e($request->createdAt()->format('d/m/Y H:i')) ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-secondary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailsModal"
                                        data-title="<?= View::e($request->title()) ?>"
                                        data-description="<?= View::e($description) ?>"
                                        data-status="<?= View::e($request->status()->label()) ?>"
                                        aria-label="Ver detalhes"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>

                                    <?php if ($request->status() === \App\Domain\Request\Enums\RequestStatus::OPEN) : ?>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-success"
                                            data-bs-toggle="modal"
                                            data-bs-target="#completeModal"
                                            data-id="<?= (int) $id ?>"
                                            data-title="<?= View::e($request->title()) ?>"
                                            aria-label="Concluir solicitação"
                                        >
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                    <?php endif; ?>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-id="<?= (int) $id ?>"
                                        data-title="<?= View::e($request->title()) ?>"
                                        aria-label="Excluir solicitação"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal de detalhes -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailsModalTitle">Detalhes da solicitação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2"><span class="badge" id="detailsModalStatus"></span></p>
                <p id="detailsModalDescription" class="mb-0"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de conclusão -->
<div class="modal fade" id="completeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="/solicitacoes/concluir">
                <?= $csrfField ?>
                <input type="hidden" name="id" id="completeModalId" value="">
                <div class="modal-header">
                    <h5 class="modal-title">Concluir solicitação</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">
                        Tem certeza que deseja concluir a solicitação
                        "<strong id="completeModalTitle"></strong>"? Depois de concluída, não é possível reabri-la.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success d-flex align-items-center gap-2 btn-loading-on-submit">
                        <i class="bi bi-check-lg"></i>
                        Concluir
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de exclusão -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="/solicitacoes/excluir">
                <?= $csrfField ?>
                <input type="hidden" name="id" id="deleteModalId" value="">
                <div class="modal-header">
                    <h5 class="modal-title">Excluir solicitação</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">
                        Tem certeza que deseja excluir a solicitação
                        "<strong id="deleteModalTitle"></strong>"? Esta ação não pode ser desfeita.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger d-flex align-items-center gap-2 btn-loading-on-submit">
                        <i class="bi bi-trash"></i>
                        Excluir
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
