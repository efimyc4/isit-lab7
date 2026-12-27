<?php
// app/Models/AttendanceRepository.php — работа с отметками посещаемости.
// Данные хранятся в storage/attendances.json.

declare(strict_types=1);

namespace App\Models;

class AttendanceRepository
{
    private string $file;

    public function __construct()
    {
        $this->file = BASE_PATH . '/storage/attendances.json';
    }

    public function all(): array
    {
        return json_decode(file_get_contents($this->file), true) ?? [];
    }

    public function find(int $id): ?array
    {
        foreach ($this->all() as $item) {
            if ((int) $item['id'] === $id) {
                return $item;
            }
        }
        return null;
    }

    public function byLesson(int $lessonId): array
    {
        return array_values(array_filter(
            $this->all(),
            fn($a) => (int) $a['lesson_id'] === $lessonId
        ));
    }

    public function add(array $data): array
    {
        $items = $this->all();
        $ids = array_column($items, 'id');
        $newId = ($ids ? max($ids) : 0) + 1;
        $item = ['id' => $newId] + $data;
        $items[] = $item;
        $this->save($items);
        return $item;
    }

    public function update(int $id, array $data): ?array
    {
        $items = $this->all();
        foreach ($items as &$item) {
            if ((int) $item['id'] === $id) {
                $item = array_merge($item, $data);
                $this->save($items);
                return $item;
            }
        }
        return null;
    }

    public function delete(int $id): bool
    {
        $items = $this->all();
        $filtered = array_values(array_filter($items, fn($a) => (int) $a['id'] !== $id));
        if (count($filtered) === count($items)) {
            return false;
        }
        $this->save($filtered);
        return true;
    }

    private function save(array $items): void
    {
        file_put_contents(
            $this->file,
            json_encode($items, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
            LOCK_EX
        );
    }
}
