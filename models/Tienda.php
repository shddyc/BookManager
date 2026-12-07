<?php
declare(strict_types=1);

final class Tienda
{
    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        $statement = $this->db->query('SELECT * FROM tiendas ORDER BY nombre_tienda');
        return $statement->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM tiendas WHERE id_tienda = :id');
        $statement->execute(['id' => $id]);
        $store = $statement->fetch();

        return $store === false ? null : $store;
    }

    public function create(array $data): void
    {
        $store = $this->validate($data);
        $statement = $this->db->prepare(
            'INSERT INTO tiendas (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
             VALUES (:id, :name, :address, :city, :state, :country, :postal_code, :terms)'
        );
        $statement->execute($store);
    }

    public function update(string $id, array $data): bool
    {
        $store = $this->validate($data);
        unset($store['id']);
        $store['current_id'] = $id;

        $statement = $this->db->prepare(
            'UPDATE tiendas
             SET nombre_tienda = :name, direcc_tienda = :address, ciudad = :city,
                 estado = :state, pais = :country, cod_postal = :postal_code, terminos = :terms
             WHERE id_tienda = :current_id'
        );
        $statement->execute($store);

        return $statement->rowCount() > 0;
    }

    public function delete(string $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM tiendas WHERE id_tienda = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    private function validate(array $data): array
    {
        $store = [
            'id' => posted_string($data, 'id_tienda'),
            'name' => posted_string($data, 'nombre_tienda'),
            'address' => posted_string($data, 'direcc_tienda'),
            'city' => posted_string($data, 'ciudad'),
            'state' => posted_string($data, 'estado'),
            'country' => posted_string($data, 'pais'),
            'postal_code' => posted_string($data, 'cod_postal'),
            'terms' => posted_string($data, 'terminos'),
        ];
        $limits = [
            'id' => 4,
            'name' => 40,
            'address' => 40,
            'city' => 15,
            'state' => 2,
            'country' => 3,
            'postal_code' => 5,
            'terms' => 6,
        ];

        foreach ($store as $field => $value) {
            if ($value === '') {
                throw new InvalidArgumentException('Todos los campos de la tienda son obligatorios.');
            }
            if (mb_strlen($value) > $limits[$field]) {
                throw new InvalidArgumentException('Uno o más campos superan la longitud permitida.');
            }
        }

        return $store;
    }
}