<?php
declare(strict_types=1);

namespace LimeColumns\ListScreen;

use LimeColumns\Contracts\Integration;
use LimeColumns\Contracts\ListScreen;

defined('ABSPATH') || exit;

final class ListScreenRegistry
{
    /** @var array<string, ListScreen>|null */
    private ?array $screens = null;

    /** @param list<Integration> $integrations */
    public function __construct(private readonly array $integrations = [])
    {
    }

    /** @return array<string, ListScreen> */
    public function all(): array
    {
        if ($this->screens === null) {
            $list = [];
            foreach (get_post_types(['show_ui' => true], 'objects') as $pt) {
                if (!in_array($pt->name, ['attachment', 'wp_block'], true)) {
                    $list[] = new PostListScreen($pt);
                }
            }
            $list[] = new MediaListScreen();
            $list[] = new UserListScreen();
            foreach ($this->integrations as $integration) {
                $list = $integration->listScreens($list);
            }
            /** @var ListScreen[] $list */
            $list = apply_filters('lime_columns/list_screens', $list);
            $this->screens = [];
            foreach ($list as $s) {
                $this->screens[$s->key()] = $s;
            }
        }
        return $this->screens;
    }

    public function get(string $key): ?ListScreen
    {
        return $this->all()[$key] ?? null;
    }

    public function forScreen(\WP_Screen $screen): ?ListScreen
    {
        foreach ($this->all() as $s) {
            if ($s->matches($screen)) {
                return $s;
            }
        }
        return null;
    }
}
