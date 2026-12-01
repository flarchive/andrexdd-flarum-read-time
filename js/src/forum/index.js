import app from 'flarum/forum/app';

import addReadTimeStat from './addReadTimeStat';
import addReadTimeToHero from './addReadTimeToHero';

export { default as extend } from './extend';

app.initializers.add('andrexdd-read-time', () => {
  addReadTimeStat();
  addReadTimeToHero();
});
