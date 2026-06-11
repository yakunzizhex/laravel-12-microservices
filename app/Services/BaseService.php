<?php

namespace App\Services;

/**
 * Base Service class for implementing business logic
 * All microservice specific services should extend this class
 */
abstract class BaseService
{
    /**
     * Get the repository instance
     */
    abstract protected function getRepository();

    /**
     * Handle any common service logic
     */
}
