<template>
    <div class="container mx-auto p-6 max-w-4xl">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">{{ isEditing ? '编辑资产' : '添加新资产' }}</h1>
        
        <form @submit.prevent="submitForm" class="space-y-6">
            <!-- 基本信息 -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">基本信息</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            资产类型 <span class="text-red-500">*</span>
                        </label>
                        <select v-model="form.type" @change="onTypeChange" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                :class="{'border-red-500': errors.type}">
                            <option value="">请选择类型</option>
                            <option value="server">服务器</option>
                            <option value="hosting">虚拟主机</option>
                            <option value="email">邮箱服务</option>
                            <option value="ip_blocks">IP地址块</option>
                        </select>
                        <p v-if="errors.type" class="mt-1 text-sm text-red-600">{{ errors.type }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            名称 <span class="text-red-500">*</span>
                        </label>
                        <input v-model="form.name" type="text" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               :class="{'border-red-500': errors.name}"
                               placeholder="请输入资产名称">
                        <p v-if="errors.name" class="mt-1 text-sm text-red-600">{{ errors.name }}</p>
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
                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-2">供应商名称 <span class="text-red-500">*</span></label>
                        <input v-model="form.provider_name" 
                               @input="searchProviders" 
                               @focus="showProviderDropdown = true"
                               @blur="hideProviderDropdown"
                               type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               :class="{'border-red-500': errors.provider_name}">
                        <p v-if="errors.provider_name" class="mt-1 text-sm text-red-600">{{ errors.provider_name }}</p>
                        
                        <!-- 供应商下拉列表 -->
                        <div v-if="showProviderDropdown && providerResults.length > 0" 
                             class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-auto">
                            <div v-for="provider in providerResults" :key="provider.id"
                                 @mousedown="selectProvider(provider)"
                                 class="px-3 py-2 hover:bg-gray-100 cursor-pointer">
                                <div class="font-medium">{{ provider.name }}</div>
                                <div class="text-sm text-gray-500">{{ provider.website }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">供应商网站</label>
                        <input v-model="form.provider_website" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-2">账号名称 <span class="text-red-500">*</span></label>
                        <input v-model="form.account_name" 
                               @input="searchAccounts"
                               @focus="showAccountDropdown = true"
                               @blur="hideAccountDropdown"
                               type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               :class="{'border-red-500': errors.account_name}">
                        <p v-if="errors.account_name" class="mt-1 text-sm text-red-600">{{ errors.account_name }}</p>
                        
                        <!-- 账号下拉列表 -->
                        <div v-if="showAccountDropdown && accountResults.length > 0" 
                             class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-auto">
                            <div v-for="account in accountResults" :key="account.id"
                                 @mousedown="selectAccount(account)"
                                 class="px-3 py-2 hover:bg-gray-100 cursor-pointer">
                                <div class="font-medium">{{ account.account_name }}</div>
                                <div class="text-sm text-gray-500">{{ account.note }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">账号备注</label>
                        <input v-model="form.account_note" type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-2">地区代码</label>
                        <input v-model="form.region_code" 
                               @input="searchRegions"
                               @focus="showRegionDropdown = true"
                               @blur="hideRegionDropdown"
                               type="text"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        
                        <!-- 地区下拉列表 -->
                        <div v-if="showRegionDropdown && regionResults.length > 0" 
                             class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-auto">
                            <div v-for="region in regionResults" :key="region.id"
                                 @mousedown="selectRegion(region)"
                                 class="px-3 py-2 hover:bg-gray-100 cursor-pointer">
                                <div class="font-medium">{{ region.code }}</div>
                                <div class="text-sm text-gray-500">{{ region.name }}</div>
                            </div>
                        </div>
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
                    
                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-2">控制面板</label>
                        <input v-model="form.specs.panel" 
                               @input="searchPanelPrefixes"
                               @focus="showPanelDropdown = true"
                               @blur="hidePanelDropdown"
                               type="text"
                               placeholder="输入或选择控制面板类型"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        
                        <!-- 控制面板下拉列表 -->
                        <div v-if="showPanelDropdown && panelResults.length > 0" 
                             class="absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-md shadow-lg max-h-60 overflow-auto">
                            <div v-for="panel in panelResults" :key="panel"
                                 @mousedown="selectPanel(panel)"
                                 class="px-3 py-2 hover:bg-gray-100 cursor-pointer">
                                <div class="font-medium">{{ panel }}</div>
                            </div>
                        </div>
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
                                    @change="onIpVersionChange(index)"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="4">IPv4</option>
                                <option value="6">IPv6</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">IP地址</label>
                            <input v-model="ip.address" 
                                   @input="onIpAddressChange(index)"
                                   type="text"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">网关</label>
                            <input v-model="ip.gateway" type="text"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div v-if="ip.version === '4'">
                            <label class="block text-sm font-medium text-gray-700 mb-2">子网掩码</label>
                            <input v-model="ip.netmask" 
                                   @input="onNetmaskChange(index)"
                                   type="text"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">CIDR</label>
                            <input v-model="ip.cidr" 
                                   @input="onCidrChange(index)"
                                   type="text"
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

            <!-- 订阅信息 -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold text-gray-700">订阅信息</h2>
                    <label class="flex items-center">
                        <input v-model="hasSubscription" type="checkbox" class="mr-2">
                        <span class="text-sm font-medium text-gray-700">启用订阅管理</span>
                    </label>
                </div>
                
                <div v-if="hasSubscription" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">币种</label>
                            <select v-model="form.subscription.currency" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="CNY">人民币 (CNY)</option>
                                <option value="USD">美元 (USD)</option>
                                <option value="EUR">欧元 (EUR)</option>
                                <option value="GBP">英镑 (GBP)</option>
                                <option value="JPY">日元 (JPY)</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">价格</label>
                            <input v-model.number="form.subscription.price" type="number" step="0.01" min="0"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">计费周期</label>
                            <select v-model="form.subscription.billing_period" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="hourly">小时</option>
                                <option value="daily">天</option>
                                <option value="monthly">月</option>
                                <option value="yearly">年</option>
                                <option value="one_time">一次性</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div v-if="form.subscription.billing_period !== 'one_time'">
                            <label class="block text-sm font-medium text-gray-700 mb-2">周期数量</label>
                            <input v-model.number="form.subscription.period_count" type="number" min="1" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <p class="text-xs text-gray-500 mt-1">例如：3个月请填写3</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">开始日期</label>
                            <input v-model="form.subscription.start_date" type="date"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">下次续费日期</label>
                            <input v-model="form.subscription.next_due_date" type="date"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">续费决策</label>
                            <select v-model="form.subscription.decision" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="undecided">未决定</option>
                                <option value="renew">续费</option>
                                <option value="cancel">取消</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <label class="flex items-center">
                            <input v-model="form.subscription.auto_renew" type="checkbox" class="mr-2">
                            <span class="text-sm font-medium text-gray-700">自动续费</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- 提交选项 -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-xl font-semibold mb-4 text-gray-700">提交选项</h2>
                <div class="flex items-center space-x-4">
                    <label class="flex items-center cursor-pointer">
                        <input v-model="keepFormData" type="checkbox" class="mr-2 w-4 h-4 text-blue-600 rounded focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-700">提交后保留表单内容（方便添加相似资产）</span>
                    </label>
                </div>
                <p class="mt-2 text-sm text-gray-500">启用此选项后，提交成功后表单内容将不会被清空，方便您快速添加相似的资产。</p>
            </div>

            <!-- 提交按钮 -->
            <div class="flex justify-end space-x-4">
                <button type="button" @click="resetForm" 
                        class="px-6 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                    重置
                </button>
                <button type="submit" :disabled="submitting || !canSubmit"
                        class="px-6 py-2 bg-green-500 text-white rounded hover:bg-green-600 disabled:opacity-50 disabled:cursor-not-allowed">
                    {{ submitting ? '提交中...' : '提交' }}
                </button>
            </div>

            <!-- 验证提示 -->
            <div v-if="!canSubmit && form.type" class="mt-4 p-4 bg-yellow-100 border border-yellow-400 text-yellow-700 rounded-lg">
                <p class="font-medium">请完成以下必填项：</p>
                <ul class="mt-2 list-disc list-inside text-sm">
                    <li v-if="!form.type">请选择资产类型</li>
                    <li v-if="!form.name.trim()">请输入资产名称</li>
                    <li v-if="!form.provider_name.trim()">请输入供应商名称</li>
                    <li v-if="!form.account_name.trim()">请输入账号名称</li>
                    <li v-if="form.type === 'server' && !hasPrimaryIp">服务器类型必须有一个主IP地址</li>
                </ul>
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
            isEditing: false,
            editingId: null,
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
                ip_blocks: [],
                subscription: {
                    currency: 'USD',
                    billing_period: 'yearly',
                    period_count: 1,
                    decision: 'renew',
                    auto_renew: false
                }
            },
            hasSubscription: true,
            keepFormData: false,
            domainsText: '',
            submitting: false,
            successMessage: '',
            errorMessage: '',
            
            // 搜索相关
            providerResults: [],
            accountResults: [],
            regionResults: [],
            panelResults: [],
            showProviderDropdown: false,
            showAccountDropdown: false,
            showRegionDropdown: false,
            showPanelDropdown: false,
            selectedProvider: null,
            
            // 搜索防抖
            searchTimeout: null,
            
            // 表单验证错误
            errors: {}
        }
    },
    computed: {
        showSpecs() {
            return ['server', 'hosting', 'email'].includes(this.form.type);
        },
        
        canSubmit() {
            // 必须选择资产类型
            if (!this.form.type) {
                return false;
            }
            
            // 必须填写名称
            if (!this.form.name.trim()) {
                return false;
            }
            
            // 必须填写供应商名称
            if (!this.form.provider_name.trim()) {
                return false;
            }
            
            // 必须填写账号名称
            if (!this.form.account_name.trim()) {
                return false;
            }
            
            // 服务器类型必须有主IP
            if (this.form.type === 'server' && !this.hasPrimaryIp) {
                return false;
            }
            
            return true;
        },
        
        hasPrimaryIp() {
            if (this.form.type !== 'server' || !this.form.ip_addresses.length) {
                return false;
            }
            
            return this.form.ip_addresses.some(ip => ip.is_primary && ip.address.trim());
        }
    },
    mounted() {
        this.checkEditMode();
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
        checkEditMode() {
            const urlParams = new URLSearchParams(window.location.search);
            const editId = urlParams.get('edit');
            if (editId) {
                this.isEditing = true;
                this.editingId = editId;
                this.loadAsset(editId);
            }
        },

        async loadAsset(id) {
            try {
                const response = await window.axios.get(`/api/assets/${id}`);
                const asset = response.data;
                
                // 填充基本信息
                this.form.type = asset.type;
                this.form.name = asset.name;
                this.form.purpose = asset.purpose || '';
                this.form.notes = asset.notes || '';
                
                // 填充供应商信息
                if (asset.provider) {
                    this.form.provider_name = asset.provider.name;
                    this.form.provider_website = asset.provider.website || '';
                    this.selectedProvider = asset.provider;
                }
                
                if (asset.provider_account) {
                    this.form.account_name = asset.provider_account.account_name;
                    this.form.account_note = asset.provider_account.note || '';
                }
                
                if (asset.region) {
                    this.form.region_code = asset.region.code;
                    this.form.region_name = asset.region.name || '';
                }
                
                // 填充规格信息
                if (asset.server_spec) {
                    this.form.specs = { ...asset.server_spec };
                } else if (asset.hosting_spec) {
                    this.form.specs = { ...asset.hosting_spec };
                    if (this.form.specs.domains) {
                        this.domainsText = this.form.specs.domains.join(', ');
                    }
                } else if (asset.email_spec) {
                    this.form.specs = { ...asset.email_spec };
                    if (this.form.specs.domains) {
                        this.domainsText = this.form.specs.domains.join(', ');
                    }
                }
                
                // 填充IP地址
                if (asset.ip_addresses && asset.ip_addresses.length > 0) {
                    this.form.ip_addresses = asset.ip_addresses.map(ip => ({
                        version: ip.version.toString(),
                        address: ip.address,
                        gateway: ip.gateway || '',
                        netmask: ip.netmask || '',
                        cidr: ip.cidr || '',
                        is_primary: ip.is_primary,
                        purpose: ip.purpose || '',
                        notes: ip.notes || ''
                    }));
                } else if (asset.type === 'server') {
                    this.addIpAddress(); // 确保服务器至少有一个IP地址字段
                }
                
                // 填充IP块
                if (asset.ip_blocks && asset.ip_blocks.length > 0) {
                    this.form.ip_blocks = asset.ip_blocks.map(block => ({
                        version: block.version.toString(),
                        cidr: block.cidr,
                        note: block.note || ''
                    }));
                } else if (asset.type === 'ip_blocks') {
                    this.addIpBlock(); // 确保IP块至少有一个字段
                }
                
                // 填充订阅信息
                if (asset.subscription) {
                    this.hasSubscription = true;
                    this.form.subscription = {
                        currency: asset.subscription.currency || 'USD',
                        price: asset.subscription.price_cents / 100,
                        billing_period: asset.subscription.billing_period || 'yearly',
                        period_count: asset.subscription.period_count || 1,
                        start_date: this.formatDateForInput(asset.subscription.start_date),
                        next_due_date: this.formatDateForInput(asset.subscription.next_due_date),
                        decision: asset.subscription.decision || 'renew',
                        auto_renew: asset.subscription.auto_renew || false
                    };
                } else {
                    this.hasSubscription = false;
                }
                
            } catch (error) {
                console.error('加载资产数据失败:', error);
                this.errorMessage = '加载资产数据失败: ' + (error.response?.data?.error || error.message);
            }
        },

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
        
        // 供应商搜索
        searchProviders() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                if (this.form.provider_name.length > 0) {
                    window.axios.get('/api/providers/search', {
                        params: { q: this.form.provider_name }
                    }).then(response => {
                        this.providerResults = response.data;
                    }).catch(error => {
                        console.error('搜索供应商失败:', error);
                    });
                } else {
                    this.providerResults = [];
                }
            }, 300);
        },
        
        selectProvider(provider) {
            this.form.provider_name = provider.name;
            this.form.provider_website = provider.website || '';
            this.selectedProvider = provider;
            this.showProviderDropdown = false;
            this.providerResults = [];
            
            // 清空账号和地区，因为它们依赖于供应商
            this.form.account_name = '';
            this.form.account_note = '';
            this.form.region_code = '';
            this.form.region_name = '';
        },
        
        hideProviderDropdown() {
            setTimeout(() => {
                this.showProviderDropdown = false;
            }, 200);
        },
        
        // 账号搜索
        searchAccounts() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                if (this.form.account_name.length > 0) {
                    window.axios.get('/api/accounts/search', {
                        params: { q: this.form.account_name }
                    })
                        .then(response => {
                            this.accountResults = response.data;
                        })
                        .catch(error => {
                            console.error('搜索账号失败:', error);
                        });
                } else {
                    this.accountResults = [];
                }
            }, 300);
        },
        
        selectAccount(account) {
            this.form.account_name = account.account_name;
            this.form.account_note = account.note || '';
            this.showAccountDropdown = false;
            this.accountResults = [];
        },
        
        hideAccountDropdown() {
            setTimeout(() => {
                this.showAccountDropdown = false;
            }, 200);
        },
        
        // 地区搜索
        searchRegions() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                if (this.form.region_code.length > 0) {
                    const params = { q: this.form.region_code };
                    if (this.selectedProvider) {
                        params.provider_id = this.selectedProvider.id;
                    }
                    
                    window.axios.get('/api/regions/search', { params })
                        .then(response => {
                            this.regionResults = response.data;
                        })
                        .catch(error => {
                            console.error('搜索地区失败:', error);
                        });
                } else {
                    this.regionResults = [];
                }
            }, 300);
        },
        
        selectRegion(region) {
            this.form.region_code = region.code;
            this.form.region_name = region.name || '';
            this.showRegionDropdown = false;
            this.regionResults = [];
        },
        
        hideRegionDropdown() {
            setTimeout(() => {
                this.showRegionDropdown = false;
            }, 200);
        },
        
        // 控制面板搜索
        searchPanelPrefixes() {
            clearTimeout(this.searchTimeout);
            this.searchTimeout = setTimeout(() => {
                if (this.form.specs.panel && this.form.specs.panel.length > 0) {
                    window.axios.get('/api/panel-prefixes', {
                        params: { 
                            type: this.form.type,
                            q: this.form.specs.panel 
                        }
                    }).then(response => {
                        this.panelResults = response.data;
                    }).catch(error => {
                        console.error('搜索控制面板失败:', error);
                    });
                } else {
                    this.panelResults = [];
                }
            }, 300);
        },
        
        selectPanel(panel) {
            this.form.specs.panel = panel;
            this.showPanelDropdown = false;
            this.panelResults = [];
        },
        
        hidePanelDropdown() {
            setTimeout(() => {
                this.showPanelDropdown = false;
            }, 200);
        },
        
        // IP地址相关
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
        
        // 子网掩码与CIDR转换
        onNetmaskChange(index) {
            const ip = this.form.ip_addresses[index];
            if (!ip.netmask) return;
            
            const cidr = this.netmaskToCidr(ip.netmask, ip.version);
            if (cidr !== null) {
                ip.cidr = cidr;
                this.calculateGateway(index);
            }
        },
        
        onCidrChange(index) {
            const ip = this.form.ip_addresses[index];
            if (!ip.cidr) return;
            
            if (ip.version === '4') {
                const netmask = this.cidrToNetmask(ip.cidr, ip.version);
                if (netmask) {
                    ip.netmask = netmask;
                    this.calculateGateway(index);
                }
            } else {
                // IPv6不需要子网掩码，但需要计算网关
                this.calculateGateway(index);
            }
        },
        
        onIpAddressChange(index) {
            const ip = this.form.ip_addresses[index];
            if (!ip.address) return;
            
            // 检查是否包含CIDR格式 (如 94.72.140.3/24 或 2a01:8740:1:709::34c2/64)
            const cidrMatch = ip.address.match(/^(.+?)\/(\d+)$/);
            if (cidrMatch) {
                const [, address, cidr] = cidrMatch;
                ip.address = address;
                ip.cidr = cidr;
                
                // 自动检测IP版本
                this.detectIpVersion(index);
                
                // 根据版本设置子网掩码
                if (ip.version === '4') {
                    const netmask = this.cidrToNetmask(cidr, '4');
                    if (netmask) {
                        ip.netmask = netmask;
                    }
                } else {
                    // IPv6不需要子网掩码
                    ip.netmask = '';
                }
            } else {
                // 自动检测IP版本
                this.detectIpVersion(index);
            }
            
            this.calculateGateway(index);
        },
        
        onIpVersionChange(index) {
            const ip = this.form.ip_addresses[index];
            // 清空IP相关字段
            const originalAddress = ip.address;
            ip.gateway = '';
            ip.netmask = '';
            ip.cidr = '';
            
            // 如果原来有地址，重新处理以适应新版本
            if (originalAddress) {
                // 简单处理：如果地址格式不匹配当前版本，清空地址
                if (ip.version === '4' && originalAddress.includes(':')) {
                    ip.address = '';
                } else if (ip.version === '6' && originalAddress.includes('.')) {
                    ip.address = '';
                } else {
                    ip.address = originalAddress;
                    this.onIpAddressChange(index);
                }
            }
        },
        
        detectIpVersion(index) {
            const ip = this.form.ip_addresses[index];
            if (!ip.address) return;
            
            // 检测IP版本
            if (ip.address.includes(':')) {
                ip.version = '6';
            } else if (ip.address.includes('.')) {
                ip.version = '4';
            }
        },
        
        netmaskToCidr(netmask, version) {
            if (version === '4') {
                const parts = netmask.split('.');
                if (parts.length !== 4) return null;
                
                let binary = '';
                for (let part of parts) {
                    const num = parseInt(part);
                    if (isNaN(num) || num < 0 || num > 255) return null;
                    binary += num.toString(2).padStart(8, '0');
                }
                
                const match = binary.match(/^1+/);
                return match ? match[0].length : null;
            } else {
                // IPv6 CIDR就是数字
                const cidr = parseInt(netmask);
                return (cidr >= 0 && cidr <= 128) ? cidr : null;
            }
        },
        
        cidrToNetmask(cidr, version) {
            const cidrNum = parseInt(cidr);
            if (isNaN(cidrNum)) return null;
            
            if (version === '4') {
                if (cidrNum < 0 || cidrNum > 32) return null;
                
                let binary = '1'.repeat(cidrNum) + '0'.repeat(32 - cidrNum);
                let parts = [];
                for (let i = 0; i < 4; i++) {
                    const part = binary.substr(i * 8, 8);
                    parts.push(parseInt(part, 2));
                }
                return parts.join('.');
            } else {
                if (cidrNum < 0 || cidrNum > 128) return null;
                return cidrNum.toString();
            }
        },
        
        calculateGateway(index) {
            const ip = this.form.ip_addresses[index];
            if (!ip.address || !ip.cidr) return;
            
            try {
                const cidrNum = parseInt(ip.cidr);
                if (isNaN(cidrNum)) return;
                
                if (ip.version === '4') {
                    if (cidrNum < 0 || cidrNum > 32) return;
                    
                    const parts = ip.address.split('.');
                    if (parts.length !== 4) return;
                    
                    let ipNum = 0;
                    for (let i = 0; i < 4; i++) {
                        ipNum = (ipNum << 8) + parseInt(parts[i]);
                    }
                    
                    const mask = (-1 << (32 - cidrNum)) >>> 0;
                    const network = ipNum & mask;
                    const gateway = network + 1;
                    
                    const gatewayParts = [
                        (gateway >>> 24) & 255,
                        (gateway >>> 16) & 255,
                        (gateway >>> 8) & 255,
                        gateway & 255
                    ];
                    
                    ip.gateway = gatewayParts.join('.');
                } else {
                    // IPv6 网关计算
                    if (cidrNum < 0 || cidrNum > 128) return;
                    
                    this.calculateIPv6Gateway(index);
                }
            } catch (error) {
                console.error('计算网关失败:', error);
            }
        },
        
        // IP块相关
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
        
        validateForm() {
            this.errors = {};
            
            // 验证资产类型
            if (!this.form.type) {
                this.errors.type = '请选择资产类型';
            }
            
            // 验证名称
            if (!this.form.name.trim()) {
                this.errors.name = '请输入资产名称';
            } else if (this.form.name.trim().length < 2) {
                this.errors.name = '资产名称至少需要2个字符';
            } else if (this.form.name.trim().length > 255) {
                this.errors.name = '资产名称不能超过255个字符';
            }
            
            // 验证供应商名称
            if (!this.form.provider_name.trim()) {
                this.errors.provider_name = '请输入供应商名称';
            } else if (this.form.provider_name.trim().length < 2) {
                this.errors.provider_name = '供应商名称至少需要2个字符';
            } else if (this.form.provider_name.trim().length > 255) {
                this.errors.provider_name = '供应商名称不能超过255个字符';
            }
            
            // 验证账号名称
            if (!this.form.account_name.trim()) {
                this.errors.account_name = '请输入账号名称';
            } else if (this.form.account_name.trim().length < 2) {
                this.errors.account_name = '账号名称至少需要2个字符';
            } else if (this.form.account_name.trim().length > 255) {
                this.errors.account_name = '账号名称不能超过255个字符';
            }
            
            // 验证服务器类型的IP地址
            if (this.form.type === 'server') {
                if (!this.hasPrimaryIp) {
                    this.errors.ip_address = '服务器类型必须有一个主IP地址';
                } else {
                    // 验证IP地址格式
                    const primaryIp = this.form.ip_addresses.find(ip => ip.is_primary);
                    if (primaryIp && !this.isValidIpAddress(primaryIp.address, primaryIp.version)) {
                        this.errors.ip_address = '主IP地址格式不正确';
                    }
                }
            }
            
            // 验证IP块
            if (this.form.type === 'ip_blocks' && this.form.ip_blocks.length > 0) {
                for (let i = 0; i < this.form.ip_blocks.length; i++) {
                    const block = this.form.ip_blocks[i];
                    if (!block.cidr.trim()) {
                        this.errors[`ip_block_${i}`] = '请输入CIDR';
                    } else if (!this.isValidCidr(block.cidr, block.version)) {
                        this.errors[`ip_block_${i}`] = 'CIDR格式不正确';
                    }
                }
            }
            
            // 验证订阅信息
            if (this.hasSubscription) {
                if (this.form.subscription.price && this.form.subscription.price < 0) {
                    this.errors.price = '价格不能为负数';
                }
                
                if (this.form.subscription.billing_period !== 'one_time' && 
                    this.form.subscription.period_count && 
                    this.form.subscription.period_count < 1) {
                    this.errors.period_count = '周期数量必须大于0';
                }
            }
            
            return Object.keys(this.errors).length === 0;
        },

        isValidIpAddress(address, version) {
            if (!address || !address.trim()) return false;
            
            const trimmedAddress = address.trim();
            
            if (version === '4') {
                // IPv4正则表达式
                const ipv4Regex = /^(?:(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\.){3}(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)$/;
                return ipv4Regex.test(trimmedAddress);
            } else if (version === '6') {
                // IPv6正则表达式（简化版）
                const ipv6Regex = /^(?:[0-9a-fA-F]{1,4}:){7}[0-9a-fA-F]{1,4}$|^(?:[0-9a-fA-F]{1,4}:){1,7}:|^(?:[0-9a-fA-F]{1,4}:){1,6}:[0-9a-fA-F]{1,4}$|^(?:[0-9a-fA-F]{1,4}:){1,5}(?::[0-9a-fA-F]{1,4}){1,2}$|^(?:[0-9a-fA-F]{1,4}:){1,4}(?::[0-9a-fA-F]{1,4}){1,3}$|^(?:[0-9a-fA-F]{1,4}:){1,3}(?::[0-9a-fA-F]{1,4}){1,4}$|^(?:[0-9a-fA-F]{1,4}:){1,2}(?::[0-9a-fA-F]{1,4}){1,5}$|^[0-9a-fA-F]{1,4}:(?:(?::[0-9a-fA-F]{1,4}){1,6})$|^:(?:(?::[0-9a-fA-F]{1,4}){1,7}|:)$/;
                return ipv6Regex.test(trimmedAddress);
            }
            
            return false;
        },

        isValidCidr(cidr, version) {
            if (!cidr || !cidr.trim()) return false;
            
            const trimmedCidr = cidr.trim();
            
            // 检查CIDR格式 (IP/前缀长度)
            const cidrRegex = /^([^\/]+)\/(\d+)$/;
            const match = trimmedCidr.match(cidrRegex);
            
            if (!match) return false;
            
            const [, ip, prefixLength] = match;
            const prefix = parseInt(prefixLength);
            
            // 验证IP地址
            if (!this.isValidIpAddress(ip, version)) return false;
            
            // 验证前缀长度
            if (version === '4') {
                return prefix >= 0 && prefix <= 32;
            } else if (version === '6') {
                return prefix >= 0 && prefix <= 128;
            }
            
            return false;
        },

        async submitForm() {
            // 先进行前端验证
            if (!this.validateForm()) {
                this.errorMessage = '请检查表单中的错误';
                return;
            }
            
            this.submitting = true;
            this.successMessage = '';
            this.errorMessage = '';
            
            try {
                let response;
                if (this.isEditing) {
                    response = await window.axios.put(`/api/assets/${this.editingId}`, this.form);
                    this.showSuccessMessage('资产更新成功！正在跳转到列表页面...');
                    // 编辑成功后跳转到列表页面
                    setTimeout(() => {
                        window.location.href = '/assets';
                    }, 2000);
                } else {
                    response = await window.axios.post('/api/assets', this.form);
                    if (this.keepFormData) {
                        // 保留表单内容，只清空名称字段以便添加新资产
                        const originalForm = { ...this.form };
                        this.form.name = ''; // 清空名称字段，其他字段保留
                        this.showSuccessMessage('资产创建成功！表单内容已保留，请修改名称后继续添加。');
                    } else {
                        this.showSuccessMessage('资产创建成功！您可以继续添加新资产或返回列表。');
                        this.resetForm();
                    }
                }
            } catch (error) {
                if (error.response) {
                    // 服务器响应了错误状态码
                    if (error.response.status === 422) {
                        // 验证错误
                        const errors = error.response.data.errors;
                        this.errorMessage = '表单验证失败：' + Object.values(errors).flat().join('，');
                        
                        // 将服务器返回的错误映射到表单字段
                        this.errors = {};
                        for (const [field, messages] of Object.entries(errors)) {
                            this.errors[field] = Array.isArray(messages) ? messages[0] : messages;
                        }
                    } else {
                        this.errorMessage = error.response.data.error || error.response.data.message || '提交失败，请稍后重试';
                    }
                } else if (error.request) {
                    // 请求发出但没有收到响应
                    this.errorMessage = '网络错误：无法连接到服务器，请检查网络连接';
                } else {
                    // 其他错误
                    this.errorMessage = '系统错误：' + error.message;
                }
            } finally {
                this.submitting = false;
            }
        },

        showSuccessMessage(message) {
            this.successMessage = message;
            // 5秒后自动隐藏成功消息
            setTimeout(() => {
                this.successMessage = '';
            }, 5000);
        },
        
        calculateIPv6Gateway(index) {
            const ip = this.form.ip_addresses[index];
            const cidrNum = parseInt(ip.cidr);
            
            if (!ip.address || cidrNum < 0 || cidrNum > 128) return;
            
            try {
                // 展开IPv6地址
                const expandedAddress = this.expandIPv6(ip.address);
                if (!expandedAddress) return;
                
                // 将CIDR应用到地址上，计算网络地址
                const networkAddress = this.applyIPv6CIDR(expandedAddress, cidrNum);
                
                // 网关通常是网络地址的第一个可用地址
                const gatewayAddress = this.incrementIPv6(networkAddress);
                
                // 压缩网关地址
                ip.gateway = this.compressIPv6(gatewayAddress);
            } catch (error) {
                console.error('IPv6网关计算失败:', error);
                // 如果计算失败，使用简化方法
                if (ip.address.includes(':')) {
                    const parts = ip.address.split(':');
                    const lastPart = parts[parts.length - 1];
                    if (lastPart && !isNaN(parseInt(lastPart, 16))) {
                        parts[parts.length - 1] = (parseInt(lastPart, 16) + 1).toString(16);
                        ip.gateway = parts.join(':');
                    }
                }
            }
        },
        
        expandIPv6(address) {
            // 处理压缩的IPv6地址
            if (address.includes('::')) {
                const parts = address.split('::');
                const leftParts = parts[0].split(':');
                const rightParts = parts[1] ? parts[1].split(':') : [];
                
                const totalParts = leftParts.length + rightParts.length;
                const missingParts = 8 - totalParts;
                
                const middleParts = new Array(missingParts).fill('0');
                const allParts = [...leftParts, ...middleParts, ...rightParts];
                
                return allParts.map(part => part.padStart(4, '0')).join(':');
            } else {
                // 没有压缩，只需要补全每段
                const parts = address.split(':');
                return parts.map(part => part.padStart(4, '0')).join(':');
            }
        },
        
        compressIPv6(address) {
            // 压缩IPv6地址
            const parts = address.split(':');
            
            // 移除前导零
            const normalizedParts = parts.map(part => part.replace(/^0+/, '') || '0');
            
            // 找到最长的连续零序列
            let maxZeroStart = -1;
            let maxZeroLength = 0;
            let currentZeroStart = -1;
            let currentZeroLength = 0;
            
            for (let i = 0; i < normalizedParts.length; i++) {
                if (normalizedParts[i] === '0') {
                    if (currentZeroStart === -1) {
                        currentZeroStart = i;
                        currentZeroLength = 1;
                    } else {
                        currentZeroLength++;
                    }
                    
                    if (currentZeroLength > maxZeroLength) {
                        maxZeroLength = currentZeroLength;
                        maxZeroStart = currentZeroStart;
                    }
                } else {
                    currentZeroStart = -1;
                    currentZeroLength = 0;
                }
            }
            
            // 构建压缩地址
            if (maxZeroLength >= 2) {
                const compressedParts = [
                    ...normalizedParts.slice(0, maxZeroStart),
                    '',
                    ...normalizedParts.slice(maxZeroStart + maxZeroLength)
                ];
                
                // 处理边界情况
                if (maxZeroStart === 0) compressedParts.unshift('');
                if (maxZeroStart + maxZeroLength === 8) compressedParts.push('');
                
                return compressedParts.join(':');
            } else {
                return normalizedParts.join(':');
            }
        },
        
        applyIPv6CIDR(address, cidr) {
            // 将CIDR应用到IPv6地址，计算网络地址
            const hexParts = address.split(':');
            const binaryParts = hexParts.map(part => parseInt(part, 16).toString(2).padStart(16, '0'));
            const fullBinary = binaryParts.join('');
            
            // 应用掩码
            const maskedBinary = fullBinary.substring(0, cidr) + '0'.repeat(128 - cidr);
            
            // 转换回十六进制
            const newHexParts = [];
            for (let i = 0; i < 8; i++) {
                const binaryPart = maskedBinary.substring(i * 16, (i + 1) * 16);
                newHexParts.push(parseInt(binaryPart, 2).toString(16).padStart(4, '0'));
            }
            
            return newHexParts.join(':');
        },
        
        incrementIPv6(address) {
            // IPv6地址加1
            const parts = address.split(':');
            const lastPart = parseInt(parts[7], 16) + 1;
            
            if (lastPart <= 0xFFFF) {
                parts[7] = lastPart.toString(16).padStart(4, '0');
            } else {
                // 处理进位
                let carry = 1;
                for (let i = 7; i >= 0 && carry > 0; i--) {
                    const current = parseInt(parts[i], 16) + carry;
                    parts[i] = (current % 0x10000).toString(16).padStart(4, '0');
                    carry = Math.floor(current / 0x10000);
                }
            }
            
            return parts.join(':');
        },
        
        formatDateForInput(dateString) {
            if (!dateString) return '';
            
            // 如果日期已经是 YYYY-MM-DD 格式，直接返回
            if (dateString.match(/^\d{4}-\d{2}-\d{2}$/)) {
                return dateString;
            }
            
            // 尝试解析日期并格式化为 YYYY-MM-DD
            try {
                const date = new Date(dateString);
                if (isNaN(date.getTime())) {
                    return '';
                }
                
                // 获取年月日并补零
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                
                return `${year}-${month}-${day}`;
            } catch (error) {
                console.error('日期格式化失败:', error);
                return '';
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
                ip_blocks: [],
                subscription: {
                    currency: 'USD',
                    billing_period: 'yearly',
                    period_count: 1,
                    decision: 'renew',
                    auto_renew: false
                }
            };
            this.hasSubscription = true;
            this.domainsText = '';
            this.successMessage = '';
            this.errorMessage = '';
            this.errors = {};
            this.selectedProvider = null;
            this.providerResults = [];
            this.accountResults = [];
            this.regionResults = [];
            this.panelResults = [];
        }
    }
}
</script>

<style scoped>
.container {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}
</style>
