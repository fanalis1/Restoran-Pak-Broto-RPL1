/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');

window.Vue = require('vue').default;

import { BootstrapVue, IconsPlugin } from 'bootstrap-vue'
import VueSweetalert2 from 'vue-sweetalert2';
import Multiselect from 'vue-multiselect'
import DatePicker from 'vue2-datepicker';

// import 'bootstrap/dist/css/bootstrap.css'
import 'bootstrap-vue/dist/bootstrap-vue.css'
import 'sweetalert2/dist/sweetalert2.min.css';
import 'vue-multiselect/dist/vue-multiselect.min.css'
import 'vue2-datepicker/index.css';

Vue.component('date-picker', DatePicker)
Vue.use(VueSweetalert2);
Vue.use(BootstrapVue)
Vue.use(IconsPlugin)
Vue.component('multiselect', Multiselect)
Vue.use(require('vue-moment'));

/**
 * The following block of code may be used to automatically register your
 * Vue components. It will recursively scan this directory for the Vue
 * components and automatically register them with their "basename".
 *
 * Eg. ./components/ExampleComponent.vue -> <example-component></example-component>
 */

// const files = require.context('./', true, /\.vue$/i)
// files.keys().map(key => Vue.component(key.split('/').pop().split('.')[0], files(key).default))

Vue.component('index-pegawai', require('./components/Pegawai/IndexPegawai.vue').default);
Vue.component('form-pegawai', require('./components/Pegawai/FormPegawai.vue').default);
Vue.component('form-ubah-password', require('./components/Pegawai/FormUbahPassword.vue').default);

Vue.component('index-bahan-baku', require('./components/BahanBaku/IndexBahanBaku.vue').default);
Vue.component('form-bahan-baku', require('./components/BahanBaku/FormBahanBaku.vue').default);

Vue.component('index-menu', require('./components/Menu/IndexMenu.vue').default);
Vue.component('form-menu', require('./components/Menu/FormMenu.vue').default);

Vue.component('index-transaksi', require('./components/Transaksi/IndexTransaksi.vue').default);
Vue.component('form-transaksi', require('./components/Transaksi/FormTransaksi.vue').default);
Vue.component('bayar-transaksi', require('./components/Transaksi/BayarTransaksi.vue').default);
Vue.component('detail-transaksi', require('./components/Transaksi/DetailTransaksi.vue').default);

Vue.component('index-laporan-stock-opname', require('./components/LaporanStockOpname/IndexLaporanStockOpname.vue').default);

Vue.component('index-laporan-transaksi', require('./components/LaporanTransaksi/IndexLaporanTransaksi.vue').default);

/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

const app = new Vue({
    el: '#wrapper',
});
