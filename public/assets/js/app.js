(function ($) {
    'use strict';

    $(function () {
        initCepMask();
        initPasswordToggle();
        initDescriptionCounter();
        initCompleteModal();
        initDeleteModal();
        initDetailsModal();
        initSubmitLoading();
        initAutoDismissAlerts();
    });

    /**
     * Aplica máscara 00000-000 ao campo de CEP e consulta o ViaCEP
     * no frontend apenas para melhorar a experiência do usuário.
     * A validação definitiva sempre ocorre no backend.
     */
    function initCepMask() {
        var $cep = $('#cep');

        if ($cep.length === 0) {
            return;
        }

        $cep.on('input', function () {
            var digits = $(this).val().replace(/\D/g, '').slice(0, 8);
            var masked = digits;

            if (digits.length > 5) {
                masked = digits.slice(0, 5) + '-' + digits.slice(5);
            }

            $(this).val(masked);
        });

        $cep.on('blur', function () {
            var digits = $(this).val().replace(/\D/g, '');
            var $feedback = $('#cep-feedback');

            if (digits.length !== 8) {
                $feedback.text('').removeClass('text-success text-danger');
                return;
            }

            $feedback.text('Consultando CEP...').removeClass('text-success text-danger');

            $.ajax({
                url: 'https://viacep.com.br/ws/' + digits + '/json/',
                dataType: 'json',
                timeout: 5000
            }).done(function (data) {
                if (data && data.erro) {
                    $feedback.text('CEP não encontrado.').addClass('text-danger').removeClass('text-success');
                    return;
                }

                var address = [data.logradouro, data.bairro, data.localidade, data.uf]
                    .filter(Boolean)
                    .join(', ');

                $feedback.text(address || 'CEP encontrado.').addClass('text-success').removeClass('text-danger');
            }).fail(function () {
                $feedback.text('Não foi possível consultar o CEP agora. Você ainda pode continuar o cadastro.')
                    .removeClass('text-success text-danger');
            });
        });
    }

    /**
     * Alterna a visibilidade de campos de senha.
     */
    function initPasswordToggle() {
        $('.toggle-password').on('click', function () {
            var targetId = $(this).data('target');
            var $input = $('#' + targetId);
            var $icon = $(this).find('i');

            if ($input.attr('type') === 'password') {
                $input.attr('type', 'text');
                $icon.removeClass('bi-eye').addClass('bi-eye-slash');
            } else {
                $input.attr('type', 'password');
                $icon.removeClass('bi-eye-slash').addClass('bi-eye');
            }
        });
    }

    /**
     * Contador de caracteres para a descrição da solicitação.
     */
    function initDescriptionCounter() {
        var $description = $('#description');
        var $counter = $('#description-counter');

        if ($description.length === 0 || $counter.length === 0) {
            return;
        }

        var updateCounter = function () {
            $counter.text($description.val().length);
        };

        updateCounter();
        $description.on('input', updateCounter);
    }

    /**
     * Preenche o modal de conclusão com os dados da solicitação selecionada.
     */
    function initCompleteModal() {
        var $modal = $('#completeModal');

        if ($modal.length === 0) {
            return;
        }

        $modal.on('show.bs.modal', function (event) {
            var $button = $(event.relatedTarget);
            $modal.find('#completeModalId').val($button.data('id'));
            $modal.find('#completeModalTitle').text($button.data('title'));
        });
    }

    /**
     * Preenche o modal de exclusão com os dados da solicitação selecionada.
     */
    function initDeleteModal() {
        var $modal = $('#deleteModal');

        if ($modal.length === 0) {
            return;
        }

        $modal.on('show.bs.modal', function (event) {
            var $button = $(event.relatedTarget);
            $modal.find('#deleteModalId').val($button.data('id'));
            $modal.find('#deleteModalTitle').text($button.data('title'));
        });
    }

    /**
     * Preenche o modal de detalhes com a descrição completa da solicitação.
     */
    function initDetailsModal() {
        var $modal = $('#detailsModal');

        if ($modal.length === 0) {
            return;
        }

        $modal.on('show.bs.modal', function (event) {
            var $button = $(event.relatedTarget);
            $modal.find('#detailsModalTitle').text($button.data('title'));
            $modal.find('#detailsModalDescription').text($button.data('description'));

            var status = $button.data('status');
            var isCompleted = status === 'Concluído';

            $modal.find('#detailsModalStatus')
                .text(status)
                .removeClass('text-bg-success text-bg-warning')
                .addClass(isCompleted ? 'text-bg-success' : 'text-bg-warning');
        });
    }

    /**
     * Desabilita o botão de envio e mostra estado de carregamento,
     * evitando envios duplicados.
     */
    function initSubmitLoading() {
        $('form').on('submit', function () {
            $(this).find('.btn-loading-on-submit').each(function () {
                var $btn = $(this);
                $btn.addClass('is-loading');
                $btn.prop('disabled', true);
                $btn.data('original-html', $btn.html());
                $btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Enviando...');
            });
        });
    }

    /**
     * Fecha alertas automaticamente após alguns segundos.
     */
    function initAutoDismissAlerts() {
        setTimeout(function () {
            $('.alerts-stack .alert').each(function () {
                var alert = bootstrap.Alert.getOrCreateInstance(this);
                alert.close();
            });
        }, 6000);
    }
})(jQuery);
