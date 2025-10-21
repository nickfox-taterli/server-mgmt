<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🎮 需要认证 - 迷你贪吃蛇游戏</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .pulse-animation {
            animation: pulse 2s infinite;
        }
        
        .game-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .snake-cell {
            background: #10b981;
            border-radius: 2px;
        }
        
        .food-cell {
            background: #ef4444;
            border-radius: 50%;
        }
        
        .grid-cell {
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="min-h-screen game-container flex items-center justify-center p-4">
    <div class="bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl p-8 max-w-2xl w-full">
        <div class="text-center mb-6">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">🔒 访问受限</h1>
            <p class="text-sm text-gray-500 mb-6">不妨玩个小游戏放松一下!</p>
        </div>
        
        <div class="bg-gray-900 rounded-xl p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <div class="text-white">
                    <span class="text-lg font-semibold">🐍 贪吃蛇</span>
                    <span class="ml-4 text-sm">得分: <span id="score" class="font-bold text-yellow-400">0</span></span>
                </div>
                <div class="space-x-2">
                    <button id="startBtn" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                        开始游戏
                    </button>
                    <button id="pauseBtn" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors" disabled>
                        暂停
                    </button>
                </div>
            </div>
            
            <div id="gameBoard" class="relative bg-gray-800 rounded-lg mx-auto" style="width: 400px; height: 400px;">
                <!-- 游戏网格将在这里生成 -->
            </div>
            
            <div class="mt-4 text-center text-white text-sm">
                <p>使用方向键 ↑ ↓ ← → 控制蛇的移动</p>
                <p class="mt-1 text-gray-400">吃到红色食物获得分数，避免撞墙和咬到自己！</p>
            </div>
        </div>
        
        <div class="mt-6 text-center">
            <button onclick="location.reload()" class="text-blue-600 hover:text-blue-800 text-sm underline">
                检查认证状态
            </button>
        </div>
    </div>

    <script>
        class SnakeGame {
            constructor() {
                this.boardSize = 20;
                this.cellSize = 20;
                this.snake = [{x: 10, y: 10}];
                this.direction = {x: 1, y: 0};
                this.food = this.generateFood();
                this.score = 0;
                this.gameRunning = false;
                this.gamePaused = false;
                this.gameInterval = null;
                
                this.initBoard();
                this.bindEvents();
            }
            
            initBoard() {
                const board = document.getElementById('gameBoard');
                board.innerHTML = '';
                
                // 创建网格背景
                for (let y = 0; y < this.boardSize; y++) {
                    for (let x = 0; x < this.boardSize; x++) {
                        const cell = document.createElement('div');
                        cell.className = 'grid-cell absolute';
                        cell.style.width = this.cellSize + 'px';
                        cell.style.height = this.cellSize + 'px';
                        cell.style.left = (x * this.cellSize) + 'px';
                        cell.style.top = (y * this.cellSize) + 'px';
                        board.appendChild(cell);
                    }
                }
            }
            
            bindEvents() {
                document.getElementById('startBtn').addEventListener('click', () => this.startGame());
                document.getElementById('pauseBtn').addEventListener('click', () => this.togglePause());
                
                document.addEventListener('keydown', (e) => {
                    if (!this.gameRunning || this.gamePaused) return;
                    
                    switch(e.key) {
                        case 'ArrowUp':
                            if (this.direction.y === 0) {
                                this.direction = {x: 0, y: -1};
                            }
                            break;
                        case 'ArrowDown':
                            if (this.direction.y === 0) {
                                this.direction = {x: 0, y: 1};
                            }
                            break;
                        case 'ArrowLeft':
                            if (this.direction.x === 0) {
                                this.direction = {x: -1, y: 0};
                            }
                            break;
                        case 'ArrowRight':
                            if (this.direction.x === 0) {
                                this.direction = {x: 1, y: 0};
                            }
                            break;
                    }
                });
            }
            
            startGame() {
                this.snake = [{x: 10, y: 10}];
                this.direction = {x: 1, y: 0};
                this.food = this.generateFood();
                this.score = 0;
                this.gameRunning = true;
                this.gamePaused = false;
                
                document.getElementById('score').textContent = this.score;
                document.getElementById('startBtn').disabled = true;
                document.getElementById('pauseBtn').disabled = false;
                
                if (this.gameInterval) clearInterval(this.gameInterval);
                this.gameInterval = setInterval(() => this.gameLoop(), 150);
                
                this.render();
            }
            
            togglePause() {
                this.gamePaused = !this.gamePaused;
                document.getElementById('pauseBtn').textContent = this.gamePaused ? '继续' : '暂停';
            }
            
            gameLoop() {
                if (this.gamePaused) return;
                
                const head = {...this.snake[0]};
                head.x += this.direction.x;
                head.y += this.direction.y;
                
                // 检查碰撞
                if (this.checkCollision(head)) {
                    this.gameOver();
                    return;
                }
                
                this.snake.unshift(head);
                
                // 检查是否吃到食物
                if (head.x === this.food.x && head.y === this.food.y) {
                    this.score += 10;
                    document.getElementById('score').textContent = this.score;
                    this.food = this.generateFood();
                } else {
                    this.snake.pop();
                }
                
                this.render();
            }
            
            checkCollision(head) {
                // 撞墙
                if (head.x < 0 || head.x >= this.boardSize || head.y < 0 || head.y >= this.boardSize) {
                    return true;
                }
                
                // 撞到自己
                for (let segment of this.snake) {
                    if (head.x === segment.x && head.y === segment.y) {
                        return true;
                    }
                }
                
                return false;
            }
            
            generateFood() {
                let food;
                do {
                    food = {
                        x: Math.floor(Math.random() * this.boardSize),
                        y: Math.floor(Math.random() * this.boardSize)
                    };
                } while (this.snake.some(segment => segment.x === food.x && segment.y === food.y));
                
                return food;
            }
            
            render() {
                const board = document.getElementById('gameBoard');
                
                // 清除之前的蛇和食物
                board.querySelectorAll('.snake-cell, .food-cell').forEach(cell => cell.remove());
                
                // 渲染蛇
                this.snake.forEach((segment, index) => {
                    const cell = document.createElement('div');
                    cell.className = 'snake-cell absolute';
                    cell.style.width = (this.cellSize - 2) + 'px';
                    cell.style.height = (this.cellSize - 2) + 'px';
                    cell.style.left = (segment.x * this.cellSize + 1) + 'px';
                    cell.style.top = (segment.y * this.cellSize + 1) + 'px';
                    if (index === 0) {
                        cell.style.background = '#059669'; // 蛇头颜色更深
                    }
                    board.appendChild(cell);
                });
                
                // 渲染食物
                const foodCell = document.createElement('div');
                foodCell.className = 'food-cell absolute pulse-animation';
                foodCell.style.width = (this.cellSize - 4) + 'px';
                foodCell.style.height = (this.cellSize - 4) + 'px';
                foodCell.style.left = (this.food.x * this.cellSize + 2) + 'px';
                foodCell.style.top = (this.food.y * this.cellSize + 2) + 'px';
                board.appendChild(foodCell);
            }
            
            gameOver() {
                this.gameRunning = false;
                clearInterval(this.gameInterval);
                
                document.getElementById('startBtn').disabled = false;
                document.getElementById('pauseBtn').disabled = true;
                
                // 显示游戏结束信息
                const board = document.getElementById('gameBoard');
                const gameOverDiv = document.createElement('div');
                gameOverDiv.className = 'absolute inset-0 bg-black/80 flex items-center justify-center rounded-lg';
                gameOverDiv.innerHTML = `
                    <div class="text-center text-white">
                        <h2 class="text-3xl font-bold mb-2">游戏结束！</h2>
                        <p class="text-xl mb-4">最终得分: ${this.score}</p>
                        <button onclick="location.reload()" class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors">
                            重新开始
                        </button>
                    </div>
                `;
                board.appendChild(gameOverDiv);
            }
        }
        
        // 初始化游戏
        const game = new SnakeGame();
    </script>
</body>
</html>
