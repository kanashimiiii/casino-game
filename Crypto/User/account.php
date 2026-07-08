<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SporeHub - Mining Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        spore: {
                            '50': '#f0fdf4',
                            '100': '#dcfce7',
                            '200': '#bbf7d0',
                            '300': '#86efac',
                            '400': '#4ade80',
                            '500': '#22c55e',
                            '600': '#16a34a',
                            '700': '#15803d',
                            '800': '#166534',
                            '900': '#14532d',
                            '950': '#052e16',
                            primary: '#22c55e',
                            dark: '#0a0a0a',
                            light: '#1a1a1a',
                            lighter: '#2a2a2a'
                        }
                    },
                    keyframes: {
                        pulse: {
                            '0%, 100%': { opacity: '1' },
                            '50%': { opacity: '0.5' }
                        },
                        shine: {
                            '0%': { backgroundPosition: '-200px 0' },
                            '100%': { backgroundPosition: 'calc(200px + 100%) 0' }
                        }
                    },
                    animation: {
                        pulse: 'pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        shine: 'shine 2s linear infinite'
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap');
        
        body {
            font-family: 'Roboto Mono', monospace;
            background-color: #0a0a0a;
            color: #f5f5f5;
        }
        
        .mining-rig {
            background: linear-gradient(to right, rgba(0, 255, 136, 0.1), transparent);
        }
        
        .feature-card {
            transition: all 0.3s ease;
            border: 1px solid rgba(34,197,94,0.1);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            border: 1px solid rgba(34,197,94,0.4);
            box-shadow: 0 10px 20px rgba(34,197,94,0.1);
        }
        
        .menu-item:hover {
            background: rgba(34,197,94,0.1);
        }
        
        .menu-item.active {
            background: rgba(0, 255, 136, 0.2);
            border-left: 3px solid #00ff88;
        }
        
        .gradient-text {
            background: linear-gradient(90deg, #22c55e, #86efac);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .modal {
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        
        .mining-card-gradient {
            background: linear-gradient(135deg, rgba(34,197,94,0.2), rgba(34,197,94,0.05));
        }
        
        .pulse-animation {
            animation: pulse 1.5s infinite;
        }
        
        .progress-bar {
            height: 8px;
            border-radius: 4px;
            background: linear-gradient(90deg, #22c55e, #86efac);
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #172a45;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #00ff88;
            border-radius: 3px;
        }
        
        .blink {
            animation: blink 1s infinite;
        }
        
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .mining-indicator {
            position: relative;
            display: inline-block;
            width: 12px;
            height: 12px;
            background-color: #22c55e;
            border-radius: 50%;
        }
        
        .mining-indicator::after {
            content: '';
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            border: 2px solid rgba(34,197,94,0.3);
            border-radius: 50%;
            animation: pulse 1.5s infinite;
        }
    </style>
</head>
<body class="flex h-screen">
    <!-- Sidebar Navigation -->
    <div class="hidden md:flex flex-col w-20 lg:w-64 bg-black bg-opacity-80 border-r border-spore-900 h-full p-4 space-y-4 backdrop-blur-sm">
        <div class="flex items-center justify-between px-2 py-4">
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 rounded-full bg-spore-primary flex items-center justify-center">
                    <i class="fas fa-spa text-spore-dark text-xl"></i>
                </div>
                <h1 class="text-spore-primary font-bold text-xl hidden lg:block orbitron">SporeHub</h1>
            </div>
            <button class="lg:hidden text-spore-primary">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <div class="flex-1 flex flex-col space-y-1">
            <a href="dashboard.php" class="menu-item flex items-center p-3 rounded-lg">
                <i class="fas fa-wallet text-spore-primary text-xl w-6 text-center"></i>
                <span class="ml-3 hidden lg:block">Dashboard</span>
            </a>
            <a href="mining.php" class="menu-item flex items-center p-3 rounded-lg">
                <i class="fas fa-digging text-spore-primary text-xl w-6 text-center"></i>
                <span class="ml-3 hidden lg:block">Mining</span>
            </a>
            <a href="../../Casino/casino.php" target="_blank" class="menu-item flex items-center p-3 rounded-lg">
                <i class="fas fa-dice text-spore-primary text-xl w-6 text-center"></i>
                <span class="ml-3 hidden lg:block">E-Casino</span>
            </a>
            <a href="account.php" class="menu-item active flex items-center p-3 rounded-lg">
                <i class="fas fa-user text-spore-primary text-xl w-6 text-center"></i>
                <span class="ml-3 hidden lg:block">Account</span>
            </a>
            <a href="settings.php" class="menu-item flex items-center p-3 rounded-lg">
                <i class="fas fa-cog text-spore-primary text-xl w-6 text-center"></i>
                <span class="ml-3 hidden lg:block">Settings</span>
            </a>
            <a href="helpcenter.php" class="menu-item flex items-center p-3 rounded-lg">
                <i class="fas fa-question-circle text-spore-primary text-xl w-6 text-center"></i>
                <span class="ml-3 hidden lg:block">Help Center</span>
            </a>
        </div>
        
        <div class="hidden lg:block">
            <div class="p-4 bg-spore-light rounded-lg">
                <h3 class="text-sm font-medium">Need assistance?</h3>
                <p class="text-xs text-gray-400 mt-1">Our team is available 24/7 to help you.</p>
                <button class="w-full mt-2 bg-spore-primary text-spore-dark py-2 rounded-md text-sm font-medium">Live Chat</button>
            </div>
        </div>
    </div>
    
    <!-- Mobile Bottom Navigation -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-spore-light flex justify-around py-2 z-10">
        <a href="dashboard.php" class="flex flex-col items-center text-gray-400">
            <i class="fas fa-wallet"></i>
            <span class="text-xs mt-1">Dashboard</span>
        </a>
        <a href="mining.php" class="flex flex-col items-center text-spore-primary">
            <i class="fas fa-digging"></i>
            <span class="text-xs mt-1">Mining</span>
        </a>
        <a href="../../Casino/casino.php" target="_blank" class="flex flex-col items-center text-gray-400">
            <i class="fas fa-dice"></i>
            <span class="text-xs mt-1">Casino</span>
        </a>
        <button onclick="toggleNotifications()" class="flex flex-col items-center text-gray-400 relative">
            <i class="fas fa-bell"></i>
            <span class="text-xs mt-1">Notifications</span>
            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center">3</span>
        </button>
    </div>
    
    <!-- Main Content -->
    <div class="flex-1 overflow-y-auto">
        <!-- Top Navigation -->
        <div class="bg-black bg-opacity-80 backdrop-blur-sm border-b border-spore-900 p-4 flex justify-between items-center sticky top-0 z-40">
            <h1 class="text-xl font-bold gradient-text">Account Settings</h1>
            <div class="flex items-center space-x-4">
                <button onclick="toggleNotifications()" class="relative p-2 rounded-full hover:bg-spore-light">
                    <i class="fas fa-bell text-spore-primary"></i>
                    <span class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                </button>
                <div class="flex items-center space-x-2">
                    <div class="h-10 w-10 rounded-full bg-spore-primary flex items-center justify-center">
                        <i class="fas fa-user text-spore-dark"></i>
                    </div>
                    <span class="hidden md:block">Username</span>
                    <i class="fas fa-chevron-down hidden md:block text-gray-400"></i>
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Account Information Card -->
            <div class="bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900 shadow-lg mb-6">
                <h2 class="text-xl font-bold mb-6">Profile Information</h2>
                
                <form>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-400 mb-2">Username</label>
                            <input type="text" value="Miner123" 
                                   class="w-full bg-spore-dark border border-spore-900 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-spore-primary">
                        </div>
                        
                        <div>
                            <label class="block text-gray-400 mb-2">Email Address</label>
                            <input type="email" value="miner@example.com" 
                                   class="w-full bg-spore-dark border border-spore-900 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-spore-primary">
                        </div>
                        
                        <div>
                            <label class="block text-gray-400 mb-2">First Name</label>
                            <input type="text" value="John" 
                                   class="w-full bg-spore-dark border border-spore-900 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-spore-primary">
                        </div>
                        
                        <div>
                            <label class="block text-gray-400 mb-2">Last Name</label>
                            <input type="text" value="Doe" 
                                   class="w-full bg-spore-dark border border-spore-900 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-spore-primary">
                        </div>
                    </div>
                    
                    <div class="mt-6">
                        <label class="block text-gray-400 mb-2">About</label>
                        <textarea class="w-full bg-spore-dark border border-spore-900 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-spore-primary h-24">Crypto enthusiast and professional miner since 2017</textarea>
                    </div>
                    
                    <div class="flex justify-end mt-8 space-x-4">
                        <button type="button" class="bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 px-6 rounded-lg font-medium">
                            Cancel
                        </button>
                        <button type="submit" class="bg-spore-primary hover:bg-spore-400 text-black py-2 px-6 rounded-lg font-medium">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Security Settings -->
            <div class="bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900 shadow-lg mb-6">
                <h2 class="text-xl font-bold mb-6">Security Settings</h2>
                
                <div class="space-y-6">
                    <div class="flex flex-col md:flex-row md:items-center justify-between p-4 bg-spore-dark rounded-lg">
                        <div>
                            <h3 class="font-medium">Change Password</h3>
                            <p class="text-sm text-gray-400">Last changed 3 months ago</p>
                        </div>
                        <button onclick="togglePasswordModal()" class="mt-2 md:mt-0 bg-spore-primary hover:bg-spore-400 text-black py-2 px-4 rounded-lg text-sm font-medium">
                            Change Password
                        </button>
                    </div>
                    
                    <div class="flex flex-col md:flex-row md:items-center justify-between p-4 bg-spore-dark rounded-lg">
                        <div>
                            <h3 class="font-medium">Two-Factor Authentication</h3>
                            <p class="text-sm text-gray-400">Currently disabled</p>
                        </div>
                        <button class="mt-2 md:mt-0 bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 px-4 rounded-lg text-sm font-medium">
                            Enable 2FA
                        </button>
                    </div>
                    
                    <div class="flex flex-col md:flex-row md:items-center justify-between p-4 bg-spore-dark rounded-lg">
                        <div>
                            <h3 class="font-medium">Active Sessions</h3>
                            <p class="text-sm text-gray-400">3 active sessions</p>
                        </div>
                        <button class="mt-2 md:mt-0 bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 px-4 rounded-lg text-sm font-medium">
                            View Sessions
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Connected Wallets -->
            <div class="bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900 shadow-lg">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold">Connected Wallets</h2>
                    <button class="bg-spore-primary hover:bg-spore-400 text-black py-2 px-4 rounded-lg text-sm font-medium">
                        Connect New Wallet
                    </button>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-spore-dark rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-full bg-spore-primary bg-opacity-10 flex items-center justify-center">
                                <i class="fas fa-wallet text-spore-primary"></i>
                            </div>
                            <div>
                                <h3 class="font-medium">SporeHub Wallet</h3>
                                <p class="text-sm text-gray-400">Main balance: 5,427.89 SPR</p>
                            </div>
                        </div>
                        <button class="text-red-400 hover:text-red-300">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-spore-dark rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-full bg-blue-900 bg-opacity-10 flex items-center justify-center">
                                <i class="fab fa-ethereum text-blue-400"></i>
                            </div>
                            <div>
                                <h3 class="font-medium">Ethereum Wallet</h3>
                                <p class="text-sm text-gray-400">0x1a2...f3e4</p>
                            </div>
                        </div>
                        <button class="text-red-400 hover:text-red-300">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 bg-spore-dark rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-full bg-orange-900 bg-opacity-10 flex items-center justify-center">
                                <i class="fab fa-bitcoin text-orange-400"></i>
                            </div>
                            <div>
                                <h3 class="font-medium">Bitcoin Wallet</h3>
                                <p class="text-sm text-gray-400">bc1q...xyz2</p>
                            </div>
                        </div>
                        <button class="text-red-400 hover:text-red-300">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Delete Account -->
            <div class="mt-6 bg-red-900 bg-opacity-10 border border-red-900 rounded-xl p-6">
                <h2 class="text-xl font-bold text-red-400 mb-2">Delete Account</h2>
                <p class="text-gray-400 mb-4">This will permanently delete your account and all associated data.</p>
                <button class="bg-red-900 hover:bg-red-800 text-red-300 py-2 px-4 rounded-lg text-sm font-medium">
                    Delete My Account
                </button>
            </div>
        </div>
    </div>
    
    <!-- Change Password Modal -->
    <div id="passwordModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 opacity-0 invisible transition-opacity">
        <div class="bg-black bg-opacity-80 backdrop-blur-sm rounded-xl w-full max-w-md max-h-[80vh] overflow-hidden mx-4 border border-spore-900">
            <div class="p-4 border-b border-spore-900 flex justify-between items-center">
                <h3 class="text-lg font-bold">Change Password</h3>
                <button onclick="togglePasswordModal()" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <form>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-400 mb-2">Current Password</label>
                            <input type="password" 
                                   class="w-full bg-spore-dark border border-spore-900 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-spore-primary">
                        </div>
                        
                        <div>
                            <label class="block text-gray-400 mb-2">New Password</label>
                            <input type="password" 
                                   class="w-full bg-spore-dark border border-spore-900 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-spore-primary">
                        </div>
                        
                        <div>
                            <label class="block text-gray-400 mb-2">Confirm New Password</label>
                            <input type="password" 
                                   class="w-full bg-spore-dark border border-spore-900 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-spore-primary">
                        </div>
                    </div>
                    
                    <div class="flex justify-end mt-8 space-x-4">
                        <button type="button" onclick="togglePasswordModal()" class="bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 px-6 rounded-lg font-medium">
                            Cancel
                        </button>
                        <button type="submit" class="bg-spore-primary hover:bg-spore-400 text-black py-2 px-6 rounded-lg font-medium">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
            <div class="bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900 shadow-lg mb-6 mining-card-gradient relative overflow-hidden">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI2MDAiIGhlaWdodD0iNjAwIiBvcGFjaXR5PSIwLjAiPgo8cmVjdCB3aWR0aD0iNjAwIiBoZWlnaHQ9IjYwMCIgZmlsbD0iIzAwMCI+PC9yZWN0Pgo8Y2lyY2xlIGN4PSI0MDAiIGN5PSI0MDAiIHI9IjEwMCIgZmlsbD0idXJsKCNteVJhZGlhbEdyYWRpZW50KSIgZmlsbC1vcGFjaXR5PSIwLjEiPjwvY2lyY2xlPgo8ZGVmcz4KPHJhZGlhbEdyYWRpZW50IGlkPSJteVJhZGlhbEdyYWRpZW50IiBjeD0iNTAwIiBjeT0iNTAwIiByPSI1MDAiIGdyYWRpZW50VW5pdHM9InVzZXJTcGFjZU9uVXNlIj4KPHN0b3Agb2Zmc2V0PSIwJSIgc3RvcC1jb2xvcj0iIzIyYzU1ZSIgc3RvcC1vcGFjaXR5PSIwLjUiPjwvc3RvcD4KPHN0b3Agb2Zmc2V0PSIxMDAlIiBzdG9wLWNvbG9yPSIjMjJjNTVlIiBzdG9wLW9wYWNpdHk9IjAiPjwvc3RvcD4KPC9yYWRpYWxHcmFkaWVudD4KPC9kZWZzPgo8L3N2Zz4=')] bg-no-repeat bg-[position:80%_20%] opacity-10 pointer-events-none"></div>
                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div>
                        <h2 class="text-gray-400">Mining Status</h2>
                        <div class="flex items-center space-x-4 mt-2">
                            <div class="relative">
                                <div class="w-16 h-16 rounded-full bg-spore-primary bg-opacity-10 flex items-center justify-center">
                                    <i class="fas fa-server text-spore-primary text-2xl"></i>
                                </div>
                                <div class="absolute -top-1 -right-1 w-5 h-5 bg-spore-primary rounded-full flex items-center justify-center">
                                    <i class="fas fa-check text-xs text-spore-dark"></i>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <h3 class="text-2xl font-bold orbitron">Active</h3>
                                <p class="text-gray-400 text-sm">Connected to SporeHub Mining Pool</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 md:mt-0 w-full md:w-auto">
                        <div class="flex items-center justify-between space-x-8">
                            <div>
                                <p class="text-gray-400 text-sm">Current Session</p>
                                <p class="font-mono text-lg">04:18:32</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Last Block Found</p>
                                <p class="font-mono text-lg">12m ago</p>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Next Reward In</p>
                                <p class="font-mono text-lg orbitron blinking">~3:45</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-sm font-medium text-gray-300">Current Hashrate</span>
                        <span class="text-sm font-bold text-spore-primary">125.4 MH/s</span>
                    </div>
                    <div class="w-full bg-spore-dark rounded-full h-2.5">
                        <div class="progress-bar h-2.5 rounded-full" style="width: 78%"></div>
                    </div>
                    <div class="flex justify-between items-center mt-2">
                        <span class="text-xs text-gray-400">0 MH/s</span>
                        <span class="text-xs text-gray-400">160 MH/s</span>
                    </div>
                </div>
                
                <div class="flex flex-wrap justify-center md:justify-between gap-4 mt-8">
                    <button id="miningToggle" class="relative overflow-hidden flex-1 min-w-[200px] bg-spore-primary hover:bg-spore-400 text-black py-3 px-6 rounded-lg font-bold flex items-center justify-center space-x-3 transition">
                        <div class="flex items-center space-x-3 z-10">
                            <i class="fas fa-power-off"></i>
                            <span class="orbitron">STOP MINING</span>
                        </div>
                        <div class="absolute inset-0 bg-spore-primary opacity-0 hover:opacity-20 transition"></div>
                    </button>
                    
                    <button class="flex-1 min-w-[200px] bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-3 px-6 rounded-lg font-medium flex items-center justify-center space-x-3">
                        <i class="fas fa-cog"></i>
                        <span>SETTINGS</span>
                    </button>
                    
                    <button class="flex-1 min-w-[200px] bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-3 px-6 rounded-lg font-medium flex items-center justify-center space-x-3">
                        <i class="fas fa-chart-line"></i>
                        <span>STATS</span>
                    </button>
                </div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Mining Performance -->
                <div class="lg:col-span-2 bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-bold">Mining Performance</h2>
                        <div class="flex space-x-2">
                            <button class="px-3 py-1 text-xs bg-spore-primary bg-opacity-10 text-spore-primary rounded">24h</button>
                            <button class="px-3 py-1 text-xs bg-spore-light hover:bg-spore-lighter rounded">7d</button>
                            <button class="px-3 py-1 text-xs bg-spore-light hover:bg-spore-lighter rounded">1m</button>
                        </div>
                    </div>
                    
                    <!-- Placeholder for mining chart -->
                    <div class="mining-rig h-64 rounded-lg flex items-center justify-center relative">
                        <div class="absolute inset-0 grid grid-cols-4 grid-rows-2 gap-4 p-4 opacity-5">
                            <div class="bg-spore-primary rounded"></div>
                            <div class="bg-spore-primary rounded"></div>
                            <div class="bg-spore-primary rounded"></div>
                            <div class="bg-spore-primary rounded"></div>
                            <div class="bg-spore-primary rounded"></div>
                            <div class="bg-spore-primary rounded"></div>
                            <div class="bg-spore-primary rounded"></div>
                            <div class="bg-spore-primary rounded"></div>
                        </div>
                        <div class="text-center p-4 z-10">
                            <i class="fas fa-microchip text-4xl text-spore-primary mb-2 blink"></i>
                            <h3 class="text-xl font-bold mb-1">Hashing Power</h3>
                            <p class="text-spore-primary text-lg font-mono mb-2">125.4 MH/s</p>
                            <p class="text-gray-400">Performance metrics visualized here</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                        <div class="bg-spore-dark p-4 rounded-lg">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="text-gray-400 text-sm">Accepted Shares</span>
                                    <p class="text-2xl">1,428</p>
                                </div>
                                <div class="bg-green-900 bg-opacity-30 p-2 rounded-full">
                                    <i class="fas fa-check-circle text-green-400"></i>
                                </div>
                            </div>
                            <div class="mt-2">
                                <span class="text-xs text-gray-400">+42 in last hour</span>
                            </div>
                        </div>
                        <div class="bg-spore-dark p-4 rounded-lg">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="text-gray-400 text-sm">Rejected Shares</span>
                                    <p class="text-2xl">12</p>
                                </div>
                                <div class="bg-red-900 bg-opacity-30 p-2 rounded-full">
                                    <i class="fas fa-times-circle text-red-400"></i>
                                </div>
                            </div>
                            <div class="mt-2">
                                <span class="text-xs text-gray-400">0.83% rejection rate</span>
                            </div>
                        </div>
                        <div class="bg-spore-dark p-4 rounded-lg">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="text-gray-400 text-sm">Hardware Temp</span>
                                    <p class="text-2xl">64°C</p>
                                </div>
                                <div class="bg-orange-900 bg-opacity-30 p-2 rounded-full">
                                    <i class="fas fa-temperature-high text-orange-400"></i>
                                </div>
                            </div>
                            <div class="mt-2">
                                <span class="text-xs text-gray-400">70% fan speed</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Mining Pool Stats -->
                <div class="bg-spore-light rounded-xl p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-bold">Pool Statistics</h2>
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 bg-spore-primary rounded-full pulse-animation"></div>
                            <span class="text-xs text-spore-primary">LIVE</span>
                        </div>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="p-3 bg-spore-dark rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-sm text-gray-400">Pool Hashrate</span>
                                    <p class="text-xl">14.52 <span class="text-sm">TH/s</span></p>
                                </div>
                                <div class="bg-spore-primary bg-opacity-10 p-2 rounded-full">
                                    <i class="fas fa-network-wired text-spore-primary"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-3 bg-spore-dark rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-sm text-gray-400">Pool Fee</span>
                                    <p class="text-xl">1.0 <span class="text-sm">%</span></p>
                                </div>
                                <div class="bg-spore-primary bg-opacity-10 p-2 rounded-full">
                                    <i class="fas fa-percentage text-spore-primary"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-3 bg-spore-dark rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-sm text-gray-400">Minimum Payout</span>
                                    <p class="text-xl">10 <span class="text-sm">SPR</span></p>
                                </div>
                                <div class="bg-spore-primary bg-opacity-10 p-2 rounded-full">
                                    <i class="fas fa-wallet text-spore-primary"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-3 bg-spore-dark rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-sm text-gray-400">Active Miners</span>
                                    <p class="text-xl">2,847</p>
                                </div>
                                <div class="bg-spore-primary bg-opacity-10 p-2 rounded-full">
                                    <i class="fas fa-users text-spore-primary"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-3 bg-spore-dark rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-sm text-gray-400">Your Contribution</span>
                                    <p class="text-xl">0.86 <span class="text-sm">%</span></p>
                                </div>
                                <div class="bg-spore-primary bg-opacity-10 p-2 rounded-full">
                                    <i class="fas fa-project-diagram text-spore-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 pt-6 border-t border-spore-lighter">
                        <h3 class="text-lg font-medium mb-3">Pool Configuration</h3>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400">Server</span>
                                <span class="font-mono">pool.sporehub.com:3333</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400">Worker</span>
                                <span class="font-mono">username.rig1</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-400">Password</span>
                                <span class="font-mono">x</span>
                            </div>
                        </div>
                        
                        <button class="w-full mt-4 bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 rounded-lg font-medium">
                            <i class="fas fa-copy mr-2"></i>Copy Configuration
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Recent Payments -->
            <div class="bg-spore-light rounded-xl p-6 mt-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-bold">Recent Mining Rewards</h2>
                    <button class="text-spore-primary text-sm">View All</button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-gray-400 text-left border-b border-spore-dark">
                                <th class="pb-3">Date</th>
                                <th class="pb-3">Amount</th>
                                <th class="pb-3">Value</th>
                                <th class="pb-3">Hashrate</th>
                                <th class="pb-3">Duration</th>
                                <th class="pb-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-spore-dark hover:bg-spore-dark">
                                <td class="py-3">Today, 08:42</td>
                                <td class="font-mono text-spore-primary">+8.42 SPR</td>
                                <td class="font-mono">$4.41</td>
                                <td class="font-mono">124.7 MH/s</td>
                                <td class="font-mono">4h 23m</td>
                                <td><span class="px-2 py-1 bg-green-900 bg-opacity-30 text-green-400 text-xs rounded-full">Confirmed</span></td>
                            </tr>
                            <tr class="border-b border-spore-dark hover:bg-spore-dark">
                                <td class="py-3">Yesterday, 20:15</td>
                                <td class="font-mono text-spore-primary">+15.27 SPR</td>
                                <td class="font-mono">$7.99</td>
                                <td class="font-mono">127.1 MH/s</td>
                                <td class="font-mono">7h 56m</td>
                                <td><span class="px-2 py-1 bg-green-900 bg-opacity-30 text-green-400 text-xs rounded-full">Confirmed</span></td>
                            </tr>
                            <tr class="border-b border-spore-dark hover:bg-spore-dark">
                                <td class="py-3">Yesterday, 08:06</td>
                                <td class="font-mono text-spore-primary">+7.85 SPR</td>
                                <td class="font-mono">$4.11</td>
                                <td class="font-mono">118.3 MH/s</td>
                                <td class="font-mono">4h 41m</td>
                                <td><span class="px-2 py-1 bg-green-900 bg-opacity-30 text-green-400 text-xs rounded-full">Confirmed</span></td>
                            </tr>
                            <tr class="border-b border-spore-dark hover:bg-spore-dark">
                                <td class="py-3">2 days ago, 19:33</td>
                                <td class="font-mono text-spore-primary">+13.64 SPR</td>
                                <td class="font-mono">$7.14</td>
                                <td class="font-mono">125.9 MH/s</td>
                                <td class="font-mono">7h 12m</td>
                                <td><span class="px-2 py-1 bg-green-900 bg-opacity-30 text-green-400 text-xs rounded-full">Confirmed</span></td>
                            </tr>
                            <tr class="hover:bg-spore-dark">
                                <td class="py-3">2 days ago, 08:54</td>
                                <td class="font-mono text-spore-primary">+8.23 SPR</td>
                                <td class="font-mono">$4.31</td>
                                <td class="font-mono">122.4 MH/s</td>
                                <td class="font-mono">4h 38m</td>
                                <td><span class="px-2 py-1 bg-green-900 bg-opacity-30 text-green-400 text-xs rounded-full">Confirmed</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Estimated Rewards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                <div class="bg-spore-dark rounded-xl p-6">
                    <h2 class="text-lg font-bold mb-4">Estimated Rewards</h2>
                    <div class="space-y-6">
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-400">Daily</span>
                                <span class="font-mono text-xl">18.2 <span class="text-sm">SPR</span></span>
                            </div>
                            <div class="w-full bg-spore-900 rounded-full h-2">
                                <div class="bg-spore-primary h-2 rounded-full" style="width: 70%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-400">Weekly</span>
                                <span class="font-mono text-xl">127.4 <span class="text-sm">SPR</span></span>
                            </div>
                            <div class="w-full bg-spore-900 rounded-full h-2">
                                <div class="bg-spore-primary h-2 rounded-full" style="width: 45%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-gray-400">Monthly</span>
                                <span class="font-mono text-xl">546.0 <span class="text-sm">SPR</span></span>
                            </div>
                            <div class="w-full bg-spore-900 rounded-full h-2">
                                <div class="bg-spore-primary h-2 rounded-full" style="width: 20%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-spore-dark rounded-xl p-6">
                    <h2 class="text-lg font-bold mb-4">Upcoming Payout</h2>
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <p class="text-gray-400">Current Balance</p>
                            <p class="text-3xl font-mono text-spore-primary">7.24 <span class="text-xl">SPR</span></p>
                        </div>
                        <div class="text-right">
                            <p class="text-gray-400">Minimum Payout</p>
                            <p class="text-3xl font-mono">10.00 <span class="text-xl">SPR</span></p>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-sm text-gray-400">Progress to Payout</span>
                        </div>
                        <div class="w-full bg-spore-900 rounded-full h-3">
                            <div class="bg-gradient-to-r from-spore-primary to-spore-400 h-3 rounded-full" style="width: 72.4%"></div>
                        </div>
                        <div class="flex justify-between items-center mt-1">
                            <span class="text-xs text-gray-400">0 SPR</span>
                            <span class="text-xs text-gray-400">10 SPR</span>
                        </div>
                    </div>
                    
                    <div class="bg-spore-light p-4 rounded-lg">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-400 text-sm">Estimated Time Left</p>
                                <p class="text-lg">~18 hours</p>
                            </div>
                            <button class="bg-spore-primary text-spore-dark py-2 px-4 rounded-md text-sm font-medium hover:bg-opacity-90 disabled:opacity-50" disabled>
                                Request Early
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Notifications Modal -->
    <div id="notificationsModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 opacity-0 invisible transition-opacity">
        <div class="bg-black bg-opacity-80 backdrop-blur-sm rounded-xl w-full max-w-md max-h-[80vh] overflow-hidden mx-4 border border-spore-900">
            <div class="p-4 border-b border-spore-900 flex justify-between items-center">
                <h3 class="text-lg font-bold">Notifications</h3>
                <button onclick="toggleNotifications()" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="overflow-y-auto max-h-[65vh]">
                <div class="p-4 hover:bg-spore-dark cursor-pointer border-b border-spore-dark">
                    <div class="flex items-start space-x-3">
                        <div class="bg-green-900 bg-opacity-30 p-2 rounded-full mt-1">
                            <i class="fas fa-check-circle text-spore-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-medium">Mining Reward Sent</h4>
                            <p class="text-sm text-gray-400">Your daily mining reward of 18.24 SPR has been sent to your wallet</p>
                            <p class="text-xs text-gray-500 mt-1">2 hours ago</p>
                        </div>
                    </div>
                </div>
                
                <div class="p-4 hover:bg-spore-dark cursor-pointer border-b border-spore-dark">
                    <div class="flex items-start space-x-3">
                        <div class="bg-blue-900 bg-opacity-30 p-2 rounded-full mt-1">
                            <i class="fas fa-info-circle text-blue-400"></i>
                        </div>
                        <div>
                            <h4 class="font-medium">Mining Pool Update</h4>
                            <p class="text-sm text-gray-400">SporeHub Pool v2.1 has been released with 5% higher efficiency</p>
                            <p class="text-xs text-gray-500 mt-1">6 hours ago</p>
                        </div>
                    </div>
                </div>
                
                <div class="p4 hover:bg-spore-dark cursor-pointer border-b border-spore-dark">
                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-900 bg-opacity-30 p-2 rounded-full mt-1">
                            <i class="fas fa-bolt text-purple-400"></i>
                        </div>
                        <div>
                            <h4 class="font-medium">Hashrate Increased</h4>
                            <p class="text-sm text-gray-400">Your hashrate has increased to 125.4 MH/s (+8.2%)</p>
                            <p class="text-xs text-gray-500 mt-1">Yesterday</p>
                        </div>
                    </div>
                </div>
                
                <div class="p-4 hover:bg-spore-dark cursor-pointer">
                    <div class="flex items-start space-x-3">
                        <div class="bg-yellow-900 bg-opacity-30 p-2 rounded-full mt-1">
                            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                        </div>
                        <div>
                            <h4 class="font-medium">Connection Issue</h4>
                            <p class="text-sm text-gray-400">Miner briefly disconnected (2 minutes) - now resolved</p>
                            <p class="text-xs text-gray-500 mt-1">2 days ago</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-4 border-t border-spore-dark text-center">
                <button class="text-spore-primary hover:underline">Mark all as read</button>
            </div>
        </div>
    </div>
    
    <script>
        function toggleNotifications() {
            const modal = document.getElementById('notificationsModal');
            if (modal.classList.contains('opacity-0')) {
                modal.classList.remove('opacity-0', 'invisible');
                modal.classList.add('opacity-100', 'visible');
            } else {
                modal.classList.remove('opacity-100', 'visible');
                modal.classList.add('opacity-0', 'invisible');
            }
        }
        
        // Close modal when clicking outside
        document.addEventListener('click', function(event) {
            const modal = document.getElementById('notificationsModal');
            if (event.target === modal) {
                modal.classList.remove('opacity-100', 'visible');
                modal.classList.add('opacity-0', 'invisible');
            }
        });
        
        function togglePasswordModal() {
            const modal = document.getElementById('passwordModal');
            if (modal.classList.contains('opacity-0')) {
                modal.classList.remove('opacity-0', 'invisible');
                modal.classList.add('opacity-100', 'visible');
            } else {
                modal.classList.remove('opacity-100', 'visible');
                modal.classList.add('opacity-0', 'invisible');
            }
        }
    </script>
</body>
</html>