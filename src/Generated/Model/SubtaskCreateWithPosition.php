<?php

/**
 * @generated Auto-generated from OpenAPI spec — do not edit manually.
 * @see scripts/generate-models.php
 */

declare(strict_types=1);

namespace Freelo\Sdk\Generated\Model;

/**
 * SubtaskCreateWithPosition model.
 */
class SubtaskCreateWithPosition
{
    public function __construct(
        public readonly string $name,
        public readonly ?\DateTimeImmutable $dueDate = null,
        public readonly ?\DateTimeImmutable $dueDateEnd = null,
        public readonly ?int $worker = null,
        public readonly ?string $priorityEnum = null,
        public readonly array $comment = [],
        public readonly array $labels = [],
        public readonly array $trackingUsersIds = [],
        public readonly ?bool $notifyAuthor = null,
        public readonly ?int $position = null,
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
            name: (string) ($data['name'] ?? ''),
            dueDate: \Freelo\Sdk\Internal\DateTimeParser::parseDateTime($data['due_date'] ?? null),
            dueDateEnd: \Freelo\Sdk\Internal\DateTimeParser::parseDateTime($data['due_date_end'] ?? null),
            worker: isset($data['worker']) ? (int) $data['worker'] : null,
            priorityEnum: isset($data['priority_enum']) ? (string) $data['priority_enum'] : null,
            comment: isset($data['comment']) && is_array($data['comment'])
                ? $data['comment'] : [],
            labels: isset($data['labels']) && is_array($data['labels'])
                ? $data['labels'] : [],
            trackingUsersIds: isset($data['tracking_users_ids']) && is_array($data['tracking_users_ids'])
                ? $data['tracking_users_ids'] : [],
            notifyAuthor: isset($data['notify_author']) ? (bool) $data['notify_author'] : null,
            position: isset($data['position']) ? (int) $data['position'] : null,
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
