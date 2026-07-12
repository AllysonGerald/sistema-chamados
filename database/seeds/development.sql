-- Seed de desenvolvimento
-- Usuário de teste: login "admin" / senha "Senha123"
-- CEP de exemplo: 60175047 (Fortaleza/CE) - válido no ViaCEP

BEGIN;

INSERT INTO users (name, cep, login, password_hash)
VALUES (
    'Allyson Desenvolvedor',
    '60175047',
    'admin',
    '$2y$10$aJT7jbL/ZbwHgUwCArRpfufKR1Gpgg4qq2tu1sIc5mZ53acnid9q6'
)
ON CONFLICT (login) DO NOTHING;

INSERT INTO requests (title, description, status, user_id, completed_at)
SELECT
    'Solicitar acesso ao sistema financeiro',
    'Preciso de acesso ao módulo financeiro para conferir notas fiscais pendentes do mês atual.',
    'OPEN',
    u.id,
    NULL
FROM users u
WHERE u.login = 'admin'
  AND NOT EXISTS (
      SELECT 1 FROM requests r
      WHERE r.user_id = u.id AND r.title = 'Solicitar acesso ao sistema financeiro'
  );

INSERT INTO requests (title, description, status, user_id, completed_at)
SELECT
    'Troca de monitor com defeito',
    'O monitor da minha estação apresenta linhas verticais na tela desde ontem, favor providenciar troca.',
    'COMPLETED',
    u.id,
    CURRENT_TIMESTAMP
FROM users u
WHERE u.login = 'admin'
  AND NOT EXISTS (
      SELECT 1 FROM requests r
      WHERE r.user_id = u.id AND r.title = 'Troca de monitor com defeito'
  );

COMMIT;
