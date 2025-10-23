<template>
    <div class="container mx-auto p-6 max-w-7xl">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">资产列表</h1>
            <a href="/assets/create" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                添加新资产
            </a>
        </div>

        <!-- 搜索和筛选区域 -->
        <div class="mb-6 space-y-4">
            <!-- 搜索框 -->
            <div class="relative">
                <input 
                    v-model="searchQuery" 
                    @input="onSearchInput"
                    type="text" 
                    placeholder="搜索资产名称、用途、备注、供应商或IP地址..." 
                    class="w-full px-4 py-3 pl-12 pr-4 text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <div v-if="searchQuery" class="absolute inset-y-0 right-0 flex items-center pr-3">
                    <button @click="clearSearch" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- 筛选器 -->
            <div class="bg-white p-4 rounded-lg border border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">筛选条件</h3>
                    <button 
                        @click="toggleFilters" 
                        class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        {{ showFilters ? '收起筛选' : '展开筛选' }}
                        <svg class="w-4 h-4 inline ml-1" :class="{'rotate-180': showFilters}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                </div>

                <div v-show="showFilters" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- 资产类型 -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">资产类型</label>
                        <select 
                            v-model="filters.type" 
                            @change="onFilterChange"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">全部类型</option>
                            <option v-for="type in filterOptions.types" :key="type.value" :value="type.value">
                                {{ type.label }}
                            </option>
                        </select>
                    </div>

                    <!-- 供应商 -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">供应商</label>
                        <select 
                            v-model="filters.provider_id" 
                            @change="onFilterChange"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">全部供应商</option>
                            <option v-for="provider in filterOptions.providers" :key="provider.id" :value="provider.id">
                                {{ provider.name }}
                            </option>
                        </select>
                    </div>

                    <!-- 地区 -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">地区</label>
                        <select 
                            v-model="filters.region_id" 
                            @change="onFilterChange"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">全部地区</option>
                            <option v-for="region in filterOptions.regions" :key="region.id" :value="region.id">
                                {{ region.name }} ({{ region.code }})
                            </option>
                        </select>
                    </div>

                    <!-- 服务器内存筛选 -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">最小内存 (MB)</label>
                        <input 
                            v-model.number="filters.min_ram_mb" 
                            @input="onFilterChange"
                            type="number" 
                            placeholder="例如: 1024"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- 服务器硬盘筛选 -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">最小硬盘 (GB)</label>
                        <input 
                            v-model.number="filters.min_disk_gb" 
                            @input="onFilterChange"
                            type="number" 
                            placeholder="例如: 20"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- 虚拟主机磁盘空间筛选 -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">最小虚拟主机磁盘 (MB)</label>
                        <input 
                            v-model.number="filters.min_hosting_disk_mb" 
                            @input="onFilterChange"
                            type="number" 
                            placeholder="例如: 1024"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- 虚拟主机带宽筛选 -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">最小虚拟主机带宽 (GB)</label>
                        <input 
                            v-model.number="filters.min_hosting_bandwidth_gb" 
                            @input="onFilterChange"
                            type="number" 
                            placeholder="例如: 100"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- 清除筛选按钮 -->
                    <div class="flex items-end">
                        <button 
                            @click="clearFilters" 
                            class="w-full px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                            清除筛选
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 加载状态 -->
        <div v-if="loading" class="text-center py-8">
            <p class="text-gray-600">加载中...</p>
        </div>

        <!-- 错误消息 -->
        <div v-if="errorMessage" class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            {{ errorMessage }}
        </div>

        <!-- 资产列表 -->
        <div v-if="!loading && !errorMessage" class="space-y-6">
            <div v-if="assets.length === 0" class="text-center py-12 bg-gray-50 rounded-lg border-2 border-dashed border-gray-300">
                <p class="text-gray-600 text-lg">暂无资产记录</p>
                <a href="/assets/create" class="inline-block mt-4 px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                    添加第一个资产
                </a>
            </div>

            <div v-for="asset in assets" :key="asset.id" class="bg-white rounded-xl shadow-sm border border-gray-200 hover:shadow-md transition-shadow">
                <!-- 卡片头部 -->
                <div class="p-6 border-b border-gray-100">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-xl font-semibold text-gray-900">{{ asset.name }}</h3>
                                <span class="inline-flex items-center px-3 py-1 text-sm font-medium rounded-full" :class="getTypeClass(asset.type)">
                                    {{ getTypeLabel(asset.type) }}
                                </span>
                            </div>
                            <div class="flex items-center gap-4 text-sm text-gray-500">
                                <span>创建时间: {{ formatDate(asset.created_at) }}</span>
                                <span v-if="asset.updated_at && asset.updated_at !== asset.created_at">
                                    更新时间: {{ formatDate(asset.updated_at) }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button @click="editAsset(asset)" 
                                    class="px-3 py-2 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                编辑
                            </button>
                            <button @click="deleteAsset(asset)" 
                                    class="px-3 py-2 bg-red-500 text-white text-sm rounded-lg hover:bg-red-600 transition-colors flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                删除
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 卡片内容 -->
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- 基础信息 -->
                        <div class="space-y-3">
                            <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">基础信息</h4>
                            <div class="space-y-2">
                                <div class="flex items-start">
                                    <span class="text-sm font-medium text-gray-700 w-12">用途:</span>
                                    <span class="text-sm" :class="asset.purpose ? 'text-gray-900' : 'text-gray-400 italic'">
                                        {{ asset.purpose || '未填写用途' }}
                                    </span>
                                </div>
                                <div class="flex items-start">
                                    <span class="text-sm font-medium text-gray-700 w-12">备注:</span>
                                    <span class="text-sm" :class="asset.notes ? 'text-gray-900' : 'text-gray-400 italic'">
                                        {{ asset.notes || '未填写备注' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- 供应商信息 -->
                        <div class="space-y-3">
                            <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">供应商信息</h4>
                            <div class="space-y-2" v-if="asset.provider">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-gray-700">名称:</span>
                                    <a v-if="asset.provider.website" 
                                       :href="asset.provider.website" 
                                       target="_blank" 
                                       class="text-sm text-blue-600 hover:text-blue-800 hover:underline transition-colors">
                                        {{ asset.provider.name }}
                                    </a>
                                    <span v-else class="text-sm text-gray-900">
                                        {{ asset.provider.name }}
                                    </span>
                                </div>
                                <div v-if="asset.provider_account" class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-gray-700">账号:</span>
                                    <span class="text-sm text-gray-900">{{ asset.provider_account.account_name }}</span>
                                </div>
                                <div v-if="asset.region" class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-gray-700">地区:</span>
                                    <span class="text-sm text-gray-900">{{ asset.region.name }} ({{ asset.region.code }})</span>
                                </div>
                            </div>
                            <div v-else class="text-sm text-gray-400 italic">未关联供应商</div>
                        </div>

                        <!-- 规格信息 -->
                        <div class="space-y-3">
                            <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wider">规格信息</h4>
                            <div class="space-y-2">
                                <!-- 服务器规格 -->
                                <div v-if="asset.server_spec" class="text-sm space-y-1">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">CPU:</span>
                                        <span class="font-medium text-gray-900">{{ asset.server_spec.vcpu }} 核</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">内存:</span>
                                        <span class="font-medium text-gray-900">{{ asset.server_spec.ram_mb }} MB</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">磁盘:</span>
                                        <span class="font-medium text-gray-900">{{ asset.server_spec.disk_gb }} GB</span>
                                    </div>
                                    <div v-if="asset.server_spec.bandwidth_gb" class="flex justify-between">
                                        <span class="text-gray-600">带宽:</span>
                                        <span class="font-medium text-gray-900">{{ asset.server_spec.bandwidth_gb }} GB</span>
                                    </div>
                                    <div v-if="asset.server_spec.port_mbps" class="flex justify-between">
                                        <span class="text-gray-600">端口:</span>
                                        <span class="font-medium text-gray-900">{{ asset.server_spec.port_mbps }} Mbps</span>
                                    </div>
                                </div>
                                <!-- 虚拟主机规格 -->
                                <div v-else-if="asset.hosting_spec" class="text-sm space-y-1">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">磁盘空间:</span>
                                        <span class="font-medium text-gray-900">{{ asset.hosting_spec.disk_mb }} MB</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">带宽:</span>
                                        <span class="font-medium text-gray-900">{{ asset.hosting_spec.bandwidth_gb }} GB</span>
                                    </div>
                                    <div v-if="asset.hosting_spec.panel" class="flex justify-between">
                                        <span class="text-gray-600">控制面板:</span>
                                        <span class="font-medium text-gray-900">{{ asset.hosting_spec.panel }}</span>
                                    </div>
                                    <div v-if="asset.hosting_spec.domains && asset.hosting_spec.domains.length > 0" class="flex justify-between">
                                        <span class="text-gray-600">域名:</span>
                                        <span class="font-medium text-gray-900">{{ asset.hosting_spec.domains.join(', ') }}</span>
                                    </div>
                                </div>
                                <!-- 邮箱规格 -->
                                <div v-else-if="asset.email_spec" class="text-sm space-y-1">
                                    <div v-if="asset.email_spec.mailbox_quota_mb" class="flex justify-between">
                                        <span class="text-gray-600">邮箱配额:</span>
                                        <span class="font-medium text-gray-900">{{ asset.email_spec.mailbox_quota_mb }} MB</span>
                                    </div>
                                    <div v-if="asset.email_spec.mailbox_count" class="flex justify-between">
                                        <span class="text-gray-600">邮箱数量:</span>
                                        <span class="font-medium text-gray-900">{{ asset.email_spec.mailbox_count }}</span>
                                    </div>
                                    <div v-if="asset.email_spec.forwarding_enabled" class="flex justify-between">
                                        <span class="text-gray-600">邮件转发:</span>
                                        <span class="font-medium text-gray-900">{{ asset.email_spec.forwarding_enabled ? '启用' : '禁用' }}</span>
                                    </div>
                                </div>
                                <!-- IP块规格 -->
                                <div v-else-if="asset.ip_blocks && asset.ip_blocks.length > 0" class="text-sm space-y-1">
                                    <div v-for="block in asset.ip_blocks" :key="block.id" class="flex justify-between">
                                        <span class="text-gray-600">IP块:</span>
                                        <span class="font-medium text-gray-900">{{ block.cidr }}</span>
                                    </div>
                                </div>
                                <div v-else class="text-sm text-gray-400 italic">无规格信息</div>
                            </div>
                        </div>
                    </div>

                    <!-- IP地址信息 (仅对服务器类型显示) -->
                    <div v-if="asset.type === 'server' && asset.ip_addresses && asset.ip_addresses.length > 0" class="mt-6 pt-6 border-t border-gray-100">
                        <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-3">IP地址</h4>
                        <div class="flex flex-wrap gap-2">
                            <span v-for="ip in asset.ip_addresses" :key="ip.id" 
                                  class="inline-flex items-center px-3 py-1 text-sm rounded-lg transition-all"
                                  :class="ip.is_primary ? 'bg-blue-100 text-blue-800 font-medium border border-blue-200' : 'bg-gray-100 text-gray-700'">
                                {{ ip.address }}
                                <span v-if="ip.is_primary" class="ml-1 text-xs bg-blue-600 text-white px-1.5 py-0.5 rounded">主</span>
                            </span>
                        </div>
                    </div>

                    <!-- 订阅信息 -->
                    <div v-if="asset.subscription" class="mt-6 pt-6 border-t border-gray-100">
                        <h4 class="text-sm font-semibold text-gray-900 uppercase tracking-wider mb-3">订阅信息</h4>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">到期时间:</span>
                                <span class="text-sm font-medium" :class="getDueDateClass(asset.subscription)">
                                    {{ formatDueDate(asset.subscription) }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">价格:</span>
                                <span class="text-sm font-medium text-gray-900">{{ formatPrice(asset.subscription) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">续费决定:</span>
                                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded"
                                      :class="getRenewalDecisionClass(asset.subscription.decision)">
                                    {{ getRenewalDecisionLabel(asset.subscription.decision) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 分页 -->
            <div v-if="pagination.last_page > 1" class="mt-8 flex justify-center">
                <nav class="flex items-center space-x-2">
                    <button 
                        @click="changePage(pagination.current_page - 1)"
                        :disabled="pagination.current_page <= 1"
                        class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                        上一页
                    </button>
                    
                    <div class="flex space-x-1">
                        <button 
                            v-for="page in getPageNumbers()" 
                            :key="page"
                            @click="changePage(page)"
                            :class="page === pagination.current_page ? 'bg-blue-500 text-white' : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-50'"
                            class="px-3 py-2 text-sm font-medium rounded-md">
                            {{ page }}
                        </button>
                    </div>
                    
                    <button 
                        @click="changePage(pagination.current_page + 1)"
                        :disabled="pagination.current_page >= pagination.last_page"
                        class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                        下一页
                    </button>
                </nav>
            </div>

            <!-- 分页信息 -->
            <div v-if="pagination.total > 0" class="mt-4 text-center text-sm text-gray-600">
                显示第 {{ (pagination.current_page - 1) * pagination.per_page + 1 }} - 
                {{ Math.min(pagination.current_page * pagination.per_page, pagination.total) }} 条，
                共 {{ pagination.total }} 条记录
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
            errorMessage: '',
            searchQuery: '',
            searchTimeout: null,
            showFilters: false,
            filterOptions: {
                providers: [],
                regions: [],
                types: []
            },
            filters: {
                type: '',
                provider_id: '',
                region_id: '',
                min_ram_mb: null,
                min_disk_gb: null,
                min_hosting_disk_mb: null,
                min_hosting_bandwidth_gb: null
            },
            pagination: {
                current_page: 1,
                last_page: 1,
                per_page: 10,
                total: 0
            }
        }
    },
    mounted() {
        this.loadFilterOptions();
        this.loadAssets();
    },
    methods: {
        async loadFilterOptions() {
            try {
                const response = await window.axios.get('/api/filter-options');
                this.filterOptions = response.data;
            } catch (error) {
                console.error('加载筛选选项失败:', error);
            }
        },

        async loadAssets(page = 1) {
            this.loading = true;
            this.errorMessage = '';
            
            try {
                const params = {
                    page: page,
                    per_page: this.pagination.per_page
                };
                
                // 添加搜索参数
                if (this.searchQuery) {
                    params.search = this.searchQuery;
                }
                
                // 添加筛选参数
                Object.keys(this.filters).forEach(key => {
                    if (this.filters[key] !== '' && this.filters[key] !== null && this.filters[key] !== undefined) {
                        params[key] = this.filters[key];
                    }
                });
                
                const response = await window.axios.get('/api/assets', { params });
                this.assets = response.data.data;
                this.pagination = {
                    current_page: response.data.current_page,
                    last_page: response.data.last_page,
                    per_page: response.data.per_page,
                    total: response.data.total
                };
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

        onSearchInput() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.loadAssets(1);
            }, 500);
        },

        onFilterChange() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                this.loadAssets(1);
            }, 300);
        },

        clearSearch() {
            this.searchQuery = '';
            this.loadAssets(1);
        },

        clearFilters() {
            this.filters = {
                type: '',
                provider_id: '',
                region_id: '',
                min_ram_mb: null,
                min_disk_gb: null,
                min_hosting_disk_mb: null,
                min_hosting_bandwidth_gb: null
            };
            this.loadAssets(1);
        },

        toggleFilters() {
            this.showFilters = !this.showFilters;
        },

        changePage(page) {
            this.loadAssets(page);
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
            return asset.server_spec || asset.hosting_spec || asset.email_spec;
        },
        
        getDaysUntilDueClass(days) {
            if (days === null || days === undefined) {
                return 'text-gray-500';
            }
            if (days < 0) {
                return 'text-red-600 font-semibold';
            }
            if (days === 0) {
                return 'text-red-600 font-semibold';
            }
            if (days <= 7) {
                return 'text-orange-600 font-medium';
            }
            if (days <= 30) {
                return 'text-yellow-600';
            }
            return 'text-green-600';
        },
        
        getDaysUntilDue(nextDueDate) {
            if (!nextDueDate) return null;
            const due = new Date(nextDueDate);
            const now = new Date();
            const diffTime = due - now;
            return Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        },
        
        formatPrice(subscription) {
            if (!subscription) return '';
            const price = subscription.price_cents / 100;
            const currency = subscription.currency || 'USD';
            
            let period = '';
            switch (subscription.billing_period) {
                case 'monthly':
                    period = '/月';
                    break;
                case 'yearly':
                    period = '/年';
                    break;
                case 'quarterly':
                    period = '/季度';
                    break;
                default:
                    period = '';
            }
            
            return `${currency} ${price}${period}`;
        },
        
        getRenewalDecisionLabel(decision) {
            const labels = {
                'renew': '续费',
                'cancel': '取消',
                'undecided': '未决定'
            };
            return labels[decision] || decision;
        },
        
        getRenewalDecisionClass(decision) {
            const classes = {
                'renew': 'bg-green-100 text-green-800',
                'cancel': 'bg-red-100 text-red-800',
                'undecided': 'bg-yellow-100 text-yellow-800'
            };
            return classes[decision] || 'bg-gray-100 text-gray-800';
        },

        async editAsset(asset) {
            try {
                // 跳转到编辑页面，传递资产ID
                window.location.href = `/assets/create?edit=${asset.id}`;
            } catch (error) {
                console.error('编辑失败:', error);
                this.errorMessage = '编辑失败: ' + error.message;
            }
        },

        async deleteAsset(asset) {
            if (!confirm(`确定要删除资产 "${asset.name}" 吗？此操作不可恢复。`)) {
                return;
            }

            try {
                await window.axios.delete(`/api/assets/${asset.id}`);
                
                // 从列表中移除已删除的资产
                this.assets = this.assets.filter(a => a.id !== asset.id);
                
                // 显示成功消息
                this.showSuccessMessage('资产删除成功');
            } catch (error) {
                console.error('删除失败:', error);
                if (error.response) {
                    this.errorMessage = error.response.data.error || '删除失败';
                } else {
                    this.errorMessage = '网络错误: ' + error.message;
                }
            }
        },

        showSuccessMessage(message) {
            // 创建一个临时的成功消息
            const successDiv = document.createElement('div');
            successDiv.className = 'fixed top-4 right-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg z-50';
            successDiv.textContent = message;
            document.body.appendChild(successDiv);
            
            // 3秒后移除
            setTimeout(() => {
                if (successDiv.parentNode) {
                    successDiv.parentNode.removeChild(successDiv);
                }
            }, 3000);
        },

        getPageNumbers() {
            const current = this.pagination.current_page;
            const last = this.pagination.last_page;
            const delta = 2; // 当前页前后显示的页数
            
            let range = [];
            let rangeWithDots = [];
            let l;

            for (let i = 1; i <= last; i++) {
                if (i === 1 || i === last || (i >= current - delta && i <= current + delta)) {
                    range.push(i);
                }
            }

            range.forEach((i) => {
                if (l) {
                    if (i - l === 2) {
                        rangeWithDots.push(l + 1);
                    } else if (i - l !== 1) {
                        rangeWithDots.push('...');
                    }
                }
                rangeWithDots.push(i);
                l = i;
            });

            return rangeWithDots;
        },

        formatDueDate(subscription) {
            if (!subscription) return '';
            
            // 如果是一次性付费，显示无限期
            if (subscription.billing_period === 'one_time') {
                return '无限期';
            }
            
            return this.formatDate(subscription.next_due_date);
        },

        getDueDateClass(subscription) {
            if (!subscription) return 'text-gray-500';
            
            // 如果是一次性付费，使用绿色显示
            if (subscription.billing_period === 'one_time') {
                return 'text-green-600 font-medium';
            }
            
            // 否则使用原来的逻辑
            const days = this.getDaysUntilDue(subscription.next_due_date);
            return this.getDaysUntilDueClass(days);
        }
    }
}
</script>

<style scoped>
.container {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.rotate-180 {
    transform: rotate(180deg);
}
</style>
