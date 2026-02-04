import './bootstrap';
import { createApp } from 'vue';
import PurchaseForm from './components/PurchaseForm.vue';

const app = createApp({});
app.component('purchase-form', PurchaseForm);
app.mount('#vuePurchaseApp');
