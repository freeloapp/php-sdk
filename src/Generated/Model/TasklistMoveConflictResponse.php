<?php

/**
 * @generated Auto-generated from OpenAPI spec — do not edit manually.
 * @see scripts/generate-models.php
 */

declare(strict_types=1);

namespace Freelo\Sdk\Generated\Model;

/**
 * TasklistMoveConflictResponse model.
 */
class TasklistMoveConflictResponse
{
    public function __construct(
        public readonly array $errors = [],
        public readonly array $conflictingTasks = [],
        public readonly array $usersLosingAccess = [],
        /** @var array<string, mixed> */
        public readonly array $data = [],
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            errors: isset($data['errors']) && is_array($data['errors'])
                ? $data['errors'] : [],
            conflictingTasks: isset($data['conflicting_tasks']) && is_array($data['conflicting_tasks'])
                ? $data['conflicting_tasks'] : [],
            usersLosingAccess: isset($data['users_losing_access']) && is_array($data['users_losing_access'])
                ? $data['users_losing_access'] : [],
            data: $data,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->data;
    }
}
