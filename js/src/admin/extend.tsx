import Extend from 'flarum/common/extenders';
import app from 'flarum/admin/app';

import commonExtend from '../common/extend';

export default [
  ...commonExtend,

  new Extend.Admin()
    .setting(
      () => ({
        setting: 'andrexdd-read-time.words_per_minute',
        type: 'number',
        label: app.translator.trans('andrexdd-read-time.admin.settings.words_per_minute_label'),
        help: app.translator.trans('andrexdd-read-time.admin.settings.words_per_minute_help'),
      }),
      100
    )
    .setting(
      () => ({
        setting: 'andrexdd-read-time.minimum_word_count',
        type: 'number',
        label: app.translator.trans('andrexdd-read-time.admin.settings.minimum_word_count_label'),
        help: app.translator.trans('andrexdd-read-time.admin.settings.minimum_word_count_help'),
      }),
      90
    ),
];
