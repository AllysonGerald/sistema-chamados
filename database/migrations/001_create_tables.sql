-- Migration: 001_create_tables
-- Sistema de Controle de Chamados Internos
-- Banco: PostgreSQL

BEGIN;

CREATE TABLE IF NOT EXISTS users (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    cep CHAR(8) NOT NULL,
    login VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT uq_users_login UNIQUE (login),
    CONSTRAINT chk_users_name
        CHECK (char_length(trim(name)) >= 3),
    CONSTRAINT chk_users_cep
        CHECK (cep ~ '^[0-9]{8}$'),
    CONSTRAINT chk_users_login
        CHECK (char_length(trim(login)) >= 4)
);

CREATE TABLE IF NOT EXISTS requests (
    id BIGSERIAL PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'OPEN',
    user_id BIGINT NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMPTZ NULL,

    CONSTRAINT fk_requests_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    CONSTRAINT chk_requests_status
        CHECK (status IN ('OPEN', 'COMPLETED')),

    CONSTRAINT chk_requests_title
        CHECK (char_length(trim(title)) >= 3),

    CONSTRAINT chk_requests_description
        CHECK (char_length(trim(description)) >= 10),

    CONSTRAINT chk_requests_completion
        CHECK (
            (
                status = 'OPEN'
                AND completed_at IS NULL
            )
            OR
            (
                status = 'COMPLETED'
                AND completed_at IS NOT NULL
            )
        )
);

CREATE INDEX IF NOT EXISTS idx_requests_user_id
    ON requests(user_id);

CREATE INDEX IF NOT EXISTS idx_requests_status
    ON requests(status);

CREATE INDEX IF NOT EXISTS idx_requests_created_at
    ON requests(created_at DESC);

COMMIT;
