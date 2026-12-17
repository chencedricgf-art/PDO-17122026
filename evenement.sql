-- Table de journalisation des événements liés aux incidents (séance 10, activité 7).
-- Prérequis : la table incident existe déjà (séance 09).

DROP TABLE IF EXISTS evenement;

CREATE TABLE evenement (
    id INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    incident_id INTEGER NOT NULL REFERENCES incident(id),
    message VARCHAR(200) NOT NULL,
    cree_le TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
