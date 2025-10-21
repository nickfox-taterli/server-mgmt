<template>
    <div class="container mx-auto p-6 max-w-7xl">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">资产列表</h1>
            <a href="/assets/create" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                添加新资产
            </a>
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
                                    <a v-if="asset.provider.url" 
                                       :href="asset.provider.url" 
                                       target="_blank" 
                                       class="text-sm text-blue-600 hover:text-blue-800 hover:underline transition-colors">
                                        {{ asset.provider.name }}
                                    </a>
                                    <span v-else class="text-sm text-gray-900">
                                        {{ asset.provider.name }}
                                    </span>
                                </div>
                                <div v-if="asset.providerAccount" class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-gray-700">账号:</span>
                                    <span class="text-sm text-gray-900">{{ asset.providerAccount.account_name }}</span>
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
                                <span class="text-sm font-medium" :class="getDaysUntilDueClass(getDaysUntilDue(asset.subscription.next_due_date))">
                                    {{ formatDate(asset.subscription.next_due_date) }}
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
        }
    }
}
</script>

<style scoped>
.container {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}
</style>
