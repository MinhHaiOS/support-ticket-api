<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements BaseRepositoryInterface
{
    /**
     * Helper to get the model instance.
     *
     * @return Model
     */
    abstract public function getModel(): Model;

    /**
     * Get all models.
     *
     * @param array<string> $columns
     * @return Collection<int, Model>
     */
    public function all(array $columns = ['*']): Collection
    {
        return $this->getModel()->all($columns);
    }

    /**
     * Find a model by its primary key.
     *
     * @param int|string $id
     * @param array<string> $columns
     * @return Model|null
     */
    public function find(int|string $id, array $columns = ['*']): ?Model
    {
        return $this->getModel()->find($id, $columns);
    }

    /**
     * Create a new model instance.
     *
     * @param array<string, mixed> $attributes
     * @return Model
     */
    public function create(array $attributes): Model
    {
        return $this->getModel()->create($attributes);
    }

    /**
     * Update the model instance.
     *
     * @param int|string $id
     * @param array<string, mixed> $attributes
     * @return bool
     */
    public function update(int|string $id, array $attributes): bool
    {
        $model = $this->find($id);

        if ($model) {
            return $model->update($attributes);
        }

        return false;
    }

    /**
     * Delete the model instance.
     *
     * @param int|string $id
     * @return bool
     */
    public function delete(int|string $id): bool
    {
        $model = $this->find($id);

        if ($model) {
            return $model->delete();
        }

        return false;
    }
}
