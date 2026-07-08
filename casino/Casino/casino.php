<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuckyStar E-Casino</title>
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
        
        .game-card {
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #1a1b2f 0%, #2a2b43 100%);
        }
        
        .game-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
        }
        
        .hot-game-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            background: linear-gradient(135deg, #ff4d4d 0%, #f71d1d 100%);
            box-shadow: 0 4px 10px rgba(247, 29, 29, 0.4);
        }
        
        .coming-soon-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #ffc107 0%, #f7931e 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(247, 147, 30, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 41, 59, 0.4);
        }
        
        .modal {
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
        }
        
        .modal.active {
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>
<body class="min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="flex flex-col md:flex-row justify-between items-center mb-12">
            <div class="flex items-center mb-6 md:mb-0">
                <i class="fas fa-dice text-3xl text-yellow-400 mr-3"></i>
                <h1 class="header text-3xl md:text-4xl font-bold text-yellow-400">LuckyStar</h1>
            </div>
            
            <!-- User Profile -->
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <img src="https://randomuser.me/api/portraits/men/42.jpg" alt="User" class="w-12 h-12 rounded-full border-2 border-yellow-400">
                    <div class="absolute -bottom-1 -right-1 bg-green-500 w-4 h-4 rounded-full border-2 border-gray-800"></div>
                </div>
                <span class="font-semibold">John_Doe</span>
                <button class="text-gray–400 hover:text-white">
                    <i class="fas fa-cog text-xl"></i>
                </button>
            </div>
        </header>
        
        <!-- Balance Card -->
        <div class="balance-card rounded-xl p-6 mb-12 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-32 h-32 bg-yellow-400 rounded-full opacity-10"></div>
            <div class="absolute -right-20 top-20 w-40 h-40 bg-purple-500 rounded-full opacity-10"></div>
            
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <p class="text-gray-400 mb-2">Your Balance</p>
                    <h2 class="text-3xl md:text-4xl font-bold" id="balance">$1,250.00</h2>
                </div>
                
                <div class="flex space-x-4">
                    <button id="cashInBtn" class="btn-primary px-6 py-3 rounded-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i> Cash In
                    </button>
                    <button id="cashOutBtn" class="btn-secondary px-6 py-3 rounded-lg font-semibold text-white flex items-center">
                        <i class="fas fa-minus-circle mr-2"></i> Cash Out
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Hot Games Section -->
        <section class="mb-16">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold">🔥 Hot Games</h2>
                <a href="#" class="text-gray-400 hover:text-yellow-400 flex items-center">
                    View All <i class="fas fa-chevron-right ml-1 text-sm"></i>
                </a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <!-- Game 1 -->
                <div class="game-card relative rounded-xl overflow-hidden cursor-pointer group">
                    <div class="hot-game-badge px-3 py-1 rounded-full text-xs font-bold text-white">HOT</div>
                    <img src="https://via.placeholder.com/300x200/1a1b2f/2a2b43?text=Mega+Slots" alt="Mega Slots" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold mb-2">Mega Slots</h3>
                        <p class="text-gray-400 text-sm mb-3">Spin to win big jackpots with exciting bonuses</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-500">Min Bet:</span>
                                <span class="text-yellow-400 ml-1">$5</span>
                            </div>
                            <button class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold">Play Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Game 2 -->
                <div class="game-card relative rounded-xl overflow-hidden cursor-pointer group">
                    <div class="hot-game-badge px-3 py-1 rounded-full text-xs font-bold text-white">TRENDING</div>
                    <img src="https://via.placeholder.com/300x200/1a1b2f/2a2b43?text=Roulette" alt="Roulette" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold mb-2">European Roulette</h3>
                        <p class="text-gray-400 text-sm mb-3">Classic casino game with high stakes</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-500">Min Bet:</span>
                                <span class="text-yellow-400 ml-1">$10</span>
                            </div>
                            <button class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold">Play Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Game 3 -->
                <div class="game-card relative rounded-xl overflow-hidden cursor-pointer group">
                    <img src="https://via.placeholder.com/300x200/1a1b2f/2a2b43?text=Blackjack" alt="Blackjack" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold mb-2">VIP Blackjack</h3>
                        <p class="text-gray-400 text-sm mb-3">High roller tables with live dealers</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-500">Min Bet:</span>
                                <span class="text-yellow-400 ml-1">$50</span>
                            </div>
                            <button class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold">Play Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Game 4 -->
                <div class="game-card relative rounded-xl overflow-hidden cursor-pointer group">
                    <img src="https://via.placeholder.com/300x200/1a1b2f/2a2b43?text=Poker+Pro" alt="Poker Pro" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold mb-2">Texas Hold'em Pro</h3>
                        <p class="text-gray-400 text-sm mb-3">Compete against professional players</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-500">Min Bet:</span>
                                <span class="text-yellow-400 ml-1">$20</span>
                            </div>
                            <button class="btn-primary px-4 py-2 rounded-lg text-sm font-semibold">Play Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- All Games Section -->
        <section>
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold">🎰 All Games</h2>
                <div class="flex space-x-2">
                    <button class="bg-gray-800 text-white px-3 py-1 rounded-lg text-sm">Slots</button>
                    <button class="bg-gray-800 text-white px-3 py-1 rounded-lg text-sm">Card Games</button>
                    <button class="bg-gray-800 text-white px-3 py-1 rounded-lg text-sm">Roulette</button>
                    <button class="bg-gray-800 text-white px-3 py-1 rounded-lg text-sm">Live</button>
                </div>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <!-- Game 1 -->
                <div class="game-card rounded-xl overflow-hidden cursor-pointer group">
                    <img src="https://via.placeholder.com/300x200/1a1b2f/2a2b43?text=Fortune+Wheel" alt="Fortune Wheel" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-1">Fortune Wheel</h3>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-500">Min Bet:</span>
                                <span class="text-yellow-400 ml-1">$2</span>
                            </div>
                            <button class="btn-primary px-3 py-1 rounded-lg text-xs font-semibold">Play Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Game 2 -->
                <div class="game-card rounded-xl overflow-hidden cursor-pointer group">
                    <img src="https://via.placeholder.com/300x200/1a1b2f/2a2b43?text=Joker+Slots" alt="Joker Slots" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-1">Joker Slots</h3>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-500">Min Bet:</span>
                                <span class="text-yellow-400 ml-1">$1</span>
                            </div>
                            <button class="btn-primary px-3 py-1 rounded-lg text-xs font-semibold">Play Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Game 3 -->
                <div class="game-card rounded-xl overflow-hidden cursor-pointer group">
                    <img src="https://via.placeholder.com/300x200/1a1b2f/2a2b43?text=Baccarat" alt="Baccarat" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-1">VIP Baccarat</h3>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-500">Min Bet:</span>
                                <span class="text-yellow-400 ml-1">$25</span>
                            </div>
                            <button class="btn-primary px-3 py-1 rounded-lg text-xs font-semibold">Play Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Coming Soon Game 1 -->
                <div class="game-card rounded-xl overflow-hidden cursor-pointer group relative">
                    <div class="coming-soon-overlay">
                        <span class="bg-yellow-500 text-gray-900 px-3 py-1 rounded-full text-xs font-bold">COMING SOON</span>
                    </div>
                    <img src="https://via.placeholder.com/300x200/1a1b2f/2a2b43?text=Crazy+Monkey" alt="Crazy Monkey" class="w-full h-40 object-cover opacity-70">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-1 text-gray-500">Crazy Monkey</h3>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-500">Min Bet:</span>
                                <span class="text-gray-500 ml-1">TBD</span>
                            </div>
                            <button class="bg-gray-700 text-gray-500 px-3 py-1 rounded-lg text-xs font-semibold" disabled>Coming Soon</button>
                        </div>
                    </div>
                </div>
                
                <!-- Game 4 -->
                <div class="game-card rounded-xl overflow-hidden cursor-pointer group">
                    <img src="https://via.placeholder.com/300x200/1a1b2f/2a2b43?text=Dragon+Tiger" alt="Dragon Tiger" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-1">Dragon Tiger</h3>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-500">Min Bet:</span>
                                <span class="text-yellow-400 ml-1">$5</span>
                            </div>
                            <button class="btn-primary px-3 py-1 rounded-lg text-xs font-semibold">Play Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Game 5 -->
                <div class="game-card rounded-xl overflow-hidden cursor-pointer group">
                    <img src="https://via.placeholder.com/300x200/1a1b2f/2a2b43?text=Sic+Bo" alt="Sic Bo" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-1">Sic Bo Deluxe</h3>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-500">Min Bet:</span>
                                <span class="text-yellow-400 ml-1">$5</span>
                            </div>
                            <button class="btn-primary px-3 py-1 rounded-lg text-xs font-semibold">Play Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Coming Soon Game 2 -->
                <div class="game-card rounded-xl overflow-hidden cursor-pointer group relative">
                    <div class="coming-soon-overlay">
                        <span class="bg-yellow-500 text-gray-900 px-3 py-1 rounded-full text-xs font-bold">COMING SOON</span>
                    </div>
                    <img src="https://via.placeholder.com/300x200/1a1b2f/2a2b43?text=Money+Train" alt="Money Train" class="w-full h-40 object-cover opacity-70">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-1 text-gray-500">Money Train 3</h3>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-500">Min Bet:</span>
                                <span class="text-gray-500 ml-1">TBD</span>
                            </div>
                            <button class="bg-gray-700 text-gray-500 px-3 py-1 rounded-lg text-xs font-semibold" disabled>Coming Soon</button>
                        </div>
                    </div>
                </div>
                
                <!-- Game 6 -->
                <div class="game-card rounded-xl overflow-hidden cursor-pointer group">
                    <img src="https://via.placeholder.com/300x200/1a1b2f/2a2b43?text=Live+Dealers" alt="Live Dealers" class="w-full h-40 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-1">Live Dealers Studio</h3>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-500">Min Bet:</span>
                                <span class="text-yellow-400 ml-1">$10</span>
                            </div>
                            <button class="btn-primary px-3 py-1 rounded-lg text-xs font-semibold">Play Now</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    
    <!-- Cash In Modal -->
    <div id="cashInModal" class="modal fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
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
            
            <button id="confirmCashIn" class="btn-primary w-full py-3 rounded-lg font-semibold text-gray-900">
                Deposit Funds
            </button>
        </div>
    </div>
    
    <!-- Cash Out Modal -->
    <div id="cashOutModal" class="modal fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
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
            
            <button id="confirmCashOut" class="btn-primary w-full py-3 rounded-lg font-semibold text-gray-900">
                Withdraw Funds
            </button>
        </div>
    </div>
    
    <script>
        // Balance management
        let balance = 1250.00;
        
        // Modal functionality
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
        const balanceDisplay = document.getElementById('balance');
        
        // Show cash in modal
        cashInBtn.addEventListener('click', () => {
            cashInModal.classList.add('active');
        });
        
        // Show cash out modal
        cashOutBtn.addEventListener('click', () => {
            cashOutModal.classList.add('active');
        });
        
        // Close modals
        closeCashInModal.addEventListener('click', () => {
            cashInModal.classList.remove('active');
        });
        
        closeCashOutModal.addEventListener('click', () => {
            cashOutModal.classList.remove('active');
        });
        
        // Confirm cash in
        confirmCashIn.addEventListener('click', () => {
            const amount = parseFloat(cashInAmount.value);
            if (amount > 0) {
                balance += amount;
                updateBalance();
                showNotification(`Successfully deposited $${amount.toFixed(2)}`);
                cashInAmount.value = '';
                cashInModal.classList.remove('active');
            } else {
                alert('Please enter a valid amount');
            }
        });
        
        // Confirm cash out
        confirmCashOut.addEventListener('click', () => {
            const amount = parseFloat(cashOutAmount.value);
            if (amount > 0) {
                if (amount <= balance) {
                    balance -= amount;
                    updateBalance();
                    showNotification(`Successfully withdrew $${amount.toFixed(2)}. Processing may take 1-3 business days.`);
                    cashOutAmount.value = '';
                    cashOutModal.classList.remove('active');
                } else {
                    alert('Insufficient funds');
                }
            } else {
                alert('Please enter a valid amount');
            }
        });
        
        // Update balance display
        function updateBalance() {
            balanceDisplay.textContent = `$${balance.toFixed(2)}`;
        }
        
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
        
        // Close modals when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === cashInModal) {
                cashInModal.classList.remove('active');
            }
            if (e.target === cashOutModal) {
                cashOutModal.classList.remove('active');
            }
        });
    </script>
</body>
</html>