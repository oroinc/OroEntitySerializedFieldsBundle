<?php

namespace Oro\Bundle\EntitySerializedFieldsBundle\Tests\Functional\DataAudit;

use Oro\Bundle\DataAuditBundle\Tests\Functional\EventListener\SendChangedEntitiesToMessageQueueExtensionTrait;
use Oro\Bundle\EntityExtendBundle\Entity\EnumOption;
use Oro\Bundle\EntityExtendBundle\Entity\Repository\EnumOptionRepository;
use Oro\Bundle\TestFrameworkBundle\Test\WebTestCase;

/**
 * @dbIsolationPerTest
 */
class SendDeletedEntitySerializedFieldsTest extends WebTestCase
{
    use SendChangedEntitiesToMessageQueueExtensionTrait;

    #[\Override]
    protected function setUp(): void
    {
        $this->initClient();
        $this->getOptionalListenerManager()->enableListener(
            'oro_dataaudit.listener.send_changed_entities_to_message_queue'
        );
    }

    public function testShouldSendAuditableSerializedFieldThatIsNotEnumAsSeparateChange(): void
    {
        $em = $this->getEntityManager();
        /** @var EnumOptionRepository $enumRepository */
        $enumRepository = $em->getRepository(EnumOption::class);
        $enum = $enumRepository->createEnumOption('audit_enum', 'enum1', 'enum1', 1);
        $em->persist($enum);

        $owner = $this->createOwner();
        $ownerId = $owner->getId();
        $owner->serializedStringProperty = 'aSerializedString';
        $owner->setEnumProperty($enum);
        $em->flush();
        self::getMessageCollector()->clear();

        $em->remove($owner);
        $em->flush();

        $message = $this->getFirstEntitiesChangedMessage();
        $this->assertEntitiesDeletedInMessageCount(1, $message);

        $deletedEntity = $message->getBody()['entities_deleted'][spl_object_hash($owner)];
        $this->assertEquals(
            [
                'serializedStringProperty' => ['aSerializedString', null],
                'id' => [$ownerId, null],
                'serialized_data' => [
                    ['enumProperty' => 'audit_enum.enum1'],
                    ['enumProperty' => null],
                ],
            ],
            $deletedEntity['change_set']
        );
    }
}
