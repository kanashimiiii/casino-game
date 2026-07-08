<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuckyStar Slots - LuckyStar E-Casino</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #0e0f1a;
            color: #e0e0e0;
        }
        
        .header {
            font-family: 'Playfair Display', serif;
            text-shadow: 0 0 8px rgba(255, 215, 0, 0.6);
        }
        
        .balance-card {
            background: linear-gradient(135deg, #1a1b2f 0%, #2a2b43 100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 215, 0, 0.2);
        }
        
        .slot-machine {
            background: linear-gradient(135deg, #0e0f1a 0%, #1a1b2f 100%);
            border: 4px solid rgba(255, 215, 0, 0.3);
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.1);
        }
        
        .slot-reel {
            background: linear-gradient(135deg, #2a2b43 0%, #1a1b2f 100%);
            border: 2px solid rgba(255, 215, 0, 0.2);
            perspective: 1000px;
        }
        
        .slot-symbol {
            transform-style: preserve-3d;
            transition: transform 0.1s;
        }
        
        .slot-symbol img {
            width: 80%;
            height: 80%;
            object-fit: contain;
        }
        
        .btn-spin {
            background: linear-gradient(135deg, #ffc107 0%, #f7931e 100%);
            box-shadow: 0 0 20px rgba(255, 193, 7, 0.3);
            transition: all 0.3s;
        }
        
        .btn-spin:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 25px rgba(255, 193, 7, 0.5);
        }
        
        .btn-bet {
            background: rgba(30, 41, 59, 0.7);
            transition: all 0.2s;
        }
        
        .btn-bet.active {
            background: rgba(255, 193, 7, 0.3);
            box-shadow: 0 0 10px rgba(255, 193, 7, 0.2);
        }
        
        .btn-bet:hover {
            background: rgba(255, 193, 7, 0.2);
        }
        
        .win-animation {
            animation: winPulse 0.5s infinite alternate;
        }
        
        @keyframes winPulse {
            from {
                box-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
            }
            to {
                box-shadow: 0 0 30px rgba(255, 215, 0, 0.7);
            }
        }
        
        .reel-spin {
            animation: reelSpin 0.1s infinite;
        }
        
        @keyframes reelSpin {
            0% {
                transform: translateY(0);
            }
            100% {
                transform: translateY(-100%);
            }
        }
        
        .paytable-item {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .paytable-item:last-child {
            border-bottom: none;
        }
        
        .history-item {
            opacity: 0;
            animation: fadeIn 0.5s forwards;
        }
        
        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }
    </style>
</head>
<body class="min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="flex flex-col md:flex-row justify-between items-center mb-8">
            <div class="flex items-center mb-6 md:mb-0">
                <i class="fas fa-dice text-3xl text-yellow-400 mr-3"></i>
                <h1 class="header text-3xl md:text-4xl font-bold text-yellow-400">LuckyStar Slots</h1>
            </div>
            
            <div class="flex items-center space-x-4">
                <a href="casino.html" class="btn-bet px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-chevron-left mr-2"></i> Back to Lobby
                </a>
                <div class="relative">
                    <img src="https://randomuser.me/api/portraits/men/42.jpg" alt="User" class="w-12 h-12 rounded-full border-2 border-yellow-400">
                    <div class="absolute -bottom-1 -right-1 bg-green-500 w-4 h-4 rounded-full border-2 border-gray-800"></div>
                </div>
                <span class="font-semibold">John_Doe</span>
            </div>
        </header>
        
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column - Game Area -->
            <div class="flex-1">
                <!-- Balance Card -->
                <div class="balance-card rounded-xl p-6 mb-8 relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-yellow-400 rounded-full opacity-10"></div>
                    <div class="absolute -right-20 top-20 w-40 h-40 bg-purple-500 rounded-full opacity-10"></div>
                    
                    <div class="flex flex-col md:flex-row justify-between items-center">
                        <div class="mb-4 md:mb-0">
                            <p class="text-gray-400 mb-2">Your Balance</p>
                            <h2 class="text-3xl md:text-4xl font-bold" id="balance">$1,250.00</h2>
                        </div>
                        
                        <div class="flex space-x-4">
                            <button id="cashInBtn" class="btn-bet px-6 py-3 rounded-lg font-semibold text-white flex items-center">
                                <i class="fas fa-plus-circle mr-2"></i> Cash In
                            </button>
                            <button id="cashOutBtn" class="btn-bet px-6 py-3 rounded-lg font-semibold text-white flex items-center">
                                <i class="fas fa-minus-circle mr-2"></i> Cash Out
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Slot Machine -->
                <div class="slot-machine rounded-xl p-8 mb-8">
                    <div class="flex justify-center mb-8">
                        <div class="text-center">
                            <h2 class="text-2xl font-bold mb-2">Treasure Hunter</h2>
                            <p class="text-gray-400">3-reel classic slots with big wins!</p>
                        </div>
                    </div>
                    
                    <!-- Reels -->
                    <div class="flex justify-center gap-4 mb-8">
                        <div class="slot-reel w-24 h-40 rounded-lg overflow-hidden relative" id="reel1">
                            <div class="absolute top-0 left-0 w-full h-full flex flex-col" id="reel1symbols"></div>
                        </div>
                        <div class="slot-reel w-24 h-40 rounded-lg overflow-hidden relative" id="reel2">
                            <div class="absolute top-0 left-0 w-full h-full flex flex-col" id="reel2symbols"></div>
                        </div>
                        <div class="slot-reel w-24 h-40 rounded-lg overflow-hidden relative" id="reel3">
                            <div class="absolute top-0 left-0 w-full h-full flex flex-col" id="reel3symbols"></div>
                        </div>
                    </div>
                    
                    <!-- Bet Controls -->
                    <div class="flex flex-col items-center mb-8">
                        <div class="text-gray-400 mb-2">Bet Amount</div>
                        <div class="flex gap-2 mb-4">
                            <button class="btn-bet px-4 py-2 rounded-lg bet-btn" data-bet="5">$5</button>
                            <button class="btn-bet px-4 py-2 rounded-lg bet-btn" data-bet="10">$10</button>
                            <button class="btn-bet px-4 py-2 rounded-lg bet-btn active" data-bet="25">$25</button>
                            <button class="btn-bet px-4 py-2 rounded-lg bet-btn" data-bet="50">$50</button>
                            <button class="btn-bet px-4 py-2 rounded-lg bet-btn" data-bet="100">$100</button>
                        </div>
                    </div>
                    
                    <!-- Spin Button -->
                    <div class="flex justify-center">
                        <button id="spinBtn" class="btn-spin px-12 py-4 rounded-full font-bold text-xl text-gray-900">
                            SPIN ($<span id="currentBet">25</span>)
                        </button>
                    </div>
                    
                    <!-- Win Display -->
                    <div id="winDisplay" class="text-center text-yellow-400 text-2xl font-bold mt-4 h-8 hidden">
                        You won: $<span id="winAmount">0</span>!
                    </div>
                </div>
                
                <!-- Game Information -->
                <div class="bg-gray-800 rounded-xl p-6 mt-4">
                    <h3 class="text-xl font-bold mb-4">Game Rules</h3>
                    <p class="text-gray-400 mb-4">
                        Treasure Hunter is a classic 3-reel slot machine with 5 symbols and big win potential. 
                        Match 3 symbols to win prizes. The wild symbol (gold bar) substitutes for all other symbols.
                    </p>
                    
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-400 text-sm">Min Bet: $5</p>
                            <p class="text-gray-400 text-sm">Max Bet: $100</p>
                        </div>
                        <button id="showPaytableBtn" class="btn-bet px-4 py-2 rounded-lg">
                            Show Paytable
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Stats and History -->
            <div class="w-full lg:w-80 mt-8 lg:mt-0">
                <!-- Paytable -->
                <div class="bg-gray-800 rounded-xl p-6 mb-6" id="paytableSection">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold">Paytable</h3>
                        <button id="hidePaytableBtn" class="text-gray-400 hover:text-white">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="paytable-item p-3 rounded-lg bg-gray-900">
                            <div class="flex items-center space-x-3 mb-2">
                                <img src="https://cdn-icons-png.flaticon.com/512/4392/4392525.png" class="w-8 h-8" alt="Gold">
                                <span class="font-semibold">Gold Bar (Wild)</span>
                            </div>
                            <div class="text-sm text-gray-400">
                                <p><span class="text-yellow-400">3-of-a-kind:</span> Bet ×50</p>
                                <p>Can substitute for any symbol</p>
                            </div>
                        </div>
                        
                        <div class="paytable-item p-3 rounded-lg bg-gray-900">
                            <div class="flex items-center space-x-3 mb-2">
                                <img src="https://cdn-icons-png.flaticon.com/512/2583/2583344.png" class="w-8 h-8" alt="Diamond">
                                <span class="font-semibold">Diamond</span>
                            </div>
                            <div class="text-sm text-gray-400">
                                <p><span class="text-yellow-400">3-of-a-kind:</span> Bet ×30</p>
                            </div>
                        </div>
                        
                        <div class="paytable-item p-3 rounded-lg bg-gray-900">
                            <div class="flex items-center space-x-3 mb-2">
                                <img src="https://cdn-icons-png.flaticon.com/512/2933/2933245.png" class="w-8 h-8" alt="Ruby">
                                <span class="font-semibold">Ruby</span>
                            </div>
                            <div class="text-sm text-gray-400">
                                <p><span class="text-yellow-400">3-of-a-kind:</span> Bet ×15</p>
                            </div>
                        </div>
                        
                        <div class="paytable-item p-3 rounded-lg bg-gray-900">
                            <div class="flex items-center space-x-3 mb-2">
                                <img src="https://cdn-icons-png.flaticon.com/512/805/805417.png" class="w-8 h-8" alt="Silver">
                                <span class="font-semibold">Silver Coin</span>
                            </div>
                            <div class="text-sm text-gray-400">
                                <p><span class="text-yellow-400">3-of-a-kind:</span> Bet ×10</p>
                            </div>
                        </div>
                        
                        <div class="paytable-item p-3 rounded-lg bg-gray-900">
                            <div class="flex items-center space-x-3 mb-2">
                                <img src="https://cdn-icons-png.flaticon.com/512/217/217853.png" class="w-8 h-8" alt="Coin">
                                <span class="font-semibold">Bronze Coin</span>
                            </div>
                            <div class="text-sm text-gray-400">
                                <p><span class="text-yellow-400">3-of-a-kind:</span> Bet ×5</p>
                            </div>
                        </div>
                        
                        <div class="bg-yellow-900 bg-opacity-30 p-3 rounded-lg mt-4">
                            <p class="text-sm text-yellow-400">
                                <i class="fas fa-info-circle mr-1"></i> 
                                Any combination with 2 matching symbols and 1 wild pays as 3-of-a-kind!
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Game Stats -->
                <div class="bg-gray-800 rounded-xl p-6 mb-6">
                    <h3 class="text-xl font-bold mb-4">Your Stats</h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Total Spins:</span>
                            <span class="font-semibold" id="totalSpins">0</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Total Bets:</span>
                            <span class="font-semibold" id="totalBets">$0.00</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Total Wins:</span>
                            <span class="font-semibold" id="totalWins">$0.00</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Biggest Win:</span>
                            <span class="font-semibold" id="biggestWin">$0.00</span>
                        </div>
                        <div class="w-full bg-gray-700 h-2 rounded-full mt-6 mb-2 overflow-hidden">
                            <div class="bg-yellow-400 h-full rounded-full" id="winRateBar" style="width:0%"></div>
                        </div>
                        <div class="flex justify-between text-xs text-gray-400">
                            <span>Win Rate:</span>
                            <span id="winRateText">0%</span>
                        </div>
                    </div>
                </div>
                
                <!-- Spin History -->
                <div class="bg-gray-800 rounded-xl p-6">
                    <h3 class="text-xl font-bold mb-4">Spin History</h3>
                    
                    <div class="max-h-64 overflow-y-auto pr-2" id="spinHistory">
                        <!-- History entries will be added here -->
                        <div class="text-center text-gray-500 py-4" id="emptyHistory">
                            <i class="fas fa-history text-2xl mb-2"></i>
                            <p>Your spins will appear here</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cash In Modal -->
    <div id="cashInModal" class="modal fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-gray-800 rounded-xl p-6 max-w-md w-full relative">
            <button id="closeCashInModal" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
            
            <h3 class="text-2xl font-bold mb-6">Cash In</h3>
            
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-gray-400 mb-2">Amount ($)</label>
                    <input type="number" id="cashInAmount" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
                
                <div>
                    <label class="block text-gray-400 mb-2">Payment Method</label>
                    <select class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <option>Credit Card</option>
                        <option>Bank Transfer</option>
                        <option>E-Wallet</option>
                        <option>Crypto</option>
                    </select>
                </div>
            </div>
            
            <button id="confirmCashIn" class="btn-spin w-full py-3 rounded-lg font-semibold text-gray-900">
                Deposit Funds
            </button>
        </div>
    </div>
    
    <!-- Cash Out Modal -->
    <div id="cashOutModal" class="modal fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-gray-800 rounded-xl p-6 max-w-md w-full relative">
            <button id="closeCashOutModal" class="absolute top-4 right-4 text-gray-400 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
            
            <h3 class="text-2xl font-bold mb-6">Cash Out</h3>
            
            <div class="space-y-4 mb-6">
                <div>
                    <label class="block text-gray-400 mb-2">Amount ($)</label>
                    <input type="number" id="cashOutAmount" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-yellow-400">
                </div>
                
                <div>
                    <label class="block text-gray-400 mb-2">Withdrawal Method</label>
                    <select class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-yellow-400">
                        <option>Bank Transfer</option>
                        <option>E-Wallet</option>
                        <option>Crypto</option>
                    </select>
                </div>
            </div>
            
            <button id="confirmCashOut" class="btn-spin w-full py-3 rounded-lg font-semibold text-gray-900">
                Withdraw Funds
            </button>
        </div>
    </div>
    
    <!-- Big Win Modal -->
    <div id="bigWinModal" class="modal fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 hidden">
        <div class="bg-yellow-500 rounded-xl p-8 max-w-lg w-full relative text-center">
            <h3 class="text-3xl font-bold mb-4 text-gray-900">BIG WIN!</h3>
            <p class="text-2xl font-bold mb-6" id="bigWinAmount">$1,250.00</p>
            <div class="flex justify-center mb-6">
                <img src="https://cdn-icons-png.flaticon.com/512/4392/4392525.png" class="w-16 h-16 animate-bounce mx-1" alt="Gold">
                <img src="https://cdn-icons-png.flaticon.com/512/2583/2583344.png" class="w-16 h-16 animate-bounce mx-1" alt="Diamond">
                <img src="https://cdn-icons-png.flaticon.com/512/2933/2933245.png" class="w-16 h-16 animate-bounce mx-1" alt="Ruby">
            </div>
            <button id="closeBigWinModal" class="btn-spin px-8 py-3 rounded-lg font-semibold text-gray-900">
                AWESOME! <i class="fas fa-smile ml-2"></i>
            </button>
        </div>
    </div>
    
    <script>
        // Game State
        const symbols = [
            { id: 'gold', name: 'Gold Bar', img: 'https://cdn-icons-png.flaticon.com/512/4392/4392525.png', multiplier: 50, isWild: true },
            { id: 'diamond', name: 'Diamond', img: 'https://cdn-icons-png.flaticon.com/512/2583/2583344.png', multiplier: 30 },
            { id: 'ruby', name: 'Ruby', img: 'https://cdn-icons-png.flaticon.com/512/2933/2933245.png', multiplier: 15 },
            { id: 'silver', name: 'Silver Coin', img: 'https://cdn-icons-png.flaticon.com/512/805/805417.png', multiplier: 10 },
            { id: 'bronze', name: 'Bronze Coin', img: 'https://cdn-icons-png.flaticon.com/512/217/217853.png', multiplier: 5 }
        ];
        
        const symbolProbabilities = [5, 10, 15, 30, 40]; // [gold, diamond, ruby, silver, bronze] percentages sum to 100
        
        let balance = 1250.00;
        let currentBet = 25;
        let isSpinning = false;
        let totalSpins = 0;
        let totalBets = 0;
        let totalWins = 0;
        let biggestWin = 0;
        let winsCount = 0;
        
        // DOM Elements
        const balanceDisplay = document.getElementById('balance');
        const currentBetDisplay = document.getElementById('currentBet');
        const winDisplay = document.getElementById('winDisplay');
        const winAmountDisplay = document.getElementById('winAmount');
        const spinBtn = document.getElementById('spinBtn');
        const betButtons = document.querySelectorAll('.bet-btn');
        const paytableSection = document.getElementById('paytableSection');
        const showPaytableBtn = document.getElementById('showPaytableBtn');
        const hidePaytableBtn = document.getElementById('hidePaytableBtn');
        const totalSpinsDisplay = document.getElementById('totalSpins');
        const totalBetsDisplay = document.getElementById('totalBets');
        const totalWinsDisplay = document.getElementById('totalWins');
        const biggestWinDisplay = document.getElementById('biggestWin');
        const winRateBar = document.getElementById('winRateBar');
        const winRateText = document.getElementById('winRateText');
        const spinHistory = document.getElementById('spinHistory');
        const emptyHistory = document.getElementById('emptyHistory');
        
        // Cash modals (same as in original)
        const cashInBtn = document.getElementById('cashInBtn');
        const cashOutBtn = document.getElementById('cashOutBtn');
        const cashInModal = document.getElementById('cashInModal');
        const cashOutModal = document.getElementById('cashOutModal');
        const closeCashInModal = document.getElementById('closeCashInModal');
        const closeCashOutModal = document.getElementById('closeCashOutModal');
        const confirmCashIn = document.getElementById('confirmCashIn');
        const confirmCashOut = document.getElementById('confirmCashOut');
        const cashInAmount = document.getElementById('cashInAmount');
        const cashOutAmount = document.getElementById('cashOutAmount');
        
        // Big win modal
        const bigWinModal = document.getElementById('bigWinModal');
        const bigWinAmount = document.getElementById('bigWinAmount');
        const closeBigWinModal = document.getElementById('closeBigWinModal');
        
        // Initialize the game
        function initGame() {
            updateBalance();
            createReels();
            updateStats();
            
            // Hide paytable by default
            paytableSection.classList.add('hidden');
        }
        
        // Create visual reels
        function createReels() {
            for (let i = 1; i <= 3; i++) {
                const reel = document.getElementById(`reel${i}symbols`);
                reel.innerHTML = '';
                
                // Add 10 symbols to each reel (5 symbols × 2 loops)
                for (let j = 0; j < 10; j++) {
                    const symbolIndex = j % symbols.length;
                    const symbol = symbols[symbolIndex];
                    
                    const symbolElement = document.createElement('div');
                    symbolElement.className = 'slot-symbol w-full h-full flex items-center justify-center';
                    symbolElement.dataset.symbol = symbol.id;
                    
                    const img = document.createElement('img');
                    img.src = symbol.img;
                    img.alt = symbol.name;
                    
                    symbolElement.appendChild(img);
                    reel.appendChild(symbolElement);
                }
            }
        }
        
        // Update balance display
        function updateBalance() {
            balanceDisplay.textContent = `$${balance.toFixed(2)}`;
        }
        
        // Update stats display
        function updateStats() {
            totalSpinsDisplay.textContent = totalSpins;
            totalBetsDisplay.textContent = `$${totalBets.toFixed(2)}`;
            totalWinsDisplay.textContent = `$${totalWins.toFixed(2)}`;
            biggestWinDisplay.textContent = `$${biggestWin.toFixed(2)}`;
            
            const winRate = totalSpins > 0 ? Math.round((winsCount / totalSpins) * 100) : 0;
            winRateBar.style.width = `${winRate}%`;
            winRateText.textContent = `${winRate}%`;
        }
        
        // Get a random symbol based on probabilities
        function getRandomSymbol() {
            const random = Math.random() * 100;
            let sum = 0;
            
            for (let i = 0; i < symbolProbabilities.length; i++) {
                sum += symbolProbabilities[i];
                if (random < sum) {
                    return symbols[i];
                }
            }
            
            return symbols[symbols.length - 1]; // fallback to bronze
        }
        
        // Spin the reels
        function spin() {
            if (isSpinning || balance < currentBet) return;
            
            // Deduct balance
            balance -= currentBet;
            totalSpins++;
            totalBets += currentBet;
            updateBalance();
            updateStats();
            
            isSpinning = true;
            spinBtn.disabled = true;
            winDisplay.classList.add('hidden');
            
            // Reset reel positions
            for (let i = 1; i <= 3; i++) {
                const reel = document.getElementById(`reel${i}`);
                reel.classList.add('reel-spin');
            }
            
            // Generate results
            const results = [
                getRandomSymbol(),
                getRandomSymbol(),
                getRandomSymbol()
            ];
            
            // Animate spinning
            const spinDuration = 1500 + Math.random() * 1000;
            
            setTimeout(() => {
                // Stop first reel
                stopReel(1, results[0]);
                
                setTimeout(() => {
                    // Stop second reel
                    stopReel(2, results[1]);
                    
                    setTimeout(() => {
                        // Stop third reel and check win
                        stopReel(3, results[2]);
                        
                        setTimeout(() => {
                            checkWin(results);
                            addToHistory(results);
                            isSpinning = false;
                            spinBtn.disabled = false;
                        }, 500);
                    }, 300);
                }, 300);
            }, spinDuration);
        }
        
        // Stop a reel at a specific symbol
        function stopReel(reelNumber, symbol) {
            const reel = document.getElementById(`reel${reelNumber}`);
            const reelSymbols = document.getElementById(`reel${reelNumber}symbols`);
            
            reel.classList.remove('reel-spin');
            
            // Find the symbol we want to display in the center
            const allSymbols = reelSymbols.querySelectorAll('.slot-symbol');
            let targetIndex = -1;
            
            for (let i = 0; i < allSymbols.length; i++) {
                if (allSymbols[i].dataset.symbol === symbol.id) {
                    targetIndex = i;
                    break;
                }
            }
            
            // If symbol not found (shouldn't happen), pick first one
            if (targetIndex === -1) targetIndex = 0;
            
            // Calculate position to center this symbol
            const reelHeight = reel.offsetHeight;
            const symbolHeight = reelHeight / 3; // We show 3 symbols at a time
            const targetPosition = -(targetIndex * symbolHeight) + symbolHeight;
            
            reelSymbols.style.transform = `translateY(${targetPosition}px)`;
        }
        
        // Check if the results are a win
        function checkWin(results) {
            // Consider wild symbols (gold bars)
            const a = results[0].isWild ? results[1] : results[0];
            const b = results[1].isWild ? results[0] : results[1];
            const c = results[2].isWild ? (results[1].isWild ? results[0] : results[1]) : results[2];
            
            if ((a.id === b.id || b.isWild || a.isWild) && (b.id === c.id || c.isWild || b.isWild)) {
                // Player wins! Check which symbol they matched
                let winningSymbol;
                
                if (!results[0].isWild) winningSymbol = results[0];
                else if (!results[1].isWild) winningSymbol = results[1];
                else winningSymbol = results[2];
                
                const winAmount = currentBet * winningSymbol.multiplier;
                balance += winAmount;
                totalWins += winAmount;
                
                if (winAmount > biggestWin) {
                    biggestWin = winAmount;
                }
                
                winsCount++;
                
                // Update display
                winAmountDisplay.textContent = winAmount.toFixed(2);
                winDisplay.classList.remove('hidden');
                winDisplay.classList.add('win-animation');
                
                updateBalance();
                updateStats();
                
                // Show big win modal if win is significant
                if (winAmount >= currentBet * 30) {
                    bigWinAmount.textContent = winAmount.toFixed(2);
                    bigWinModal.classList.remove('hidden');
                }
                
                setTimeout(() => {
                    winDisplay.classList.remove('win-animation');
                }, 3000);
            }
        }
        
        // Add spin result to history
        function addToHistory(results) {
            if (emptyHistory) emptyHistory.remove();
            
            const historyItem = document.createElement('div');
            historyItem.className = 'history-item bg-gray-900 p-3 rounded-lg mb-2 flex justify-between items-center';
            
            // Add timestamp
            const now = new Date();
            const timestamp = document.createElement('span');
            timestamp.className = 'text-xs text-gray-400';
            timestamp.textContent = now.toLocaleTimeString();
            historyItem.appendChild(timestamp);
            
            // Add symbols
            const symbolsContainer = document.createElement('div');
            symbolsContainer.className = 'flex items-center space-x-2';
            
            results.forEach(result => {
                const symbol = document.createElement('div');
                symbol.className = 'flex flex-col items-center';
                
                const img = document.createElement('img');
                img.src = result.img;
                img.alt = result.name;
                img.className = 'w-6 h-6';
                
                symbol.appendChild(img);
                symbolsContainer.appendChild(symbol);
            });
            
            historyItem.appendChild(symbolsContainer);
            
            // Add to top of history
            spinHistory.insertBefore(historyItem, spinHistory.firstChild);
            
            // Limit to 10 items
            if (spinHistory.children.length > 10) {
                spinHistory.removeChild(spinHistory.lastChild);
            }
        }
        
        // Event Listeners
        spinBtn.addEventListener('click', spin);
        
        // Bet buttons
        betButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                currentBet = parseInt(btn.dataset.bet);
                currentBetDisplay.textContent = currentBet;
                
                // Update active button
                betButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });
        
        // Paytable buttons
        showPaytableBtn.addEventListener('click', () => {
            paytableSection.classList.remove('hidden');
        });
        
        hidePaytableBtn.addEventListener('click', () => {
            paytableSection.classList.add('hidden');
        });
        
        // Cash modals (same as in original)
        cashInBtn.addEventListener('click', () => {
            cashInModal.classList.remove('hidden');
        });
        
        cashOutBtn.addEventListener('click', () => {
            cashOutModal.classList.remove('hidden');
        });
        
        closeCashInModal.addEventListener('click', () => {
            cashInModal.classList.add('hidden');
        });
        
        closeCashOutModal.addEventListener('click', () => {
            cashOutModal.classList.add('hidden');
        });
        
        confirmCashIn.addEventListener('click', () => {
            const amount = parseFloat(cashInAmount.value);
            if (amount > 0) {
                balance += amount;
                updateBalance();
                showNotification(`Successfully deposited $${amount.toFixed(2)}`);
                cashInAmount.value = '';
                cashInModal.classList.add('hidden');
            } else {
                alert('Please enter a valid amount');
            }
        });
        
        confirmCashOut.addEventListener('click', () => {
            const amount = parseFloat(cashOutAmount.value);
            if (amount > 0) {
                if (amount <= balance) {
                    balance -= amount;
                    updateBalance();
                    showNotification(`Successfully withdrew $${amount.toFixed(2)}. Processing may take 1-3 business days.`);
                    cashOutAmount.value = '';
                    cashOutModal.classList.add('hidden');
                } else {
                    alert('Insufficient funds');
                }
            } else {
                alert('Please enter a valid amount');
            }
        });
        
        // Big win modal
        closeBigWinModal.addEventListener('click', () => {
            bigWinModal.classList.add('hidden');
        });
        
        // Close modals when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === cashInModal) {
                cashInModal.classList.add('hidden');
            }
            if (e.target === cashOutModal) {
                cashOutModal.classList.add('hidden');
            }
            if (e.target === bigWinModal) {
                bigWinModal.classList.add('hidden');
            }
        });
        
        // Show notification
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg animate-fade-in-up';
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.add('animate-fade-out');
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 3000);
        }
        
        // Initialize the game
        document.addEventListener('DOMContentLoaded', initGame);
    </script>
</body>
</html>