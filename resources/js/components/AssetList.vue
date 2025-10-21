<template>
    <div class="container mx-auto p-6 max-w-6xl">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">资产列表</h1>
            <a href="/assets/create" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                添加新资产
            </a>
        </div>

        <!-- 加载状态 -->
        <div v-if="loading" class="text-center py-8">
            <p class="text-gray-600">加载中...</p>
        </div>

        <!-- 错误消息 -->
        <div v-if="errorMessage" class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ errorMessage }}
        </div>

        <!-- 资产列表 -->
        <div v-if="!loading && !errorMessage" class="space-y-4">
            <div v-if="assets.length === 0" class="text-center py-8 bg-gray-50 rounded-lg">
                <p class="text-gray-600">暂无资产记录</p>
                <a href="/assets/create" class="inline-block mt-4 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    添加第一个资产
                </a>
            </div>

            <div v-for="asset in assets" :key="asset.id" class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">{{ asset.name }}</h3>
                        <span class="inline-block px-2 py-1 text-sm rounded" :class="getTypeClass(asset.type)">
                            {{ getTypeLabel(asset.type) }}
                        </span>
                    </div>
                    <div class="text-right text-sm text-gray-600">
                        <p>创建时间: {{ formatDate(asset.created_at) }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- 基本信息 -->
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-2">基本信息</h4>
                        <p v-if="asset.purpose" class="text-sm text-gray-600">用途: {{ asset.purpose }}</p>
                        <p v-if="asset.notes" class="text-sm text-gray-600">备注: {{ asset.notes }}</p>
                    </div>

                    <!-- 供应商信息 -->
                    <div v-if="asset.provider">
                        <h4 class="font-semibold text-gray-700 mb-2">供应商信息</h4>
                        <p class="text-sm text-gray-600">供应商: {{ asset.provider.name }}</p>
                        <p v-if="asset.providerAccount" class="text-sm text-gray-600">账号: {{ asset.providerAccount.account_name }}</p>
                        <p v-if="asset.region" class="text-sm text-gray-600">地区: {{ asset.region.name }} ({{ asset.region.code }})</p>
                    </div>

                    <!-- 规格信息 -->
                    <div v-if="hasSpecs(asset)">
                        <h4 class="font-semibold text-gray-700 mb-2">规格信息</h4>
                        <div v-if="asset.serverSpec" class="text-sm text-gray-600">
                            <p>CPU: {{ asset.serverSpec.vcpu }}核</p>
                            <p>内存: {{ asset.serverSpec.ram_mb }}MB</p>
                            <p>磁盘: {{ asset.serverSpec.disk_gb }}GB</p>
                        </div>
                        <div v-else-if="asset.hostingSpec" class="text-sm text-gray-600">
                            <p>磁盘空间: {{ asset.hostingSpec.disk_mb }}MB</p>
                            <p>带宽: {{ asset.hostingSpec.bandwidth_gb }}GB</p>
                            <p v-if="asset.hostingSpec.panel">控制面板: {{ asset.hostingSpec.panel }}</p>
                        </div>
                        <div v-else-if="asset.emailSpec" class="text-sm text-gray-600">
                            <p>邮箱配额: {{ asset.emailSpec.mailbox_quota_mb }}MB</p>
                        </div>
                    </div>
                </div>

                <!-- IP地址信息 -->
                <div v-if="asset.ipAddresses && asset.ipAddresses.length > 0" class="mt-4">
                    <h4 class="font-semibold text-gray-700 mb-2">IP地址</h4>
                    <div class="flex flex-wrap gap-2">
                        <span v-for="ip in asset.ipAddresses" :key="ip.id" 
                              class="px-2 py-1 bg-gray-100 text-sm rounded">
                            {{ ip.address }} <span v-if="ip.is_primary" class="text-blue-600">(主)</span>
                        </span>
                    </div>
                </div>

                <!-- IP块信息 -->
                <div v-if="asset.ipBlocks && asset.ipBlocks.length > 0" class="mt-4">
                    <h4 class="font-semibold text-gray-700 mb-2">IP块</h4>
                    <div class="flex flex-wrap gap-2">
                        <span v-for="block in asset.ipBlocks" :key="block.id" 
                              class="px-2 py-1 bg-gray-100 text-sm rounded">
                            {{ block.cidr }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'AssetList',
    data() {
        return {
            assets: [],
            loading: false,
            errorMessage: ''
        }
    },
    mounted() {
        this.loadAssets();
    },
    methods: {
        async loadAssets() {
            this.loading = true;
            this.errorMessage = '';
            
            try {
                const response = await window.axios.get('/api/assets');
                this.assets = response.data;
            } catch (error) {
                if (error.response) {
                    this.errorMessage = error.response.data.error || error.response.data.message || '加载失败';
                } else if (error.request) {
                    this.errorMessage = '网络错误: 无法连接到服务器';
                } else {
                    this.errorMessage = '网络错误: ' + error.message;
                }
            } finally {
                this.loading = false;
            }
        },
        
        getTypeLabel(type) {
            const labels = {
                'server': '服务器',
                'hosting': '虚拟主机',
                'email': '邮箱服务',
                'ip_blocks': 'IP地址块'
            };
            return labels[type] || type;
        },
        
        getTypeClass(type) {
            const classes = {
                'server': 'bg-blue-100 text-blue-800',
                'hosting': 'bg-green-100 text-green-800',
                'email': 'bg-yellow-100 text-yellow-800',
                'ip_blocks': 'bg-purple-100 text-purple-800'
            };
            return classes[type] || 'bg-gray-100 text-gray-800';
        },
        
        formatDate(dateString) {
            if (!dateString) return '';
            const date = new Date(dateString);
            return date.toLocaleDateString('zh-CN') + ' ' + date.toLocaleTimeString('zh-CN');
        },
        
        hasSpecs(asset) {
            return asset.serverSpec || asset.hostingSpec || asset.emailSpec;
        }
    }
}
</script>

<style scoped>
.container {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}
</style>
