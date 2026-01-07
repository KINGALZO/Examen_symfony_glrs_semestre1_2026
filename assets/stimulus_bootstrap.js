import { startStimulusApp } from '@symfony/stimulus-bundle';
import RvFormController from './controllers/rv_form_controller';

const app = startStimulusApp();
// register any custom, 3rd party controllers here
app.register('rv-form', RvFormController);
