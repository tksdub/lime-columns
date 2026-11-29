<?php
declare(strict_types=1);

namespace LimeColumns\Integrations\WooCommerce;

use LimeColumns\Column\AbstractColumnType;
use LimeColumns\Column\Column;
use LimeColumns\Contracts\ListScreen;
use LimeColumns\Formatter\Format;
use LimeColumns\Support\Access;

defined('ABSPATH') || exit;

/** 商品の情報を出す列: 価格・通常価格・セール価格・SKU・在庫数・在庫状態・商品タイプ・おすすめ。値は WooCommerce の公開 API から取る。 */
final class ProductField extends AbstractColumnType
{
    public const KINDS = ['price', 'regular_price', 'sale_price', 'sku', 'stock_qty', 'stock_status', 'product_type', 'featured'];

    public function __construct(private readonly string $kind)
    {
        if (!in_array($kind, self::KINDS, true)) {
            throw new \InvalidArgumentException('Unknown product field: ' . esc_html($kind));
        }
    }

    public function id(): string { return 'woo_' . $this->kind; }

    public function label(): string
    {
        return match ($this->kind) {
            'price' => __('Price', 'lime-columns'),
            'regular_price' => __('Regular price', 'lime-columns'),
            'sale_price' => __('Sale price', 'lime-columns'),
            'sku' => __('SKU', 'lime-columns'),
            'stock_qty' => __('Stock quantity', 'lime-columns'),
            'stock_status' => __('Stock status', 'lime-columns'),
            'product_type' => __('Product type', 'lime-columns'),
            'featured' => __('Featured', 'lime-columns'),
        };
    }

    public function group(): string { return 'WooCommerce'; }

    public function supports(ListScreen $screen): bool { return $screen->key() === 'post:product'; }

    public function capabilities(): array
    {
        return self::caps(sort: $this->sortArgs(new Column('x', $this->id(), '')) !== null, search: $this->kind === 'sku');
    }

    public function sortArgs(Column $column): ?array
    {
        return match ($this->kind) {
            'price' => ['meta_key' => '_price', 'orderby' => 'meta_value_num'],
            'regular_price' => ['meta_key' => '_regular_price', 'orderby' => 'meta_value_num'],
            'sale_price' => ['meta_key' => '_sale_price', 'orderby' => 'meta_value_num'],
            'sku' => ['meta_key' => '_sku', 'orderby' => 'meta_value'],
            'stock_qty' => ['meta_key' => '_stock', 'orderby' => 'meta_value_num'],
            'stock_status' => ['meta_key' => '_stock_status', 'orderby' => 'meta_value'],
            default => null,
        };
    }

    public function searchMetaKeys(Column $column): array
    {
        return $this->kind === 'sku' ? ['_sku'] : [];
    }

    /** CSV 等で使う値。価格は数値のまま、状態・タイプは表示名にする。 */
    public function value(Column $column, int $id): string
    {
        $p = Access::canRead($id) ? wc_get_product($id) : null;
        if (!$p instanceof \WC_Product) {
            return '';
        }
        return match ($this->kind) {
            'price' => (string) $p->get_price(),
            'regular_price' => (string) $p->get_regular_price(),
            'sale_price' => (string) $p->get_sale_price(),
            'sku' => (string) $p->get_sku(),
            'stock_qty' => $p->managing_stock() ? (string) $p->get_stock_quantity() : '',
            'stock_status' => (string) (wc_get_product_stock_status_options()[$p->get_stock_status()] ?? $p->get_stock_status()),
            'product_type' => (string) (wc_get_product_types()[$p->get_type()] ?? $p->get_type()),
            'featured' => $p->is_featured() ? __('Yes', 'lime-columns') : __('No', 'lime-columns'),
        };
    }

    public function render(Column $column, int $id): string
    {
        $p = Access::canRead($id) ? wc_get_product($id) : null;
        if ($p instanceof \WC_Product && $this->kind === 'price') {
            $html = $p->get_price_html(); // セール時は元の価格を打ち消し線で併記する
            return $html !== '' ? wp_kses($html, Format::allowedHtml()) : Format::EMPTY_HTML;
        }
        if ($p instanceof \WC_Product && in_array($this->kind, ['regular_price', 'sale_price'], true)) {
            $v = $this->value($column, $id);
            return $v === '' ? Format::EMPTY_HTML : wp_kses(wc_price((float) $v), Format::allowedHtml());
        }
        return parent::render($column, $id);
    }
}
