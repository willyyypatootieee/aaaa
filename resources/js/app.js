import { initConfirmations } from './modules/confirmations';
import { initSurprise } from './modules/surprise';
import { initNavigation } from './modules/navigation';

function initPage() {
    initConfirmations();
    initSurprise();
}

initPage();
initNavigation(initPage);
