<?php
declare(strict_types=1);

namespace LimeColumns\Integrations\WooCommerce;

use LimeColumns\ListScreen\PostListScreen;

defined('ABSPATH') || exit;

/** WooCommerce の商品一覧。標準の列は、画像（thumb）・商品名（name）・日付（date）。 */
final class ProductListScreen extends PostListScreen
{
    public function group(): string { return 'WooCommerce'; }

    public function nativeColumns(): array
    {
        return [
            'thumb' => __('Image', 'lime-columns'),
            'name' => __('Product name', 'lime-columns'),
            'date' => __('Date', 'lime-columns'),
        ];
    }
}
