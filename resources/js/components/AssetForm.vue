<template>
    <div class="container mx-auto p-6 max-w-4xl">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">添加新资产</h1>
        
        <form @submit.prevent="submitForm" class="space-y-6">
            <!-- 基本信息 -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">基本信息</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">资产类型 *</label>
                        <select v-model="form.type" @change="onTypeChange" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">请选择类型</option>
                            <option value="server">服务器</option>
                            <option value="hosting">虚拟主机</option>
                            <option value="email">邮箱服务</option>
                            <option value="ip_blocks">IP地址块</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">名称 *</label>
                        <input v-model="form.name" type="text" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">用途</label>
                        <input v-model="form.purpose" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">备注</label>
                        <input v-model="form.notes" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- 供应商信息 -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">供应商信息</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">供应商名称</label>
                        <input v-model="form.provider_name" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">供应商网站</label>
                        <input v-model="form.provider_website" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">账号名称</label>
                        <input v-model="form.account_name" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">账号备注</label>
                        <input v-model="form.account_note" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">地区代码</label>
                        <input v-model="form.region_code" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">地区名称</label>
                        <input v-model="form.region_name" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- 规格信息 -->
            <div v-if="showSpecs" class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">规格信息</h2>
                
                <!-- 服务器规格 -->
                <div v-if="form.type === 'server'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">CPU核心数</label>
                        <input v-model.number="form.specs.vcpu" type="number" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">内存 (MB)</label>
                        <input v-model.number="form.specs.ram_mb" type="number" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">磁盘 (GB)</label>
                        <input v-model.number="form.specs.disk_gb" type="number" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">带宽 (GB)</label>
                        <input v-model.number="form.specs.bandwidth_gb" type="number" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">端口速度 (Mbps)</label>
                        <input v-model.number="form.specs.port_mbps" type="number" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <!-- 虚拟主机规格 -->
                <div v-else-if="form.type === 'hosting'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">磁盘空间 (MB)</label>
                        <input v-model.number="form.specs.disk_mb" type="number" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">带宽 (GB)</label>
                        <input v-model.number="form.specs.bandwidth_gb" type="number" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">控制面板</label>
                        <input v-model="form.specs.panel" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">绑定域名 (逗号分隔)</label>
                        <input v-model="domainsText" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <!-- 邮箱服务规格 -->
                <div v-else-if="form.type === 'email'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">邮箱配额 (MB)</label>
                        <input v-model.number="form.specs.mailbox_quota_mb" type="number" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">域名 (逗号分隔)</label>
                        <input v-model="domainsText" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- IP地址 -->
            <div v-if="form.type === 'server'" class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">IP地址</h2>
                <div v-for="(ip, index) in form.ip_addresses" :key="index" class="border border-gray-200 rounded-lg p-4 mb-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">IP版本</label>
                            <select v-model="ip.version" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="4">IPv4</option>
                                <option value="6">IPv6</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">IP地址</label>
                            <input v-model="ip.address" type="text"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">网关</label>
                            <input v-model="ip.gateway" type="text"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">子网掩码</label>
                            <input v-model="ip.netmask" type="text"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">CIDR</label>
                            <input v-model="ip.cidr" type="text"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">用途</label>
                            <input v-model="ip.purpose" type="text"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">备注</label>
                            <input v-model="ip.notes" type="text"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="flex items-center">
                                <input v-model="ip.is_primary" type="checkbox" class="mr-2">
                                <span class="text-sm font-medium text-gray-700">主IP地址</span>
                            </label>
                        </div>
                    </div>
                    
                    <button type="button" @click="removeIpAddress(index)" 
                            class="mt-2 px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                        删除IP地址
                    </button>
                </div>
                
                <button type="button" @click="addIpAddress" 
                        class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    添加IP地址
                </button>
            </div>

            <!-- IP块 -->
            <div v-if="form.type === 'ip_blocks'" class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">IP块</h2>
                <div v-for="(block, index) in form.ip_blocks" :key="index" class="border border-gray-200 rounded-lg p-4 mb-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">IP版本</label>
                            <select v-model="block.version" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="4">IPv4</option>
                                <option value="6">IPv6</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">CIDR</label>
                            <input v-model="block.cidr" type="text"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">备注</label>
                            <input v-model="block.note" type="text"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <button type="button" @click="removeIpBlock(index)" 
                            class="mt-2 px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">
                        删除IP块
                    </button>
                </div>
                
                <button type="button" @click="addIpBlock" 
                        class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    添加IP块
                </button>
            </div>

            <!-- 提交按钮 -->
            <div class="flex justify-end space-x-4">
                <button type="button" @click="resetForm" 
                        class="px-6 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                    重置
                </button>
                <button type="submit" :disabled="submitting"
                        class="px-6 py-2 bg-green-500 text-white rounded hover:bg-green-600 disabled:opacity-50">
                    {{ submitting ? '提交中...' : '提交' }}
                </button>
            </div>
        </form>

        <!-- 成功消息 -->
        <div v-if="successMessage" class="mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ successMessage }}
            <div class="mt-2">
                <a href="/assets" class="text-blue-600 hover:text-blue-800 underline">返回资产列表</a>
            </div>
        </div>

        <!-- 错误消息 -->
        <div v-if="errorMessage" class="mt-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ errorMessage }}
        </div>
    </div>
