<?php

namespace App\Repositories;

/**
 * Base Repository class for data access logic
 * All data repositories should extend this class
 */
abstract class BaseRepository
{
    /**
     * Get the model instance
     */
    abstract public function getModel();

    /**
     * Find by ID
     */
    public function find($id)
    {
        return $this->getModel()->find($id);
    }

    /**
     * Get all records
     */
    public function getAll()
    {
        return $this->getModel()->all();
    }

    /**
     * Create a new record
     */
    public function create(array $data)
    {
        return $this->getModel()->create($data);
    }

    /**
     * Update a record
     */
    public function update($id, array $data)
    {
        $model = $this->find($id);
        if ($model) {
            $model->update($data);
        }
        return $model;
    }

    /**
     * Delete a record
     */
    public function delete($id)
    {
        $model = $this->find($id);
        if ($model) {
            $model->delete();
            return true;
        }
        return false;
    }
}
