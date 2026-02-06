<?php

namespace App\Core\UI\Sidebar;

class SidebarItem
{
    public string $title;

    public ?string $route;

    public ?string $icon;

    public array $children;

    public ?string $permission;

    public string $id;

    public bool $isActive;

    public function __construct(
        string $title,
        ?string $route = null,
        ?string $icon = null,
        array $children = [],
        ?string $permission = null,
        ?string $id = null
    ) {
        $this->title = $title;
        $this->route = $route;
        $this->icon = $icon;
        $this->children = $children;
        $this->permission = $permission;
        $this->id = $id ?? \Illuminate\Support\Str::slug($title);
        $this->isActive = $this->checkActive();
    }

    protected function checkActive(): bool
    {
        if ($this->route && \Illuminate\Support\Facades\Route::is($this->route.'*')) {
            return true;
        }

        foreach ($this->children as $child) {
            if ($child->isActive) {
                return true;
            }
        }

        return false;
    }
}
