<?php
namespace App\Models;

use Core\Database\Model;

class Task extends Model
{
    protected static string $table = 'tasks';

    public function __construct(
        public int $project_id,
        public string $title,
        public string $due_date,
        public string $status,
        public ?int $id = null,
        public string $created_at = '',
    ) {}

    protected static function hydrate(array $data): static
    {
        return new static(
            project_id: (int) $data['project_id'],
            title: $data['title'],
            due_date: $data['due_date'],
            status: $data['status'],
            id: (int) $data['id'],
            created_at: $data['created_at'] ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'project_id' => $this->project_id,
            'title' => $this->title,
            'due_date' => $this->due_date,
            'status' => $this->status,
        ];
    }
}
