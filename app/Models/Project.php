<?php
namespace App\Models;

use Core\Database\Model;

class Project extends Model
{
    protected static string $table = 'projects';

    public function __construct(
        public string $name,
        public ?int $id = null,
        public string $created_at = '',
    ) {}

    protected static function hydrate(array $data): static
    {
        return new static(
            name: $data['name'],
            id: (int) $data['id'],
            created_at: $data['created_at'] ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }
}
