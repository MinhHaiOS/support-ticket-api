<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    /**
     * Get all models.
     *
     * @param  array<string>  $columns
     * @return Collection<int, Model>
     */
    public function all(array $columns = ['*']): Collection;

    /**
     * Find a model by its primary key.
     *
     * @param  array<string>  $columns
     */
    public function find(int|string $id, array $columns = ['*']): ?Model;

    /**
     * Create a new model instance.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function create(array $attributes): Model;

    /**
     * Update the model instance.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function update(int|string $id, array $attributes): bool;

    /**
     * Delete the model instance.
     */
    public function delete(int|string $id): bool;
}
