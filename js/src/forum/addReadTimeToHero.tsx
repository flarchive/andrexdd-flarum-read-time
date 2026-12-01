import { extend } from 'flarum/common/extend';
import app from 'flarum/forum/app';
import Icon from 'flarum/common/components/Icon';
import DiscussionHero from 'flarum/forum/components/DiscussionHero';
import type Discussion from 'flarum/common/models/Discussion';

export default function addReadTimeToHero() {
  extend(DiscussionHero.prototype, 'items', function (items) {
    const discussion = this.attrs.discussion as Discussion & {
      estimatedReadingTime: () => number | null;
    };

    const minutes = discussion.estimatedReadingTime();

    if (!minutes) {
      return;
    }

    items.add(
      'readTime',
      <span className="DiscussionHero-readTime">
        <Icon name="far fa-clock" />
        {app.translator.trans('andrexdd-read-time.forum.hero.read_time_label', { count: minutes })}
      </span>,
      5
    );
  });
}
