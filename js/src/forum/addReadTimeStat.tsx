import { extend } from 'flarum/common/extend';
import app from 'flarum/forum/app';
import Icon from 'flarum/common/components/Icon';
import DiscussionListItem from 'flarum/forum/components/DiscussionListItem';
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
      <span className="DiscussionListItem-stat DiscussionListItem-readTime">
        <Icon name="far fa-clock" />
        <span className="DiscussionListItem-stat-label">
          {app.translator.trans('andrexdd-read-time.forum.discussion_list.read_time_label', { count: minutes })}
        </span>
      </span>,
      60
    );
  });
}
