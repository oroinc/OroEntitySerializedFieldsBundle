<?php

namespace Oro\Bundle\EntitySerializedFieldsBundle\Tests\Functional\Environment;

use Doctrine\DBAL\Schema\Schema;
use Oro\Bundle\EntityExtendBundle\EntityConfig\ExtendScope;
use Oro\Bundle\EntitySerializedFieldsBundle\Migration\Extension\SerializedFieldsExtensionAwareInterface;
use Oro\Bundle\EntitySerializedFieldsBundle\Migration\Extension\SerializedFieldsExtensionAwareTrait;
use Oro\Bundle\MigrationBundle\Migration\Migration;
use Oro\Bundle\MigrationBundle\Migration\QueryBag;

/**
 * Adds an auditable serialized field to TestAuditDataOwner entity to use in functional tests.
 */
class AddSerializedFieldToTestAuditDataOwnerMigration implements
    Migration,
    SerializedFieldsExtensionAwareInterface
{
    use SerializedFieldsExtensionAwareTrait;

    #[\Override]
    public function up(Schema $schema, QueryBag $queries)
    {
        $this->serializedFieldsExtension->addSerializedField(
            $schema->getTable('oro_test_dataaudit_owner'),
            'serializedStringProperty',
            'string',
            [
                'extend' => ['owner' => ExtendScope::OWNER_CUSTOM],
                'dataaudit' => ['auditable' => true],
            ]
        );
    }
}
