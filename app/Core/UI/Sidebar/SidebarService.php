<?php

namespace App\Core\UI\Sidebar;

class SidebarService
{
    protected array $groups = [];

    public function registerGroup(string $title, array $items, ?string $permission = null, int $order = 99): void
    {
        $this->groups[] = [
            'title' => $title,
            'items' => $items,
            'permission' => $permission,
            'order' => $order,
        ];

        // Sort groups by order
        usort($this->groups, fn ($a, $b) => $a['order'] <=> $b['order']);
    }

    public function getGroups(): array
    {
        return $this->groups;
    }
}
