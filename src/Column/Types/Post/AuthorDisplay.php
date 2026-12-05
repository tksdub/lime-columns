<?php
declare(strict_types=1);

namespace LimeColumns\Column\Types\Post;

use LimeColumns\Column\AbstractColumnType;
use LimeColumns\Column\Column;
use LimeColumns\Support\SearchClause;

defined('ABSPATH') || exit;

/** 投稿者を任意のプロパティ（ログイン名等）で表示する列。 */
final class AuthorDisplay extends AbstractColumnType
{
    private const PROPERTIES = ['display_name', 'user_login', 'user_email', 'nickname', 'ID'];
    private const PRIVATE_PROPERTIES = ['user_login', 'user_email'];

    public function id(): string { return 'author_display'; }
    public function label(): string { return __('Author (custom display)', 'lime-columns'); }
    protected function objectTypes(): array { return ['post', 'media']; }

    public function fields(): array
    {
        return [
            ['name' => 'property', 'label' => __('Display as', 'lime-columns'), 'type' => 'select', 'default' => 'display_name',
                'options' => ['display_name' => __('Display name', 'lime-columns'), 'user_login' => __('User login', 'lime-columns'), 'user_email' => __('Email', 'lime-columns'), 'nickname' => __('Nickname', 'lime-columns'), 'ID' => 'ID']],
            ['name' => 'link', 'label' => __('Link to', 'lime-columns'), 'type' => 'select', 'default' => 'edit_user',
                'options' => ['none' => __('None', 'lime-columns'), 'edit_user' => __('Edit user', 'lime-columns'), 'author_posts' => __('Posts by author', 'lime-columns')]],
        ];
    }

    public function capabilities(): array { return self::caps(sort: true, search: true); }
    public function searchClause(Column $column, string $term): ?string { return SearchClause::author($term); }
    public function sortArgs(Column $column): ?array { return ['orderby' => 'author']; }

    public function value(Column $column, int $id): string
    {
        $uid = (int) get_post_field('post_author', $id);
        $user = $uid ? get_userdata($uid) : false;
        if (!$user) {
            return '';
        }
        $property = (string) $column->setting('property', 'display_name');
        if (!in_array($property, self::PROPERTIES, true)) {
            $property = 'display_name'; // 保存値がどうであれ、決めた項目以外（パスワードなど）は出さない
        }
        // メールアドレスとログイン名は、ユーザーを管理できる人と本人にだけ出す。
        if (in_array($property, self::PRIVATE_PROPERTIES, true) && !current_user_can('list_users') && !current_user_can('edit_user', $uid)) {
            return '';
        }
        return (string) $user->{$property};
    }

    public function render(Column $column, int $id): string
    {
        $text = $this->value($column, $id);
        if ($text === '') {
            return parent::render($column, $id);
        }
        $uid = (int) get_post_field('post_author', $id);
        $url = match ((string) $column->setting('link', 'edit_user')) {
            'edit_user' => current_user_can('edit_user', $uid) ? get_edit_user_link($uid) : '',
            'author_posts' => add_query_arg(['post_type' => get_post_type($id), 'author' => $uid], admin_url('edit.php')),
            default => '',
        };
        return $url ? sprintf('<a href="%s">%s</a>', esc_url($url), esc_html($text)) : esc_html($text);
    }
}
