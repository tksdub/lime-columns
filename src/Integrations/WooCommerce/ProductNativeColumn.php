<?php
declare(strict_types=1);

namespace LimeColumns\Integrations\WooCommerce;

use LimeColumns\Column\AbstractColumnType;
use LimeColumns\Column\Column;
use LimeColumns\Contracts\ListScreen;

defined('ABSPATH') || exit;

/** WooCommerce が商品一覧に追加する標準の列（画像・商品名）。描画は WooCommerce に任せ、ラベル・順序・幅のみ管理する。 */
final class ProductNativeColumn extends AbstractColumnType
{
    public function __construct(private readonly string $key)
    {
        if (!in_array($key, ['thumb', 'name'], true)) {
            throw new \InvalidArgumentException('Unknown product column: ' . esc_html($key));
        }
    }

    public function id(): string { return 'woo_' . $this->key; }
    public function label(): string { return $this->key === 'thumb' ? __('Image', 'lime-columns') : __('Product name', 'lime-columns'); }
    public function group(): string { return 'WooCommerce'; }
    public function nativeKey(): ?string { return $this->key; }

    public function supports(ListScreen $screen): bool { return $screen->key() === 'post:product'; }

    public function capabilities(): array { return self::caps(sort: $this->key === 'name'); }

    public function sortArgs(Column $column): ?array
    {
        return $this->key === 'name' ? ['orderby' => 'title'] : null;
    }

    public function value(Column $column, int $id): string
    {
        return $this->key === 'name' ? (string) get_the_title($id) : '';
    }
}
