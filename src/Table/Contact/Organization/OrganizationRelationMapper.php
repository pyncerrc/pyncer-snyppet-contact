<?php
namespace Pyncer\Snyppet\Contact\Table\Contact\Organization;

use Pyncer\Data\Mapper\AbstractRelationMapper;
use Pyncer\Database\ConnectionInterface;

class OrganizationRelationMapper extends AbstractRelationMapper
{
    public function __construct(ConnectionInterface $connection) {
        parent::__construct($connection);
    }

    public function getTable(): string
    {
        return 'contact__organization';
    }

    public function getParentIdColumn(): string
    {
        return 'contact_id';
    }

    public function getChildIdColumn(): string
    {
        return 'organization_id';
    }
}