</template>

<script>
export default {
    name: 'AssetForm',
    data() {
        return {
            form: {
                type: '',
                name: '',
                purpose: '',
                notes: '',
                provider_name: '',
                provider_website: '',
                account_name: '',
                account_note: '',
                region_code: '',
                region_name: '',
                specs: {},
                ip_addresses: [],
                ip_blocks: []
            },
            domainsText: '',
            submitting: false,
            successMessage: '',
            errorMessage: ''
        }
    },
    computed: {
        showSpecs() {
            return ['server', 'hosting', 'email'].includes(this.form.type);
        }
    },
    watch: {
        domainsText(newVal) {
            if (newVal) {
                this.form.specs.domains = newVal.split(',').map(d => d.trim()).filter(d => d);
            } else {
                this.form.specs.domains = [];
            }
        }
    },
    methods: {
        onTypeChange() {
            this.form.specs = {};
            this.form.ip_addresses = [];
            this.form.ip_blocks = [];
            this.domainsText = '';
            
            if (this.form.type === 'server') {
                this.addIpAddress();
            } else if (this.form.type === 'ip_blocks') {
                this.addIpBlock();
            }
        },
        
        addIpAddress() {
            this.form.ip_addresses.push({
                version: '4',
                address: '',
                gateway: '',
                netmask: '',
                cidr: '',
                is_primary: false,
                purpose: '',
                notes: ''
            });
        },
        
        removeIpAddress(index) {
            this.form.ip_addresses.splice(index, 1);
        },
        
        addIpBlock() {
            this.form.ip_blocks.push({
                version: '4',
                cidr: '',
                note: ''
            });
        },
        
        removeIpBlock(index) {
            this.form.ip_blocks.splice(index, 1);
        },
        
        async submitForm() {
            this.submitting = true;
            this.successMessage = '';
            this.errorMessage = '';
            
            try {
                const response = await window.axios.post('/api/assets', this.form);
                
                this.successMessage = response.data.message;
                this.resetForm();
            } catch (error) {
                if (error.response) {
                    // 服务器响应了错误状态码
                    if (error.response.status === 422) {
                        // 验证错误
                        const errors = error.response.data.errors;
                        this.errorMessage = Object.values(errors).flat().join(', ');
                    } else {
                        this.errorMessage = error.response.data.error || error.response.data.message || '提交失败';
                    }
                } else if (error.request) {
                    // 请求发出但没有收到响应
                    this.errorMessage = '网络错误: 无法连接到服务器';
                } else {
                    // 其他错误
                    this.errorMessage = '网络错误: ' + error.message;
                }
            } finally {
                this.submitting = false;
            }
        },
        
        resetForm() {
            this.form = {
                type: '',
                name: '',
                purpose: '',
                notes: '',
                provider_name: '',
                provider_website: '',
                account_name: '',
                account_note: '',
                region_code: '',
                region_name: '',
                specs: {},
                ip_addresses: [],
                ip_blocks: []
            };
            this.domainsText = '';
            this.successMessage = '';
            this.errorMessage = '';
        }
    }
}
</script>

<style scoped>
.container {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}
</style>
