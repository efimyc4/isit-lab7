<?php
declare(strict_types=1);

namespace App\Models;

class LessonRepository
{
    private string $file;

    public function __construct()
    {
        $this->file = BASE_PATH . '/storage/lessons.json';
    }

    public function all(): array
    {
        return json_decode(file_get_contents($this->file), true) ?? [];
    }

    public function find(int $id): ?array
    {
        foreach ($this->all() as $lesson) {
            if ((int) $lesson['id'] === $id) {
                return $lesson;
            }
        }
        return null;
    }

    public function byGroup(int $groupId): array
    {
        return array_values(array_filter(
            $this->all(),
            fn($l) => (int) $l['group_id'] === $groupId
        ));
    }

    public function add(array $data): array
    {
        $lessons = $this->all();
        $ids = array_column($lessons, 'id');
        $lesson = ['id' => ($ids ? max($ids) : 0) + 1] + $data;
        $lessons[] = $lesson;
        $this->save($lessons);
        return $lesson;
    }

    public function update(int $id, array $data): ?array
    {
        $lessons = $this->all();
        foreach ($lessons as &$lesson) {
            if ((int) $lesson['id'] === $id) {
                $lesson = array_merge($lesson, $data);
                $this->save($lessons);
                return $lesson;
            }
        }
        return null;
    }

    public function delete(int $id): bool
    {
        $lessons = $this->all();
        $filtered = array_values(array_filter($lessons, fn($l) => (int) $l['id'] !== $id));
        if (count($filtered) === count($lessons)) {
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
