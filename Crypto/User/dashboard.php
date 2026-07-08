<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: ../Public/SporeHub.php");
    exit;
}

// Database connection
include '../../Backend/db.php'; // Include your database connection file

// Fetch wallet address and balance
$query = "SELECT wallet_address, balance FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

$wallet_address = $user['wallet_address'] ?? null;
$balance = $user['balance'] ?? 0;

$showWalletModal = empty($user['wallet_address']); // true if wallet is null or empty

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SporeHub - SPR Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/ethers@5.7.2/dist/ethers.umd.min.js"></script>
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
        
        .coin-chart {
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
            <a href="dashboard.php" class="menu-item active flex items-center p-3 rounded-lg">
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
        <a href="dashboard.php" class="flex flex-col items-center text-spore-primary">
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
            <h1 class="text-xl font-bold gradient-text">Dashboard</h1>
            <div class="flex items-center space-x-4">
                <button onclick="toggleNotifications()" class="relative p-2 rounded-full hover:bg-spore-light">
                    <i class="fas fa-bell text-spore-primary"></i>
                    <span class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                </button>
                <div class="flex items-center space-x-2">
                    <div class="h-10 w-10 rounded-full bg-spore-primary flex items-center justify-center">
                        <i class="fas fa-user text-spore-dark"></i>
                    </div>
                    <!-- Profile Toggle -->
                    <div class="relative inline-block text-left">
                        <button onclick="toggleUserMenu()" class="flex items-center space-x-2 focus:outline-none">
                            <span class="hidden md:block"><?= htmlspecialchars($_SESSION["username"]) ?></span>
                            <i class="fas fa-chevron-down hidden md:block text-gray-400"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="userDropdown" class="hidden absolute right-0 mt-2 w-40 bg-spore-800 rounded-md shadow-lg z-50">
                            <a href="account.php" class="block px-4 py-2 text-white hover:bg-spore-700">Account</a>
                            <a href="../../Backend/logout.php" class="block px-4 py-2 text-white hover:bg-spore-700">Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
        function toggleUserMenu() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('hidden');
        }
        document.addEventListener('click', function (event) {
            const dropdown = document.getElementById('userDropdown');
            const toggleButton = event.target.closest('button');

            if (!event.target.closest('#userDropdown') && !toggleButton) {
                dropdown?.classList.add('hidden');
            }
        });
        </script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const walletModal = document.getElementById('connectWalletModal');
        const shouldShow = <?= json_encode($showWalletModal) ?>;

        if (shouldShow) {
            walletModal.classList.remove('hidden');
        }
    });
