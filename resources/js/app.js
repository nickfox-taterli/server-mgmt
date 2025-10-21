import './bootstrap';
import { createApp } from 'vue';
import AssetList from './components/AssetList.vue';

const app = createApp(AssetList);

app.mount('#app');
