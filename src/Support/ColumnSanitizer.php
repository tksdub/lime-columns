<?php
declare(strict_types=1);

namespace LimeColumns\Support;

use LimeColumns\Column\Column;
use LimeColumns\Contracts\ColumnType;

defined('ABSPATH') || exit;

/** 保存する列の値を、列タイプの宣言に合わせて検査する（設定画面の保存とインポートで共通）。 */
final class ColumnSanitizer
{
    /**
     * @param array<string,string> $keep 選択肢にまだ無くても引き継ぐ設定（設定名 => 形式の正規表現）。
     */
    public static function sanitize(Column $col, ColumnType $type, string $name, array $keep = []): Column
    {
        $caps = $type->capabilities();
        $settings = self::settings($type, $col->settings);
        foreach ($keep as $key => $pattern) {
            $v = $col->settings[$key] ?? null;
            if (is_string($v) && preg_match($pattern, $v) === 1) {
                $settings[$key] = $v;
            }
        }
        return new Column(
            name: $name,
            type: $type->id(),
            label: wp_kses($col->label, ['span' => ['class' => true, 'title' => true], 'strong' => [], 'em' => [], 'br' => []]),
            width: is_numeric($col->width) ? (string) $col->width : '',
            widthUnit: $col->widthUnit,
            sort: $col->sort && $caps['sort'],
            search: $col->search && $caps['search'],
            export: $col->export && $caps['export'],
            settings: $settings,
        );
    }

    /**
     * 型が宣言した設定項目だけを、型に応じてサニタイズして残す。
     * @param array<string,mixed> $in
     * @return array<string,mixed>
     */
    private static function settings(ColumnType $type, array $in): array
    {
        $out = [];
        foreach ($type->fields() as $f) {
            if (!array_key_exists($f['name'], $in) || !is_scalar($in[$f['name']])) {
                continue;
            }
            $v = $in[$f['name']];
            $out[$f['name']] = match ($f['type']) {
                'number' => (int) $v,
                'checkbox' => (bool) $v,
                'select' => isset($f['options'][(string) $v]) ? (string) $v : (string) ($f['default'] ?? ''),
                default => sanitize_text_field((string) $v),
            };
        }
        if (!empty($in['edit'])) {
            $out['edit'] = true;
        }
        return $out;
    }
}
