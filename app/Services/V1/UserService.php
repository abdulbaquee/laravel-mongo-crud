<?php

namespace App\Services\V1;

use App\Models\V1\User;
use App\Repositories\V1\UserRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserService
{
    public function __construct(protected UserRepository $userRepository)
    {
    }

    /**
     * Create a new user.
     */
    public function createUser(array $data): User
    {
        // Hash the password
        $data['password'] = Hash::make($data['password']);
        
        // Set default values
        $data['status'] = $data['status'] ?? 'active';
        $data['role'] = $data['role'] ?? 'user';

        $user = $this->userRepository->create($data);

        Log::info('User created successfully', [
            'user_id' => $user->_id,
            'email' => $user->email
        ]);

        return $user;
    }

    /**
     * Get a user by ID.
     */
    public function getUserById(string $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    /**
     * Update a user.
     */
    public function updateUser(User $user, array $data): bool
    {
        // Hash password if provided
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $updated = $this->userRepository->update($user, $data);

        if ($updated) {
            Log::info('User updated successfully', [
                'user_id' => $user->_id,
                'updated_fields' => array_keys($data)
            ]);
        }

        return $updated;
    }

    /**
     * Delete a user.
     */
    public function deleteUser(User $user): bool
    {
        $deleted = $this->userRepository->delete($user);

        if ($deleted) {
            Log::info('User deleted successfully', [
                'user_id' => $user->_id,
                'email' => $user->email
            ]);
        }

        return $deleted;
    }

    /**
     * Get all users with pagination and filters.
     */
    public function getAllUsers(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->userRepository->getAllPaginated($perPage, $filters);
    }

    /**
     * Get active users.
     */
    public function getActiveUsers(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->userRepository->getActiveUsers();
    }

    /**
     * Get users by role.
     */
    public function getUsersByRole(string $role): \Illuminate\Database\Eloquent\Collection
    {
        return $this->userRepository->getUsersByRole($role);
    }

    /**
     * Check if email exists.
     */
    public function emailExists(string $email, ?string $excludeId = null): bool
    {
        return $this->userRepository->emailExists($email, $excludeId);
    }

    /**
     * Change user status.
     */
    public function changeUserStatus(User $user, string $status): bool
    {
        $updated = $this->userRepository->update($user, ['status' => $status]);

        if ($updated) {
            Log::info('User status changed', [
                'user_id' => $user->_id,
                'old_status' => $user->status,
                'new_status' => $status
            ]);
        }

        return $updated;
    }

    /**
     * Update user profile.
     */
    public function updateUserProfile(User $user, array $data): bool
    {
        // Remove sensitive fields that shouldn't be updated via profile
        unset($data['password'], $data['role'], $data['status']);

        return $this->updateUser($user, $data);
    }
} 