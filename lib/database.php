<?php

declare(strict_types=1);

function obtenirConnexion(): PDO
{
    return new PDO(
        "pgsql:host=postgres-db;port=5432;dbname=ecole_db",
        "prof_sio",
        "SecretPassword123!",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
}
