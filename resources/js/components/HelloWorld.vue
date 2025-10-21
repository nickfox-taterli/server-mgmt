<template>
  <div class="hello-world">
    <h1>{{ message }}</h1>
    <p>欢迎使用迷你资产/订阅管理系统</p>
    <div class="features">
      <h2>系统功能</h2>
      <ul>
        <li>服务器管理</li>
        <li>虚机管理</li>
        <li>邮箱管理</li>
        <li>IP地址块管理</li>
      </ul>
    </div>
  </div>
</template>

<script>
export default {
  name: 'HelloWorld',
  data() {
    return {
      message: 'Hello World!'
    }
  }
}
</script>

<style scoped>
.hello-world {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
  text-align: center;
}

h1 {
  color: #2c3e50;
  font-size: 2.5em;
  margin-bottom: 20px;
}

p {
  color: #666;
  font-size: 1.2em;
  margin-bottom: 30px;
}

.features {
  background: #f8f9fa;
  border-radius: 8px;
  padding: 20px;
  margin-top: 30px;
}

.features h2 {
  color: #495057;
  margin-bottom: 15px;
}

.features ul {
  list-style: none;
  padding: 0;
}

.features li {
  background: #007bff;
  color: white;
  margin: 8px 0;
  padding: 10px 15px;
  border-radius: 5px;
  display: inline-block;
}
</style>
