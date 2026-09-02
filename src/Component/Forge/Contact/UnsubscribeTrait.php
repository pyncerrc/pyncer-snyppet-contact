<?php
namespace Pyncer\Snyppet\Contact\Component\Forge\Contact;

use Pyncer\App\Identifier as ID;
use Pyncer\Snyppet\Contact\Table\Contact\Profile\ProfileMapper as ContactProfileMapper;

use function Pyncer\date_time as pyncer_date_time;

trait UnsubscribeTrait
{

    protected function unsubscribeEmail(
        int $contactId,
        string $email,
    ): void
    {
        $connection = $this->get(ID::DATABASE);

        $mapper = new ContactProfileMapper($connection);

        $result = $mapper->selectAllByEmail(
            $contactId,
            $email,
        );

        foreach ($result as $model) {
            if (!$model->getEmailVerified()) {
                continue;
            }

            $model->setEmailVerified(false);

            $model->setUpdateDateTime(pyncer_date_time());

            if (!$model->getPhoneVerified()) {
                $model->setEnabled(false);
            }

            $mapper->replace($model);
        }
    }

    protected function unsubscribePhone(
        int $contactId,
        string $phone,
    ): void
    {
        $connection = $this->get(ID::DATABASE);

        $mapper = new ContactProfileMapper($connection);

        $result = $mapper->selectAllByEmail(
            $contactId,
            $phone,
        );

        foreach ($result as $model) {
            if (!$model->getPhoneVerified()) {
                continue;
            }

            $model->setPhoneVerified(false);

            $model->setUpdateDateTime(pyncer_date_time());

            if (!$model->getEmailVerified()) {
                $model->setEnabled(false);
            }

            $mapper->replace($model);
        }
    }
}
