<?php

namespace App\Repositories\V1;

use App\Models\V1\User;
use Illuminate\Pagination\LengthAwarePaginator;
use MongoDB\BSON\ObjectId;

class UserRepository
{
    public function __construct(protected User $model)
    {
    }

    /**
     * Create a new user.
     */
    public function create(array $data): User
    {
        return $this->model->create($data);
    }

    /**
     * Find a user by ID.
     */
    public function findById(string $id): ?User
    {
        return $this->model->find($id);
    }

    /**
     * Find a user by email.
     */
    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    /**
     * Update a user.
     */
    public function update(User $user, array $data): bool
    {
        return $user->update($data);
    }

    /**
     * Delete a user.
     */
    public function delete(User $user): bool
    {
        return $user->delete();
    }

    /**
     * Get all users with pagination.
     */
    public function getAllPaginated(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->query();

        // Apply search filter
        if (isset($filters['search']) && !empty($filters['search'])) {
            $query->searchByNameOrEmail($filters['search']);
        }

        // Apply status filter
        if (isset($filters['status']) && !empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Apply role filter
        if (isset($filters['role']) && !empty($filters['role'])) {
            $query->byRole($filters['role']);
        }

        // Apply sorting
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($perPage);
    }

    /**
     * Get active users.
     */
    public function getActiveUsers(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->active()->get();
    }

    /**
     * Get users by role.
     */
    public function getUsersByRole(string $role): \Illuminate\Database\Eloquent\Collection
    {
        return $this->model->byRole($role)->get();
    }

    /**
     * Check if email exists.
     */
    public function emailExists(string $email, ?string $excludeId = null): bool
    {
        $query = $this->model->where('email', $email);
        
        if ($excludeId) {
            $query->where('_id', '!=', new ObjectId($excludeId));
        }

        return $query->exists();
    }
} 