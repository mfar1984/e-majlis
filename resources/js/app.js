import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import camera from './camera';
import { drape } from './drape';
import { buybar, copy, counter, gather, queue, stage, voice } from './widgets';
import { playOnView, riseOnView } from './motion';

Alpine.plugin(collapse);
Object.entries({ buybar, camera, copy, counter, drape, gather, queue, stage, voice }).forEach(([name, data]) => Alpine.data(name, data));

riseOnView();
playOnView();
Alpine.start();
