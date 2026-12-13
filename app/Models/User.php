<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;


/**
 * Lưu ý bảo mật: "role" KHÔNG nằm trong Fillable.
 * Nếu cho phép mass assignment, kẻ tấn công có thể gửi thêm
 * role=admin trong form đăng ký và tự nâng quyền.
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Giá trị mặc định khi tạo model mới (khớp với default trong migration).
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => 'user',
    ];

    // Casts trong Laravel Eloquent Model là cơ chế tự động ép kiểu (chuyển đổi) dữ liệu của các thuộc tính (attribute) sang kiểu dữ liệu mong muốn khi đọc ra hoặc lưu vào database
    #[\Override]
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'status' => 'boolean',
        ];
    }

    #[\NoDiscard('Kết quả kiểm tra quyền phải được dùng trong điều kiện.')]
    public function hasRole(UserRole $role): bool
    {
        return $this->role === $role;
    }

    #[\NoDiscard('Kết quả kiểm tra quyền phải được dùng trong điều kiện.')]
    public function isAdmin(): bool
    {
        return $this->hasRole(UserRole::Admin);
    }

    public function teacher(): bool
    {
        return $this->hasOne(Teacher::class);
    }

    public function getListUser(): array
    {

        $users = DB::table('users as u')
            ->select(
                'u.id',
                'u.name',
                'u.email',
                'u.role',
                'u.status',
                't.id as teacher_id',
                't.user_id',
                't.teacher_code',
                't.full_name',
                't.date_of_birth',
                't.gender',
                't.phone',
                't.address',
                't.employment_date',
                't.resignation_date'
            )
            ->leftJoin('teachers as t', 'u.id', '=', 't.user_id')
            ->where('u.status', 0)
            ->get();

        if (!empty($users)) {
            $users = $users->map(fn($item) => (array) $item)->toArray();
        }

        return $users;

    }

    /**
     * Tìm kiếm danh sách user theo điều kiện.
     * Mỗi điều kiện chỉ được áp dụng khi parameter có giá trị (dùng when()).
     *
     * @param  array<string, mixed>  $params  name, email, role, status, teacher_code, employment_date
     */
    public function searchListUser(array $params = []): array
    {
        $filled = fn(string $key): bool => isset($params[$key]) && $params[$key] !== '';

        return DB::table('users as u')
            ->select(
                'u.id',
                'u.name',
                'u.email',
                'u.role',
                'u.status',
                't.id as teacher_id',
                't.user_id',
                't.teacher_code',
                't.full_name',
                't.date_of_birth',
                't.gender',
                't.phone',
                't.address',
                't.employment_date',
                't.resignation_date'
            )
            ->leftJoin('teachers as t', 'u.id', '=', 't.user_id')
            ->when($filled('name'), fn($q) => $q->where('u.name', 'like', '%' . $params['name'] . '%'))
            ->when($filled('email'), fn($q) => $q->where('u.email', 'like', '%' . $params['email'] . '%'))
            ->when($filled('role'), fn($q) => $q->where('u.role', $params['role']))
            ->when($filled('status'), fn($q) => $q->where('u.status', (int) $params['status']))
            ->when($filled('teacher_code'), fn($q) => $q->where('t.teacher_code', 'like', '%' . $params['teacher_code'] . '%'))
            ->when($filled('employment_date'), fn($q) => $q->whereDate('t.employment_date', $params['employment_date']))
            ->where('u.status', 0)
            ->orderBy('u.id')
            ->get()
            ->map(fn($item) => (array) $item)
            ->toArray();
    }
}
