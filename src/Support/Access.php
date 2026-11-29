<?php
declare(strict_types=1);

namespace LimeColumns\Support;

defined('ABSPATH') || exit;

/**
 * 一覧のセル・CSV に値を出してよいかの判定。
 * 一覧画面には、閲覧権限のない投稿（他人の下書きなど）も行として並ぶため、中身を出す列はここで確認する。
 */
final class Access
{
    /** その投稿を閲覧できるか。 */
    public static function canRead(int $postId): bool
    {
        $post = get_post($postId);
        if (!$post) {
            return false;
        }
        $status = get_post_status_object((string) get_post_status($post));
        return ($status !== null && $status->public)
            || current_user_can('read_post', $postId)
            || current_user_can('edit_post', $postId);
    }

    /** 本文・メタ値などの中身を見せてよいか。パスワード保護された投稿は、編集権限も必要。 */
    public static function canViewContent(int $postId): bool
    {
        $post = get_post($postId);
        if (!$post || !self::canRead($postId)) {
            return false;
        }
        return $post->post_password === '' || current_user_can('edit_post', $postId);
    }
}
