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

namespace Tobento\Service\Repository\Relation;

use Closure;
use Tobento\Service\Repository\ReadRepositoryInterface;

/**
 * RelationInterface
 */
interface RelationInterface
{
    /**
     * Returns the name.
     *
     * @return string
     */
    public function name(): string;

    /**
     * Returns a new instance with the related repositories mapped by the given mapper,
     * e.g. wrapped in a repository limiting the related entities.
     *
     * The mapper is applied when a related repository is resolved, and the instance stays unchanged.
     * Relations without related repository return an unchanged new instance.
     *
     * @param Closure(ReadRepositoryInterface): ReadRepositoryInterface $mapper
     * @return static
     */
    public function withMappedRepository(Closure $mapper): static;
}