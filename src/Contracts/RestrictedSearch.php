<?php
declare(strict_types=1);

namespace LimeColumns\Contracts;

defined('ABSPATH') || exit;

/**
 * searchClause() が投稿の中身（メタ値など）を調べる列タイプの目印。
 * 他人の投稿を編集できないユーザーの検索では、中身を閲覧できる投稿だけに条件を適用する。
 */
interface RestrictedSearch
{
}
