<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreUserRequest;
use App\Http\Requests\V1\UpdateUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Services\V1\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as Http;

class UserController extends Controller
{
    public function __construct(protected UserService $userService)
    {
    }

    /**
     * Display a listing of the users.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $filters = $request->only(['search', 'status', 'role', 'sort_by', 'sort_order']);

        $users = $this->userService->getAllUsers($perPage, $filters);

        return response()->api(
            code: Http::HTTP_OK,
            status: 'success',
            message: 'Users retrieved successfully',
            data: UserResource::collection($users),
            pagination: [
                'current_page' => $users->currentPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
                'last_page' => $users->lastPage(),
                'from' => $users->firstItem(),
                'to' => $users->lastItem(),
            ],
            meta: [
                'filters' => $filters,
                'has_more_pages' => $users->hasMorePages(),
            ]
        );
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->createUser($request->validated());

        return response()->api(
            code: Http::HTTP_CREATED,
            status: 'success',
            message: 'User created successfully',
            data: new UserResource($user)
        );
    }

    /**
     * Display the specified user.
     */
    public function show(string $id): JsonResponse
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            return response()->api(
                code: Http::HTTP_NOT_FOUND,
                status: 'error',
                message: 'User not found'
            );
        }

        return response()->api(
            code: Http::HTTP_OK,
            status: 'success',
            message: 'User retrieved successfully',
            data: new UserResource($user)
        );
    }

    /**
     * Update the specified user in storage.
     */
    public function update(UpdateUserRequest $request, string $id): JsonResponse
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            return response()->api(
                code: Http::HTTP_NOT_FOUND,
                status: 'error',
                message: 'User not found'
            );
        }

        $updated = $this->userService->updateUser($user, $request->validated());

        if (!$updated) {
            return response()->api(
                code: Http::HTTP_INTERNAL_SERVER_ERROR,
                status: 'error',
                message: 'Failed to update user'
            );
        }

        return response()->api(
            code: Http::HTTP_OK,
            status: 'success',
            message: 'User updated successfully',
            data: new UserResource($user->fresh())
        );
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            return response()->api(
                code: Http::HTTP_NOT_FOUND,
                status: 'error',
                message: 'User not found'
            );
        }

        $deleted = $this->userService->deleteUser($user);

        if (!$deleted) {
            return response()->api(
                code: Http::HTTP_INTERNAL_SERVER_ERROR,
                status: 'error',
                message: 'Failed to delete user'
            );
        }

        return response()->api(
            code: Http::HTTP_OK,
            status: 'success',
            message: 'User deleted successfully'
        );
    }

    /**
     * Get active users.
     */
    public function active(): JsonResponse
    {
        $users = $this->userService->getActiveUsers();

        return response()->api(
            code: Http::HTTP_OK,
            status: 'success',
            message: 'Active users retrieved successfully',
            data: UserResource::collection($users),
            meta: [
                'count' => $users->count(),
                'type' => 'active_users'
            ]
        );
    }

    /**
     * Get users by role.
     */
    public function byRole(string $role): JsonResponse
    {
        $users = $this->userService->getUsersByRole($role);

        return response()->api(
            code: Http::HTTP_OK,
            status: 'success',
            message: "Users with role '{$role}' retrieved successfully",
            data: UserResource::collection($users),
            meta: [
                'count' => $users->count(),
                'role' => $role,
                'type' => 'users_by_role'
            ]
        );
    }

    /**
     * Change user status.
     */
    public function changeStatus(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|string|in:active,inactive,pending'
        ]);

        $user = $this->userService->getUserById($id);

        if (!$user) {
            return response()->api(
                code: Http::HTTP_NOT_FOUND,
                status: 'error',
                message: 'User not found'
            );
        }

        $updated = $this->userService->changeUserStatus($user, $request->status);

        if (!$updated) {
            return response()->api(
                code: Http::HTTP_INTERNAL_SERVER_ERROR,
                status: 'error',
                message: 'Failed to change user status'
            );
        }

        return response()->api(
            code: Http::HTTP_OK,
            status: 'success',
            message: 'User status changed successfully',
            data: new UserResource($user->fresh()),
            meta: [
                'previous_status' => $user->status,
                'new_status' => $request->status,
                'type' => 'status_change'
            ]
        );
    }
} 