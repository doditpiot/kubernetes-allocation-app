-- Author: HAMAILI Ahmed-IMAD
-- PostgreSQL schema used by the allocation web application.
-- The script is idempotent so it can safely run when the database container starts.

CREATE TABLE IF NOT EXISTS persons (
    id SERIAL PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    age INTEGER CHECK (age IS NULL OR age >= 0),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS items (
    id SERIAL PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS allocations (
    id SERIAL PRIMARY KEY,
    person_id INTEGER NOT NULL REFERENCES persons(id) ON DELETE CASCADE,
    item_id INTEGER NOT NULL REFERENCES items(id) ON DELETE CASCADE,
    quantity INTEGER NOT NULL DEFAULT 1 CHECK (quantity > 0),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (person_id, item_id)
);

INSERT INTO persons (first_name, last_name, age)
VALUES
    ('John', 'Doe', 24),
    ('Alice', 'Smith', 27)
ON CONFLICT DO NOTHING;

INSERT INTO items (name)
VALUES
    ('Laptop'),
    ('Phone'),
    ('Tablet')
ON CONFLICT DO NOTHING;
