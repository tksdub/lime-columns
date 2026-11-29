<?php
declare(strict_types=1);

namespace LimeColumns\Contracts;

use LimeColumns\Column\ColumnRegistry;

defined('ABSPATH') || exit;

/** 他プラグインとの連携。available() が true のときだけ列タイプを登録する。 */
interface Integration
{
    public function id(): string;

    public function available(): bool;

    public function register(ColumnRegistry $types): void;

    /**
     * 一覧画面の定義を差し替え・追加する（標準列が特殊なプラグイン向け）。不要ならそのまま返す。
     * @param list<ListScreen> $screens
     * @return list<ListScreen>
     */
    public function listScreens(array $screens): array;
}
