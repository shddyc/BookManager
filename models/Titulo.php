<?php
declare(strict_types=1);

final class Titulo
{
    public function __construct(private PDO $db)
    {
    }

    public function getAll(): array
    {
        $statement = $this->db->query(
            'SELECT t.*, p.nombre_pub
             FROM titulos t
             LEFT JOIN publicadores p ON p.id_pub = t.id_pub
             ORDER BY t.titulo'
        );
        return $statement->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM titulos WHERE id_titulo = :id');
        $statement->execute(['id' => $id]);
        $title = $statement->fetch();

        return $title === false ? null : $title;
    }

    public function getPublishers(): array
    {
        $statement = $this->db->query('SELECT id_pub, nombre_pub FROM publicadores ORDER BY nombre_pub');
        return $statement->fetchAll();
    }

    public function create(array $data): void
    {
        $title = $this->validate($data);
        $statement = $this->db->prepare(
            'INSERT INTO titulos (id_titulo, titulo, tipo, id_pub, precio, avance, total_ventas, notas, fecha_pub, contrato)
             VALUES (:id, :title, :type, :publisher, :price, :advance, :sales, :notes, :published_at, :contract)'
        );
        $statement->execute($title);
    }

    public function update(string $id, array $data): bool
    {
        $title = $this->validate($data);
        unset($title['id']);
        $title['current_id'] = $id;

        $statement = $this->db->prepare(
            'UPDATE titulos
             SET titulo = :title, tipo = :type, id_pub = :publisher, precio = :price,
                 avance = :advance, total_ventas = :sales, notas = :notes,
                 fecha_pub = :published_at, contrato = :contract
             WHERE id_titulo = :current_id'
        );
        $statement->execute($title);

        return $statement->rowCount() > 0;
    }

    public function delete(string $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM titulos WHERE id_titulo = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    private function validate(array $data): array
    {
        $id = posted_string($data, 'id_titulo');
        $title = posted_string($data, 'titulo');
        $type = posted_string($data, 'tipo');
        $publisher = posted_string($data, 'id_pub');
        $notes = posted_string($data, 'notas');
        $publishedAtInput = posted_string($data, 'fecha_pub');
        $contract = posted_string($data, 'contrato');

        if ($id === '' || $title === '' || $type === '' || $publisher === '' || $publishedAtInput === '') {
            throw new InvalidArgumentException('Completa los campos obligatorios del título.');
        }
        if (mb_strlen($id) > 6 || mb_strlen($title) > 60 || mb_strlen($type) > 15 || mb_strlen($notes) > 255) {
            throw new InvalidArgumentException('Uno o más campos superan la longitud permitida.');
        }
        if (!in_array($contract, ['0', '1'], true)) {
            throw new InvalidArgumentException('Selecciona un valor válido para el contrato.');
        }

        $price = $this->optionalNumber($data, 'precio', false);
        $advance = $this->optionalNumber($data, 'avance', false);
        $salesInput = posted_string($data, 'total_ventas');
        $sales = null;
        if ($salesInput !== '') {
            if (filter_var($salesInput, FILTER_VALIDATE_INT) === false || (int) $salesInput < 0) {
                throw new InvalidArgumentException('El total de ventas debe ser un entero no negativo.');
            }
            $sales = (int) $salesInput;
        }

        $date = DateTime::createFromFormat('Y-m-d\TH:i', $publishedAtInput);
        $dateErrors = DateTime::getLastErrors();
        if ($date === false || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))) {
            throw new InvalidArgumentException('Indica una fecha de publicación válida.');
        }

        $publisherStatement = $this->db->prepare('SELECT 1 FROM publicadores WHERE id_pub = :id');
        $publisherStatement->execute(['id' => $publisher]);
        if ($publisherStatement->fetchColumn() === false) {
            throw new InvalidArgumentException('Selecciona una editorial válida.');
        }

        return [
            'id' => $id,
            'title' => $title,
            'type' => $type,
            'publisher' => $publisher,
            'price' => $price,
            'advance' => $advance,
            'sales' => $sales,
            'notes' => $notes,
            'published_at' => $date->format('Y-m-d H:i:s'),
            'contract' => $contract,
        ];
    }

    private function optionalNumber(array $data, string $field, bool $integer): int|float|null
    {
        $value = posted_string($data, $field);
        if ($value === '') {
            return null;
        }
        if (!is_numeric($value) || (float) $value < 0 || ($integer && filter_var($value, FILTER_VALIDATE_INT) === false)) {
            throw new InvalidArgumentException('El precio y el avance deben ser números no negativos.');
        }

        return $integer ? (int) $value : (float) $value;
    }
}