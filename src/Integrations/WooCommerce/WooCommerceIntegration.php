<?php
declare(strict_types=1);

namespace LimeColumns\Integrations\WooCommerce;

use LimeColumns\Column\ColumnRegistry;
use LimeColumns\Contracts\Integration;
use LimeColumns\ListScreen\PostListScreen;

defined('ABSPATH') || exit;

/** WooCommerce の商品一覧向けの列タイプと、商品一覧の標準列（画像・商品名）を提供する。 */
final class WooCommerceIntegration implements Integration
{
    public function id(): string { return 'woocommerce'; }

    public function available(): bool
    {
        return class_exists('WooCommerce') && function_exists('wc_get_product');
    }

    public function register(ColumnRegistry $types): void
    {
        $types->add(new ProductNativeColumn('thumb'))->add(new ProductNativeColumn('name'));
        foreach (ProductField::KINDS as $kind) {
            $types->add(new ProductField($kind));
        }
    }

    public function listScreens(array $screens): array
    {
        $out = [];
        $woo = [];
        foreach ($screens as $s) {
            $key = $s->key();
            if ($key === 'post:shop_coupon' || ($key === 'post:shop_order' && self::hposEnabled())) {
                continue; // クーポンは未対応、HPOS の注文は投稿の一覧ではないため、設定の対象から外す
            }
            if ($s instanceof PostListScreen && $key === 'post:product' && ($pt = get_post_type_object('product'))) {
                // 標準の「タイトル」列を「商品名」列に置き換えているため、専用の定義に差し替え、WooCommerce のグループにまとめる。
                $woo[] = new ProductListScreen($pt);
                continue;
            }
            $out[] = $s;
        }
        return array_merge($out, $woo); // サイドメニューでは、メディア・ユーザーの後ろに並べる
    }

    /** 注文を専用テーブル（HPOS）に保存しているか。 */
    private static function hposEnabled(): bool
    {
        return class_exists(\Automattic\WooCommerce\Utilities\OrderUtil::class)
            && \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled();
    }
}