</script>


        <!-- Wallet Connect Modal -->
        <div id="connectWalletModal" class="fixed inset-0 bg-black bg-opacity-80 flex items-center justify-center z-50 hidden">
            <div class="bg-spore-light rounded-xl p-8 w-full max-w-sm text-center shadow-lg border border-spore-900">
                <h2 class="text-xl font-bold mb-4">Connect Your Wallet</h2>
                <p class="text-gray-400 mb-6">To access your dashboard, please connect your wallet.</p>
                <button id="connectWalletBtn" class="w-full bg-spore-primary hover:bg-opacity-90 text-black py-3 px-6 rounded-lg font-medium transition">
                    Connect Wallet
                </button>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/ethers@5.7.2/dist/ethers.umd.min.js"></script>
        <script>
            window.onload = function () {
                const connectWalletBtn = document.getElementById('connectWalletBtn');
                const walletAddressDisplay = document.getElementById('walletAddress'); 

                // Check if wallet address is null
                <?php if (is_null($wallet_address)): ?>
                    document.getElementById('connectWalletModal').classList.remove('hidden');
                <?php endif; ?>

                connectWalletBtn.onclick = async () => {
                    if (typeof window.ethereum !== 'undefined') {
                        try {
                        const provider = new ethers.providers.Web3Provider(window.ethereum);

                        await provider.send("eth_requestAccounts", []);
                        const signer = provider.getSigner();
                        const address = await signer.getAddress();

                        // Switch to Hardhat network by chainId (if desired)
                        await provider.send("wallet_switchEthereumChain", [{ chainId: "0x7A69" }]);

                        // Get balance (in ether as number)
                        const balanceBigNumber = await provider.getBalance(address);
                        const balance = parseFloat(ethers.utils.formatEther(balanceBigNumber));

                        // Display address and balance on dashboard
                        walletAddressDisplay.textContent = `Connected: ${address}`;
                        const walletBalanceDisplay = document.getElementById('walletBalance');
                        if(walletBalanceDisplay) {
                            walletBalanceDisplay.textContent = `${balance} SPR`;
                        }

                        // Send wallet address and balance to backend to save
                        const response = await fetch('update_wallet.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ wallet_address: address, balance: balance }),
                        });

                        const result = await response.json();
                        if(result.status !== 'success') {
                            alert('Could not save wallet info: ' + (result.error || 'Unknown error'));
                        }

                        // Update button and close modal
                        connectWalletBtn.textContent = "Connected";
                        connectWalletBtn.disabled = true;
                        document.getElementById('connectWalletModal').classList.add('hidden');

                        } catch (error) {
                        console.error("Connection error:", error);
                        alert(`Error connecting to wallet: ${error.message || error}`);
                        }
                    } else {
                        alert("MetaMask is not installed. Please install it to use SporeHub.");
                    }
                };
            };
        </script>

        <script>
            const provider = new ethers.providers.Web3Provider(window.ethereum);
            const signer = provider.getSigner();
            const address = await signer.getAddress();

            // Get balance in wei (BigNumber)
            const balanceBigNumber = await provider.getBalance(address);

            // Convert wei to ether string
            const balance = ethers.utils.formatEther(balanceBigNumber);

            // Display balance in your dashboard element
            const walletBalanceDisplay = document.getElementById('walletBalance');
            if(walletBalanceDisplay) {
            walletBalanceDisplay.textContent = `Balance: ${balance} ETH`;
            }

        </script>

        <div class="p-6">
            <!-- Balance Card -->
            <div class="bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900 shadow-lg mb-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-gray-400">Your Spores Balance</h2>
                        <div class="flex items-end space-x-2 mt-2">
                            <span class="text-3xl md:text-5xl font-bold gradient-text orbitron" id="walletBalance"></span>
                        </div>
                        <span class="text-gray-400" id="walletAddress">Wallet Address: <?= htmlspecialchars($wallet_address ?? 'Not Connected') ?></span>

                        <div class="mt-2">
                            <span class="text-gray-400">≈ ₱</span>
                            <span class="text-xl" id="spr-php-value">0.00</span>
                            <span class="ml-2 text-spore-primary">+12.34% <i class="fas fa-arrow-up"></i></span>
                        </div>
                    </div>
                    <div>
                        <span class="block text-right text-gray-400">Current Value</span>
                        <span class="block text-right text-xl">1 SPR = $0.5234</span>
                    </div>
                </div>
                
                <div class="flex flex-wrap justify-between mt-8 gap-4">
                    <button class="flex-1 min-w-[150px] bg-spore-500 hover:bg-spore-400 text-black py-3 px-4 rounded-lg font-medium flex items-center justify-center space-x-2 transition">
                        <i class="fas fa-dollar-sign"></i>
                        <span>Buy SPR</span>
                    </button>
                    <button class="flex-1 min-w-[150px] bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-3 px-4 rounded-lg font-medium flex items-center justify-center space-x-2">
                        <i class="fas fa-qrcode"></i>
                        <span>Receive</span>
                    </button>
                    <button class="flex-1 min-w-[150px] bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-3 px-4 rounded-lg font-medium flex items-center justify-center space-x-2">
                        <i class="fas fa-paper-plane"></i>
                        <span>Send</span>
                    </button>
                    <button class="flex-1 min-w-[150px] bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-3 px-4 rounded-lg font-medium flex items-center justify-center space-x-2">
                        <i class="fas fa-exchange-alt"></i>
                        <span>Swap</span>
                    </button>
                </div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Chart Section -->
                <div class="lg:col-span-2 bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-bold">SPR Price Chart</h2>
                        <div class="flex space-x-2">
                            <button class="px-3 py-1 text-xs bg-spore-primary bg-opacity-10 text-spore-primary rounded">24h</button>
                            <button class="px-3 py-1 text-xs bg-spore-light hover:bg-spore-lighter rounded">7d</button>
                            <button class="px-3 py-1 text-xs bg-spore-light hover:bg-spore-lighter rounded">1m</button>
                            <button class="px-3 py-1 text-xs bg-spore-light hover:bg-spore-lighter rounded">1y</button>
                        </div>
                    </div>
                    
                    <!-- Placeholder for chart (would be replaced with real chart library in production) -->
                    <div class="coin-chart h-64 rounded-lg flex items-center justify-center">
                        <div class="text-center p-4">
                            <i class="fas fa-chart-line text-4xl text-spore-primary mb-2"></i>
                            <p class="text-gray-400">Price chart would be displayed here</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                        <div class="bg-spore-dark p-3 rounded-lg">
                            <span class="text-gray-400 text-sm">24h Change</span>
                            <p class="text-spore-primary">+12.34%</p>
                        </div>
                        <div class="bg-spore-dark p-3 rounded-lg">
                            <span class="text-gray-400 text-sm">24h High</span>
                            <p>$0.5432</p>
                        </div>
                        <div class="bg-spore-dark p-3 rounded-lg">
                            <span class="text-gray-400 text-sm">24h Low</span>
                            <p>$0.4876</p>
                        </div>
                        <div class="bg-spore-dark p-3 rounded-lg">
                            <span class="text-gray-400 text-sm">24h Volume</span>
                            <p>$2.4M</p>
                        </div>
                    </div>
                </div>
                
                <!-- Transactions Section -->
                <div class="bg-spore-light rounded-xl p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-bold">Recent Transactions</h2>
                        <button class="text-spore-primary text-sm">View All</button>
                    </div>
                    
                    <div class="space-y-4 max-h-[420px] overflow-y-auto">
                        <div class="flex items-center justify-between p-3 hover:bg-spore-dark rounded-lg cursor-pointer">
                            <div class="flex items-center space-x-3">
                                <div class="bg-green-900 bg-opacity-30 p-2 rounded-full">
                                    <i class="fas fa-arrow-down text-spore-primary"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Received</p>
                                    <p class="text-sm text-gray-400">Today, 14:32</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-spore-primary">+550 SPR</p>
                                <p class="text-sm text-gray-400">$287.87</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between p-3 hover:bg-spore-dark rounded-lg cursor-pointer">
                            <div class="flex items-center space-x-3">
                                <div class="bg-red-900 bg-opacity-30 p-2 rounded-full">
                                    <i class="fas fa-arrow-up text-red-400"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Sent</p>
                                    <p class="text-sm text-gray-400">Today, 11:45</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-red-400">-200 SPR</p>
                                <p class="text-sm text-gray-400">$104.68</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between p-3 hover:bg-spore-dark rounded-lg cursor-pointer">
                            <div class="flex items-center space-x-3">
                                <div class="bg-green-900 bg-opacity-30 p-2 rounded-full">
                                    <i class="fas fa-plus text-spore-primary"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Mining Reward</p>
                                    <p class="text-sm text-gray-400">Yesterday, 08:12</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-spore-primary">+15.42 SPR</p>
                                <p class="text-sm text-gray-400">$8.07</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between p-3 hover:bg-spore-dark rounded-lg cursor-pointer">
                            <div class="flex items-center space-x-3">
                                <div class="bg-purple-900 bg-opacity-30 p-2 rounded-full">
                                    <i class="fas fa-dice text-purple-400"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Casino Win</p>
                                    <p class="text-sm text-gray-400">Yesterday, 22:37</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-purple-400">+320 SPR</p>
                                <p class="text-sm text-gray-400">$167.50</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between p-3 hover:bg-spore-dark rounded-lg cursor-pointer">
                            <div class="flex items-center space-x-3">
                                <div class="bg-blue-900 bg-opacity-30 p-2 rounded-full">
                                    <i class="fas fa-exchange-alt text-blue-400"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Token Swap</p>
                                    <p class="text-sm text-gray-400">2 days ago</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-blue-400">+425 SPR</p>
                                <p class="text-sm text-gray-400">$222.45</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mining Stats -->
            <div class="bg-spore-light rounded-xl p-6 mt-6">
                <h2 class="text-lg font-bold mb-4">Mining Statistics</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-spore-dark p-4 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-spore-primary bg-opacity-10 p-3 rounded-full">
                                <i class="fas fa-bolt text-spore-primary"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Hashrate</p>
                                <p class="text-xl">125.4 <span class="text-sm">MH/s</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-spore-dark p-4 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-spore-primary bg-opacity-10 p-3 rounded-full">
                                <i class="fas fa-calendar-alt text-spore-primary"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Estimated Daily</p>
                                <p class="text-xl">18.2 <span class="text-sm">SPR</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-spore-dark p-4 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <div class="bg-spore-primary bg-opacity-10 p-3 rounded-full">
                                <i class="fas fa-users text-spore-primary"></i>
                            </div>
                            <div>
                                <p class="text-gray-400 text-sm">Mining Pool</p>
                                <p class="text-xl">SporeHub Pool</p>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="mining.php">
                    <button class="mt-4 w-full bg-spore-primary hover:bg-opacity-90 text-spore-dark py-3 px-4 rounded-lg font-medium">
                        Start Mining Now
                    </button>
                </a>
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
        
        // Close modal when clicking outside
        document.addEventListener('click', function(event) {
            const modal = document.getElementById('notificationsModal');
            if (event.target === modal) {
                modal.classList.remove('opacity-100', 'visible');
                modal.classList.add('opacity-0', 'invisible');
            }
        });
    </script>

</body>
</html>