<?php

/**
 * @link https://www.humhub.org/
 * @copyright Copyright (c) 2017 HumHub GmbH & Co. KG
 * @license https://www.humhub.com/licences
 *
 */

namespace humhub\modules\wiki\tests\codeception\unit;

use humhub\modules\content\notifications\ContentCreatedNotification;
use humhub\modules\notification\models\Notification;
use humhub\modules\space\models\Membership;
use humhub\modules\space\models\Space;
use humhub\modules\user\models\User;
use humhub\modules\user\notifications\MentionedNotification;
use humhub\modules\wiki\models\forms\PageEditForm;
use tests\codeception\_support\HumHubDbTestCase;

class WikiTest extends HumHubDbTestCase
{
    public function testMentionedSubscriberGetsOnlyTheMentionOnPageCreation(): void
    {
        $this->becomeUser('Admin');
        $space = Space::findOne(1);
        $subscriber = User::findOne(3);
        Membership::updateAll(['send_notifications' => 1], ['space_id' => $space->id, 'user_id' => $subscriber->id]);

        $form = (new PageEditForm(['container' => $space]))->forPage(null, 'Wiki notification test');
        $form->isPublic = true;
        $form->revision->content = 'Hello [](mention:' . $subscriber->guid . ')';
        $this->assertTrue($form->save());

        $notifications = Notification::find()
            ->where(['user_id' => $subscriber->id, 'content_id' => $form->page->content->id])
            ->andWhere(['class' => [MentionedNotification::class, ContentCreatedNotification::class]])
            ->select('class')
            ->column();
        $this->assertSame([MentionedNotification::class], $notifications);
    }
}
