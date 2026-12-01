import { extend } from 'flarum/common/extend';
import app from 'flarum/forum/app';
import Icon from 'flarum/common/components/Icon';
import DiscussionListItem, { DiscussionListItemStatsItem } from 'flarum/forum/components/DiscussionListItem';
import type Discussion from 'flarum/common/models/Discussion';

export default function addReadTimeStat() {
  extend(DiscussionListItem.prototype, 'statsItems', function (items) {
    const discussion = this.attrs.discussion as Discussion & {
      estimatedReadingTime: () => number | null;
    };

    const minutes = discussion.estimatedReadingTime();

    if (!minutes) {
      return;
    }

    items.add(
      'readTime',
      <DiscussionListItemStatsItem
        className="DiscussionListItem-readTime"
        icon={<Icon name="far fa-clock" />}
        label={app.translator.trans('andrexdd-read-time.forum.discussion_list.read_time_label', { count: minutes })}
        a11yLabel={app.translator.trans('andrexdd-read-time.forum.discussion_list.read_time_a11y_label', { count: minutes })}
      />,
      60
    );
  });
}
