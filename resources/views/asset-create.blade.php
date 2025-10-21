<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>添加新资产 - 资产管理系统</title>
    @vite(['resources/css/app.css', 'resources/js/asset-create.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <div id="app">
        <asset-form></asset-form>
    </div>
</body>
</html>
