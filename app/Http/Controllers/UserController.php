<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Контроллер для управления пользователями.
 *
 * @package App\Http\Controllers
 */
class UserController extends Controller
{
    /**
     * Применяет middleware авторизации и ресурсные политики.
     */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->authorizeResource(User::class, 'user');
    }

    /**
     * Получить список всех юзеров.
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Список пользователей получен',
            'data' => User::all()
        ]);
    }

    /**
     * Создать нового юзера.
     *
     * @param  StoreUserRequest  $request
     * @return JsonResponse
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user = User::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Пользователь успешно создан',
            'data' => $user
        ], 201);
    }

    /**
     * Деталка юзера.
     *
     * @param  User  $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(User $user): JsonResponse
    {
        return response()->json($user);
    }

    /**
     * Обновить данные юзера.
     *
     * @param  UpdateUserRequest  $request
     * @param  User  $user
     * @return JsonResponse
     */
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $data = $request->validated();

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Пользователь успешно обновлен',
            'data' => $user
        ]);
    }

    /**
     * Удалить юзера (soft delete).
     *
     * @param  User  $user
     * @return JsonResponse
     */
    public function destroy(User $user): JsonResponse
    {
        $user->delete();
        return response()->json([
            'success' => true,
            'message' => 'Пользователь успешно удален'
        ], 200);
    }

    /**
     * Восстановить удалённого юзера.
     *
     * @param  User  $user
     * @return JsonResponse
     */
    public function restore(User $user): JsonResponse
    {
        $user->restore();
        return response()->json([
            'success' => true,
            'message' => 'Пользователь восстановлен',
            'data' => $user
        ], 200);
    }

    /**
     * Полное удаление юзера.
     *
     * @param  User  $user
     * @return \Illuminate\Http\JsonResponse
     */
    public function forceDestroy(User $user): JsonResponse
    {
        $user->forceDelete();
        return response()->json([
            'success' => true,
            'message' => 'Пользователь удален без восстановления'
        ], 200);
    }
}
