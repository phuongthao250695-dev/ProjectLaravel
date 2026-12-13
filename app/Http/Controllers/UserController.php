<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class UserController extends Controller
{
    protected $users;
    public function __construct()
    {
        $this->users = new User();
    }
    /**
     * Hiển thị list user
     */
    public function index(Request $request): View
    {
        $list = $this->users->getListUser();
        $res = [
            'users' => $list
        ];
        return view('users.index', $res);
    }

    /**
     * AJAX Search / Reset Search.
     * Reset gửi tất cả field rỗng => không áp dụng điều kiện nào.
     * Trả về JSON chứa HTML của partial danh sách user.
     */
    public function search(Request $request): JsonResponse
    {
        // Request AJAX nên nếu validate lỗi, Laravel tự trả JSON 422.
        $params = $request->validate([
            'name'            => ['nullable', 'string', 'max:255'],
            'email'           => ['nullable', 'string', 'max:255'],
            'role'            => ['nullable', Rule::enum(UserRole::class)],
            'status'          => ['nullable', 'in:0,1'],
            'teacher_code'    => ['nullable', 'string', 'max:50'],
            'employment_date' => ['nullable', 'date'],
        ]);

        try {
            $users = $this->users->searchListUser($params);

            return response()->json([
                'success' => true,
                'total'   => count($users),
                'message' => count($users) === 0 ? 'No users found.' : null,
                'html'    => view('users.partials.user-list', ['users' => $users])->render(),
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while searching users. Please try again.',
            ], 500);
        }
    }

}
