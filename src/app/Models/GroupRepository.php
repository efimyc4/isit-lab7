<?php
declare(strict_types=1);

namespace App\Models;

class GroupRepository
{
    private string $file;

    public function __construct()
    {
        $this->file = BASE_PATH . '/storage/groups.json';
    }

    public function all(): array
    {
        return json_decode(file_get_contents($this->file), true) ?? [];
    }

    public function find(int $id): ?array
    {
        foreach ($this->all() as $group) {
            if ((int) $group['id'] === $group['id'] && (int) $group['id'] === $id) {
                return $group;
            }
        }
        return null;
    }

    public function add(array $data): array
    {
        $groups = $this->all();
        $ids = array_column($groups, 'id');
        $group = ['id' => ($ids ? max($ids) : 0) + 1] + $data;
        $groups[] = $group;
        $this->save($groups);
        return $group;
    }

    public function update(int $id, array $data): ?array
    {
        $groups = $this->all();
        foreach ($groups as &$group) {
            if ((int) $group['id'] === $id) {
                $group = array_merge($group, $data);
                $this->save($groups);
                return $group;
            }
        }
        return null;
    }

    public function delete(int $id): bool
    {
        $groups = $this->all();
        $filtered = array_values(array_filter($groups, fn($g) => (int) $g['id'] !== $id));
        if (count($filtered) === count($groups)) {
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
