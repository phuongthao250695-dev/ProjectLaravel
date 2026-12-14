<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

/**
 * Xử lý tham số phân trang dùng chung cho mọi Controller.
 * Cấu hình tại config/pagination.php.
 */
trait HandlesPagination
{
    /**
     * Lấy per_page hợp lệ từ request.
     * Giá trị không nằm trong whitelist (vd: 7, 1000, "abc") sẽ trả về giá trị mặc định.
     */
    protected function resolvePerPage(Request $request): int
    {
        $default = (int) config('pagination.default_per_page', 10);
        $options = array_map('intval', config('pagination.per_page_options', [$default]));
        $value = filter_var(
            $request->input(config('pagination.per_page_param', 'per_page')),
            FILTER_VALIDATE_INT
        );

        return in_array($value, $options, true) ? $value : $default;
    }

    /**
     * Query parameters cần giữ lại trên link phân trang:
     * các điều kiện lọc có giá trị + per_page.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    protected function paginationQuery(array $filters, int $perPage): array
    {
        $filters = array_filter($filters, fn ($value) => $value !== null && $value !== '');

        // return $filters + [config('pagination.per_page_param', 'per_page') => $perPage];
        return [config('pagination.per_page_param', 'per_page') => $perPage];
    }
}
