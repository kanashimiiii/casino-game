<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SporeHub - Help Center</title>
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
        
        .gradient-text {
            background: linear-gradient(90deg, #22c55e, #86efac);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .menu-item:hover {
            background: rgba(34,197,94,0.1);
        }
        
        .menu-item.active {
            background: rgba(0, 255, 136, 0.2);
            border-left: 3px solid #00ff88;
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
        
        /* Accordion styling */
        .accordion-item {
            border-bottom: 1px solid rgba(34,197,94,0.1);
        }
        
        .accordion-header {
            transition: all 0.3s ease;
        }
        
        .accordion-header:hover {
            background: rgba(34,197,94,0.05);
        }
        
        .accordion-header.active {
            background: rgba(34,197,94,0.1);
        }
        
        .accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #1a1a1a;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #22c55e;
            border-radius: 3px;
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
            <a href="account.php" class="menu-item flex items-center p-3 rounded-lg">
                <i class="fas fa-user text-spore-primary text-xl w-6 text-center"></i>
                <span class="ml-3 hidden lg:block">Account</span>
            </a>
            <a href="settings.php" class="menu-item flex items-center p-3 rounded-lg">
                <i class="fas fa-cog text-spore-primary text-xl w-6 text-center"></i>
                <span class="ml-3 hidden lg:block">Settings</span>
            </a>
            <a href="helpcenter.php" class="menu-item active flex items-center p-3 rounded-lg">
                <i class="fas fa-question-circle text-spore-primary text-xl w-6 text-center"></i>
                <span class="ml-3 hidden lg:block">Help Center</span>
            </a>
        </div>
        
        <div class="hidden lg:block">
            <div class="p-4 bg-spore-light rounded-lg">
                <h3 class="text-sm font-medium">Need immediate help?</h3>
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
        <a href="mining.php" class="flex flex-col items-center text-gray-400">
            <i class="fas fa-digging"></i>
            <span class="text-xs mt-1">Mining</span>
        </a>
        <a href="../../Casino/casino.php" target="_blank" class="flex flex-col items-center text-gray-400">
            <i class="fas fa-dice"></i>
            <span class="text-xs mt-1">Casino</span>
        </a>
        <a href="helpcenter.php" class="flex flex-col items-center text-spore-primary">
            <i class="fas fa-question-circle"></i>
            <span class="text-xs mt-1">Help</span>
        </a>
    </div>
    
    <!-- Main Content -->
    <div class="flex-1 overflow-y-auto">
        <!-- Top Navigation -->
        <div class="bg-black bg-opacity-80 backdrop-blur-sm border-b border-spore-900 p-4 flex justify-between items-center sticky top-0 z-40">
            <h1 class="text-xl font-bold gradient-text">Help Center</h1>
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
        
        <div class="p-4 md:p-6">
            <!-- Hero Section -->
            <div class="bg-gradient-to-r from-spore-900 to-spore-800 rounded-xl p-6 md:p-8 border border-spore-700 mb-6 text-center">
                <i class="fas fa-question-circle text-4xl text-white mb-4"></i>
                <h1 class="text-2xl md:text-3xl font-bold mb-2">How can we help you today?</h1>
                <p class="text-gray-300 mb-6 max-w-2xl mx-auto">Find answers to your questions about SporeHub, crypto mining, SPR tokens, and our ecosystem.</p>
                
                <div class="relative max-w-xl mx-auto">
                    <input type="text" placeholder="Search help articles..." class="w-full bg-black bg-opacity-50 border border-spore-700 rounded-full py-3 px-5 pr-12 text-white focus:outline-none focus:ring-2 focus:ring-spore-primary">
                    <button class="absolute right-3 top-1/2 transform -translate-y-1/2 text-spore-primary">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            
            <!-- Quick Action Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="feature-card bg-black bg-opacity-50 p-5 rounded-lg flex items-center">
                    <div class="bg-spore-primary bg-opacity-10 p-3 rounded-full mr-4">
                        <i class="fas fa-wallet text-spore-primary"></i>
                    </div>
                    <div>
                        <h3 class="font-bold mb-1">Wallets</h3>
                        <p class="text-sm text-gray-400">Setup & security</p>
                    </div>
                </div>
                
                <div class="feature-card bg-black bg-opacity-50 p-5 rounded-lg flex items-center">
                    <div class="bg-spore-primary bg-opacity-10 p-3 rounded-full mr-4">
                        <i class="fas fa-digging text-spore-primary"></i>
                    </div>
                    <div>
                        <h3 class="font-bold mb-1">Mining</h3>
                        <p class="text-sm text-gray-400">Getting started</p>
                    </div>
                </div>
                
                <div class="feature-card bg-black bg-opacity-50 p-5 rounded-lg flex items-center">
                    <div class="bg-spore-primary bg-opacity-10 p-3 rounded-full mr-4">
                        <i class="fas fa-dice text-spore-primary"></i>
                    </div>
                    <div>
                        <h3 class="font-bold mb-1">E-Casino</h3>
                        <p class="text-sm text-gray-400">Games & rewards</p>
                    </div>
                </div>
                
                <div class="feature-card bg-black bg-opacity-50 p-5 rounded-lg flex items-center">
                    <div class="bg-spore-primary bg-opacity-10 p-3 rounded-full mr-4">
                        <i class="fas fa-exchange-alt text-spore-primary"></i>
                    </div>
                    <div>
                        <h3 class="font-bold mb-1">Transactions</h3>
                        <p class="text-sm text-gray-400">Send & receive</p>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- FAQ Section -->
                <div class="lg:col-span-2 bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900">
                    <h2 class="text-xl font-bold mb-4 gradient-text">Frequently Asked Questions</h2>
                    
                    <div class="space-y-2">
                        <!-- FAQ Item 1 -->
                        <div class="accordion-item">
                            <div class="accordion-header p-4 rounded-lg cursor-pointer transition flex justify-between items-center" onclick="toggleAccordion(this)">
                                <h3 class="font-medium">How do I set up my SporeHub wallet?</h3>
                                <i class="fas fa-chevron-down text-spore-primary transition-transform"></i>
                            </div>
                            <div class="accordion-content">
                                <div class="px-4 pb-4 text-gray-300">
                                    <p>Setting up your SporeHub wallet is simple:</p>
                                    <ol class="list-decimal pl-5 space-y-2 mt-2">
                                        <li>Go to the 'Wallet' section in your dashboard</li>
                                        <li>Click 'Create New Wallet'</li>
                                        <li>Securely store your recovery phrase (12 words)</li>
                                        <li>Set a strong password for your wallet</li>
                                        <li>Confirm your details and your wallet will be ready</li>
                                    </ol>
                                    <p class="mt-2 text-xs text-spore-primary">Never share your recovery phrase with anyone!</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 2 -->
                        <div class="accordion-item">
                            <div class="accordion-header p-4 rounded-lg cursor-pointer transition flex justify-between items-center" onclick="toggleAccordion(this)">
                                <h3 class="font-medium">How does mining work in SporeHub?</h3>
                                <i class="fas fa-chevron-down text-spore-primary transition-transform"></i>
                            </div>
                            <div class="accordion-content">
                                <div class="px-4 pb-4 text-gray-300">
                                    <p>SporeHub uses a unique Proof-of-Growth algorithm that combines traditional mining with fungible spore growth mechanics:</p>
                                    <ul class="list-disc pl-5 space-y-2 mt-2">
                                        <li>You can mine SPR tokens using your computing power</li>
                                        <li>The more you stake, the higher your mining rewards</li>
                                        <li>Rewards are distributed every 12 hours</li>
                                        <li>You can join mining pools for more consistent rewards</li>
                                    </ul>
                                    <p class="mt-2">To get started, visit the Mining section and click "Start Mining".</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 3 -->
                        <div class="accordion-item">
                            <div class="accordion-header p-4 rounded-lg cursor-pointer transition flex justify-between items-center" onclick="toggleAccordion(this)">
                                <h3 class="font-medium">What is the APR for staking SPR tokens?</h3>
                                <i class="fas fa-chevron-down text-spore-primary transition-transform"></i>
                            </div>
                            <div class="accordion-content">
                                <div class="px-4 pb-4 text-gray-300">
                                    <p>Current staking APRs vary based on pool:</p>
                                    <div class="grid grid-cols-3 gap-2 mt-2 mb-3">
                                        <div class="bg-spore-dark p-2 rounded text-center">
                                            <p class="text-xs text-gray-400">Basic Pool</p>
                                            <p class="font-bold text-spore-primary">12-15% APR</p>
                                        </div>
                                        <div class="bg-spore-dark p-2 rounded text-center">
                                            <p class="text-xs text-gray-400">Growth Pool</p>
                                            <p class="font-bold text-spore-primary">18-22% APR</p>
                                        </div>
                                        <div class="bg-spore-dark p-2 rounded text-center">
                                            <p class="text-xs text-gray-400">Mushroom Pool</p>
                                            <p class="font-bold text-spore-primary">25-30% APR</p>
                                        </div>
                                    </div>
                                    <p>APRs are dynamic and may change based on network conditions. You can check real-time rates in the Staking section.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 4 -->
                        <div class="accordion-item">
                            <div class="accordion-header p-4 rounded-lg cursor-pointer transition flex justify-between items-center" onclick="toggleAccordion(this)">
                                <h3 class="font-medium">How do I withdraw SPR tokens to another wallet?</h3>
                                <i class="fas fa-chevron-down text-spore-primary transition-transform"></i>
                            </div>
                            <div class="accordion-content">
                                <div class="px-4 pb-4 text-gray-300">
                                    <p>To withdraw SPR tokens:</p>
                                    <ol class="list-decimal pl-5 space-y-2 mt-2">
                                        <li>Navigate to the 'Wallet' section</li>
                                        <li>Click 'Send'</li>
                                        <li>Enter the recipient's SPR address or scan their QR code</li>
                                        <li>Input the amount you wish to send</li>
                                        <li>Review transaction details and confirm</li>
                                        <li>Authenticate with your password or 2FA if enabled</li>
                                    </ol>
                                    <p class="mt-2 text-xs text-red-400">Always double-check the recipient address before confirming!</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FAQ Item 5 -->
                        <div class="accordion-item">
                            <div class="accordion-header p-4 rounded-lg cursor-pointer transition flex justify-between items-center" onclick="toggleAccordion(this)">
                                <h3 class="font-medium">Are there any fees for transactions?</h3>
                                <i class="fas fa-chevron-down text-spore-primary transition-transform"></i>
                            </div>
                            <div class="accordion-content">
                                <div class="px-4 pb-4 text-gray-300">
                                    <p>SporeHub has the following fee structure:</p>
                                    <table class="min-w-full mt-2">
                                        <thead>
                                            <tr class="bg-spore-dark">
                                                <th class="py-2 px-3 text-left text-xs font-medium text-gray-400 uppercase">Transaction Type</th>
                                                <th class="py-2 px-3 text-right text-xs font-medium text-gray-400 uppercase">Fee</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-spore-light">
                                            <tr>
                                                <td class="py-3 px-3 text-sm">Standard Transfer</td>
                                                <td class="py-3 px-3 text-sm text-right">0.5 SPR</td>
                                            </tr>
                                            <tr>
                                                <td class="py-3 px-3 text-sm">Priority Transfer</td>
                                                <td class="py-3 px-3 text-sm text-right">1.0 SPR</td>
                                            </tr>
                                            <tr>
                                                <td class="py-3 px-3 text-sm">Mining Reward Claim</td>
                                                <td class="py-3 px-3 text-sm text-right">Free</td>
                                            </tr>
                                            <tr>
                                                <td class="py-3 px-3 text-sm">Token Swap</td>
                                                <td class="py-3 px-3 text-sm text-right">0.3%</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <p class="mt-2 text-xs text-gray-400">Fees are subject to change during network upgrades.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 text-center">
                        <button class="text-spore-primary hover:underline">View all FAQs</button>
                    </div>
                </div>
                
                <!-- Support Channels -->
                <div class="bg-spore-light rounded-xl p-6">
                    <h2 class="text-xl font-bold mb-4 gradient-text">Support Channels</h2>
                    
                    <div class="space-y-4">
                        <!-- Live Chat -->
                        <div class="bg-spore-dark p-4 rounded-lg flex items-start">
                            <div class="bg-green-500 bg-opacity-20 p-3 rounded-full mr-4">
                                <i class="fas fa-comments text-spore-primary"></i>
                            </div>
                            <div>
                                <h3 class="font-bold mb-1">24/7 Live Chat</h3>
                                <p class="text-sm text-gray-400 mb-2">Get immediate help from our support agents</p>
                                <button class="w-full bg-spore-primary hover:bg-opacity-90 text-spore-dark py-2 rounded-md text-sm font-medium">
                                    Start Chat
                                </button>
                            </div>
                        </div>
                        
                        <!-- Email Support -->
                        <div class="bg-spore-dark p-4 rounded-lg flex items-start">
                            <div class="bg-blue-500 bg-opacity-20 p-3 rounded-full mr-4">
                                <i class="fas fa-envelope text-blue-400"></i>
                            </div>
                            <div>
                                <h3 class="font-bold mb-1">Email Support</h3>
                                <p class="text-sm text-gray-400 mb-2">Response time: usually within 24 hours</p>
                                <button class="w-full bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 rounded-md text-sm font-medium">
                                    support@sporehub.com
                                </button>
                            </div>
                        </div>
                        
                        <!-- Community Forum -->
                        <div class="bg-spore-dark p-4 rounded-lg flex items-start">
                            <div class="bg-purple-500 bg-opacity-20 p-3 rounded-full mr-4">
                                <i class="fas fa-users text-purple-400"></i>
                            </div>
                            <div>
                                <h3 class="font-bold mb-1">Community Forum</h3>
                                <p class="text-sm text-gray-400 mb-2">Learn from other SporeHub users</p>
                                <button class="w-full bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 rounded-md text-sm font-medium">
                                    Visit Forum
                                </button>
                            </div>
                        </div>
                        
                        <!-- Knowledge Base -->
                        <div class="bg-spore-dark p-4 rounded-lg flex items-start">
                            <div class="bg-yellow-500 bg-opacity-20 p-3 rounded-full mr-4">
                                <i class="fas fa-book text-yellow-400"></i>
                            </div>
                            <div>
                                <h3 class="font-bold mb-1">Knowledge Base</h3>
                                <p class="text-sm text-gray-400 mb-2">Browse our comprehensive documentation</p>
                                <button class="w-full bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 rounded-md text-sm font-medium">
                                    Explore Docs
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-6 bg-black bg-opacity-30 p-4 rounded-lg">
                        <h3 class="font-bold mb-2 text-spore-primary">Emergency Support</h3>
                        <p class="text-sm text-gray-400 mb-3">If you suspect your account has been compromised:</p>
                        <button class="w-full bg-red-500 hover:bg-opacity-90 text-white py-2 rounded-md text-sm font-medium">
                            Report Security Issue
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Video Tutorials -->
            <div class="mt-8 bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold gradient-text">Video Tutorials</h2>
                    <button class="text-spore-primary hover:underline">View all</button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Video 1 -->
                    <div class="bg-spore-dark rounded-lg overflow-hidden">
                        <div class="relative pb-[56.25%] bg-black">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i class="fas fa-play-circle text-4xl text-spore-primary opacity-70"></i>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold mb-1">Getting Started with SporeHub</h3>
                            <p class="text-xs text-gray-400">3 min · Beginner</p>
                        </div>
                    </div>
                    
                    <!-- Video 2 -->
                    <div class="bg-spore-dark rounded-lg overflow-hidden">
                        <div class="relative pb-[56.25%] bg-black">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i class="fas fa-play-circle text-4xl text-spore-primary opacity-70"></i>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold mb-1">Maximizing Mining Rewards</h3>
                            <p class="text-xs text-gray-400">8 min · Intermediate</p>
                        </div>
                    </div>
                    
                    <!-- Video 3 -->
                    <div class="bg-spore-dark rounded-lg overflow-hidden">
                        <div class="relative pb-[56.25%] bg-black">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <i class="fas fa-play-circle text-4xl text-spore-primary opacity-70"></i>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold mb-1">SPR Staking Explained</h3>
                            <p class="text-xs text-gray-400">5 min · Beginner</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Helpful Articles -->
            <div class="mt-8 bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold gradient-text">Helpful Articles</h2>
                    <button class="text-spore-primary hover:underline">View all</button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Article 1 -->
                    <a href="#" class="feature-card bg-spore-dark p-4 rounded-lg hover:text-spore-primary">
                        <h3 class="font-bold mb-2">Understanding SPR Tokenomics</h3>
                        <p class="text-sm text-gray-400 mb-3">Learn about the economic model behind SporeHub's ecosystem and token distribution.</p>
                        <div class="flex items-center text-xs text-spore-primary">
                            <span>Read more</span>
                            <i class="fas fa-arrow-right ml-1"></i>
                        </div>
                    </a>
                    
                    <!-- Article 2 -->
                    <a href="#" class="feature-card bg-spore-dark p-4 rounded-lg hover:text-spore-primary">
                        <h3 class="font-bold mb-2">Security Best Practices</h3>
                        <p class="text-sm text-gray-400 mb-3">Essential tips to keep your SPR tokens and account secure from threats.</p>
                        <div class="flex items-center text-xs text-spore-primary">
                            <span>Read more</span>
                            <i class="fas fa-arrow-right ml-1"></i>
                        </div>
                    </a>
                    
                    <!-- Article 3 -->
                    <a href="#" class="feature-card bg-spore-dark p-4 rounded-lg hover:text-spore-primary">
                        <h3 class="font-bold mb-2">Optimizing Mining Performance</h3>
                        <p class="text-sm text-gray-400 mb-3">Advanced techniques to maximize your hardware efficiency for SPR mining.</p>
                        <div class="flex items-center text-xs text-spore-primary">
                            <span>Read more</span>
                            <i class="fas fa-arrow-right ml-1"></i>
                        </div>
                    </a>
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
                            <h4 class="font-medium">Transaction Completed</h4>
                            <p class="text-sm text-gray-400">Your purchase of 100 SPR has been confirmed</p>
                            <p class="text-xs text-gray-500 mt-1">10 minutes ago</p>
                        </div>
                    </div>
                </div>
                
                <div class="p-4 hover:bg-spore-dark cursor-pointer border-b border-spore-dark">
                    <div class="flex items-start space-x-3">
                        <div class="bg-blue-900 bg-opacity-30 p-2 rounded-full mt-1">
                            <i class="fas fa-info-circle text-blue-400"></i>
                        </div>
                        <div>
                            <h4 class="font-medium">System Update</h4>
                            <p class="text-sm text-gray-400">New mining pools available for higher rewards</p>
                            <p class="text-xs text-gray-500 mt-1">3 hours ago</p>
                        </div>
                    </div>
                </div>
                
                <div class="p-4 hover:bg-spore-dark cursor-pointer border-b border-spore-dark">
                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-900 bg-opacity-30 p-2 rounded-full mt-1">
                            <i class="fas fa-gift text-purple-400"></i>
                        </div>
                        <div>
                            <h4 class="font-medium">New Bonus Available</h4>
                            <p class="text-sm text-gray-400">10 free spins in the SporeHub Casino</p>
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
                            <h4 class="font-medium">Security Alert</h4>
                            <p class="text-sm text-gray-400">New login detected from different device</p>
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
        
        function toggleAccordion(header) {
            const content = header.nextElementSibling;
            const isOpen = header.classList.contains('active');
            
            // Close all other accordion items
            document.querySelectorAll('.accordion-header').forEach(h => {
                if (h !== header) {
                    h.classList.remove('active');
                    h.querySelector('i').classList.remove('fa-chevron-up');
                    h.querySelector('i').classList.add('fa-chevron-down');
                    h.nextElementSibling.style.maxHeight = null;
                }
            });
            
            // Toggle current item
            if (!isOpen) {
                header.classList.add('active');
                header.querySelector('i').classList.replace('fa-chevron-down', 'fa-chevron-up');
                content.style.maxHeight = content.scrollHeight + "px";
            } else {
                header.classList.remove('active');
                header.querySelector('i').classList.replace('fa-chevron-up', 'fa-chevron-down');
                content.style.maxHeight = null;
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
        
        // Open the first FAQ by default
        document.addEventListener('DOMContentLoaded', function() {
            const firstHeader = document.querySelector('.accordion-header');
            if (firstHeader) {
                toggleAccordion(firstHeader);
            }
        });
    </script>
</body>
</html>