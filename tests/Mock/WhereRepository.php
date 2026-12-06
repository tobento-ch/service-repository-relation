<?php

/**
 * TOBENTO
 *
 * @copyright   Tobias Strub, TOBENTO
 * @license     MIT License, see LICENSE file distributed with this source code.
 * @author      Tobias Strub
 * @link        https://www.tobento.ch
 */

declare(strict_types=1);

namespace Tobento\Service\Repository\Relation\Test\Mock;

use Tobento\Service\Repository\ReadRepositoryInterface;

/**
 * A read repository limiting the entities of the given repository by the given where parameters,
 * e.g. to the published entities. Logs the called methods.
 */
class WhereRepository implements ReadRepositoryInterface
{
    /**
     * @var array<int, string> The called methods.
     */
    public array $calls = [];

    /**
     * Create a new WhereRepository.
     *
     * @param ReadRepositoryInterface $repository
     * @param array $where The where parameters, added as group to every query.
     * @param string $primaryKey
     */
    public function __construct(
        protected ReadRepositoryInterface $repository,
        protected array $where,
        protected string $primaryKey = 'id',
    ) {}

    public function findById(int|string $id): null|object
    {
        $this->calls[] = 'findById';
        return $this->repository->findOne(where: $this->where([$this->primaryKey => $id]));
    }

    public function findByIds(int|string ...$ids): iterable
    {
        $this->calls[] = 'findByIds';
        return $this->repository->findAll(where: $this->where([$this->primaryKey => ['in' => $ids]]));
    }

    public function findOne(array $where = []): null|object
    {
        $this->calls[] = 'findOne';
        return $this->repository->findOne(where: $this->where($where));
    }

    public function findAll(array $where = [], array $orderBy = [], null|int|array $limit = null): iterable
    {
        $this->calls[] = 'findAll';
        return $this->repository->findAll(where: $this->where($where), orderBy: $orderBy, limit: $limit);
    }

    public function findColumn(
        string $column,
        null|string $key = null,
        array $where = [],
        array $orderBy = [],
        null|int|array $limit = null
    ): array {
        $this->calls[] = 'findColumn';
        return $this->repository->findColumn(
            column: $column,
            key: $key,
            where: $this->where($where),
            orderBy: $orderBy,
            limit: $limit,
        );
    }

    public function count(array $where = []): int
    {
        $this->calls[] = 'count';
        return $this->repository->count(where: $this->where($where));
    }

    protected function where(array $where): array
    {
        $where[] = $this->where;
        return $where;
    }
}