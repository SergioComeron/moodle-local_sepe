<?php

declare(strict_types=1);

namespace Sepe\Repository;

use PDO;
use Sepe\Domain\Center;

final class SqliteCenterRepository implements CenterRepositoryInterface
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly Center $seed,
    ) {
    }

    public function find(): ?Center
    {
        $map = $this->allConfig();
        if ($map === []) {
            $this->save($this->seed);

            return $this->seed;
        }

        return new Center(
            origen: $map['origen_centro'] ?? $this->seed->origen,
            codigo: $map['codigo_centro'] ?? $this->seed->codigo,
            nombre: $map['nombre_centro'] ?? $this->seed->nombre,
            urlPlataforma: $map['url_plataforma'] ?? $this->seed->urlPlataforma,
            urlSeguimiento: $map['url_seguimiento'] ?? $this->seed->urlSeguimiento,
            telefono: $map['telefono'] ?? $this->seed->telefono,
            email: $map['email'] ?? $this->seed->email,
        );
    }

    public function save(Center $center): void
    {
        $values = [
            'origen_centro' => $center->origen,
            'codigo_centro' => $center->codigo,
            'nombre_centro' => $center->nombre,
            'url_plataforma' => $center->urlPlataforma,
            'url_seguimiento' => $center->urlSeguimiento,
            'telefono' => $center->telefono,
            'email' => $center->email,
        ];
        $stmt = $this->pdo->prepare(
            'INSERT INTO local_sepe_config (name, value) VALUES (:name, :value)
             ON CONFLICT(name) DO UPDATE SET value = excluded.value'
        );
        foreach ($values as $name => $value) {
            $stmt->execute(['name' => $name, 'value' => $value]);
        }
    }

    /**
     * @return array<string, string>
     */
    private function allConfig(): array
    {
        $rows = $this->pdo->query('SELECT name, value FROM local_sepe_config')->fetchAll();
        $map = [];
        foreach ($rows as $row) {
            $map[(string) $row['name']] = (string) $row['value'];
        }

        return $map;
    }
}
