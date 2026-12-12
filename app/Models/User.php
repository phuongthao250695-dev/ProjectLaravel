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

    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }
}
