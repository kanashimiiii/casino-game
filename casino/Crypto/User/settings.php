<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SporeHub - Settings</title>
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
        
        .tab-button {
            transition: all 0.2s ease;
        }
        
        .tab-button.active {
            border-bottom: 2px solid #22c55e;
            color: #22c55e;
        }
        
        .switch {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 24px;
        }
        
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #1a1a1a;
            border: 1px solid #333;
            transition: .4s;
            border-radius: 24px;
        }
        
        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 4px;
            bottom: 3px;
            background-color: #555;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .slider {
            background-color: rgba(34,197,94,0.2);
            border-color: #22c55e;
        }
        
        input:checked + .slider:before {
            transform: translateX(26px);
            background-color: #22c55e;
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
            <a href="settings.php" class="menu-item active flex items-center p-3 rounded-lg">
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
            <h1 class="text-xl font-bold gradient-text">Settings</h1>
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
            <!-- Settings Tabs -->
            <div class="flex border-b border-spore-900 mb-6 space-x-4 overflow-x-auto">
                <button onclick="openTab(event, 'account')" class="tab-button active pb-3 px-1 font-medium text-sm md:text-base">Account</button>
                <button onclick="openTab(event, 'security')" class="tab-button pb-3 px-1 font-medium text-sm md:text-base">Security</button>
                <button onclick="openTab(event, 'notifications')" class="tab-button pb-3 px-1 font-medium text-sm md:text-base">Notifications</button>
                <button onclick="openTab(event, 'privacy')" class="tab-button pb-3 px-1 font-medium text-sm md:text-base">Privacy</button>
                <button onclick="openTab(event, 'appearance')" class="tab-button pb-3 px-1 font-medium text-sm md:text-base">Appearance</button>
                <button onclick="openTab(event, 'advanced')" class="tab-button pb-3 px-1 font-medium text-sm md:text-base">Advanced</button>
            </div>
            
            <!-- Account Settings -->
            <div id="account" class="tab-content">
                <div class="flex flex-col md:flex-row gap-6">
                    <!-- Profile Section -->
                    <div class="w-full md:w-1/3">
                        <div class="bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900">
                            <h2 class="text-lg font-bold mb-4">Profile</h2>
                            
                            <div class="flex flex-col items-center mb-6">
                                <div class="relative mb-4">
                                    <img src="https://via.placeholder.com/150" alt="Profile" class="w-24 h-24 rounded-full object-cover border-2 border-spore-primary">
                                    <button class="absolute bottom-0 right-0 bg-spore-primary text-spore-dark rounded-full p-2 hover:bg-opacity-90">
                                        <i class="fas fa-camera"></i>
                                    </button>
                                </div>
                                <h3 class="text-lg font-medium">John Doe</h3>
                                <p class="text-sm text-gray-400">Member since Jun 2023</p>
                            </div>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="text-gray-400 text-sm">Username</label>
                                    <div class="flex items-center mt-1 space-x-2">
                                        <p class="text-white">johndoe</p>
                                        <button class="text-spore-primary hover:underline text-sm">Edit</button>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="text-gray-400 text-sm">Email</label>
                                    <div class="flex items-center mt-1 space-x-2">
                                        <p class="text-white">john.doe@example.com</p>
                                        <button class="text-spore-primary hover:underline text-sm">Edit</button>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="text-gray-400 text-sm">Phone</label>
                                    <div class="flex items-center mt-1 space-x-2">
                                        <p class="text-white">+1 (555) 123-4567</p>
                                        <button class="text-spore-primary hover:underline text-sm">Add</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Personal Information -->
                    <div class="w-full md:w-2/3">
                        <div class="bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900 mb-6">
                            <h2 class="text-lg font-bold mb-4">Personal Information</h2>
                            
                            <form class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="firstname" class="block text-sm text-gray-400 mb-1">First Name</label>
                                        <input type="text" id="firstname" value="John" class="w-full bg-spore-dark border border-spore-900 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-spore-primary">
                                    </div>
                                    <div>
                                        <label for="lastname" class="block text-sm text-gray-400 mb-1">Last Name</label>
                                        <input type="text" id="lastname" value="Doe" class="w-full bg-spore-dark border border-spore-900 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-spore-primary">
                                    </div>
                                </div>
                                
                                <div>
                                    <label for="birthdate" class="block text-sm text-gray-400 mb-1">Date of Birth</label>
                                    <input type="date" id="birthdate" value="1990-01-15" class="w-full bg-spore-dark border border-spore-900 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-spore-primary">
                                </div>
                                
                                <div>
                                    <label for="country" class="block text-sm text-gray-400 mb-1">Country</label>
                                    <select id="country" class="w-full bg-spore-dark border border-spore-900 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-spore-primary">
                                        <option>United States</option>
                                        <option>Canada</option>
                                        <option>United Kingdom</option>
                                        <option>Australia</option>
                                    </select>
                                </div>
                                
                                <div class="flex justify-end">
                                    <button type="button" class="bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 px-6 rounded-lg font-medium">
                                        Reset
                                    </button>
                                    <button type="submit" class="ml-4 bg-spore-primary text-spore-dark py-2 px-6 rounded-lg font-medium hover:bg-opacity-90">
                                        Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Delete Account (Danger Zone) -->
                        <div class="bg-black bg-opacity-50 rounded-xl p-6 border border-red-900">
                            <h2 class="text-lg font-bold mb-4 text-red-500">Danger Zone</h2>
                            <p class="text-sm text-gray-400 mb-4">Once you delete your account, there is no going back. Please be certain.</p>
                            <button onclick="toggleDeleteModal()" class="bg-red-900 bg-opacity-30 text-red-500 hover:bg-opacity-40 py-2 px-4 rounded-lg font-medium">
                                Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Security Settings -->
            <div id="security" class="tab-content hidden">
                <div class="bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900 mb-6">
                    <h2 class="text-lg font-bold mb-6">Security Settings</h2>
                    
                    <div class="space-y-6">
                        <!-- Password -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between p-4 border border-spore-900 rounded-lg">
                            <div>
                                <h3 class="font-medium">Password</h3>
                                <p class="text-sm text-gray-400">Last changed 3 months ago</p>
                            </div>
                            <button onclick="togglePasswordModal()" class="mt-2 md:mt-0 bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 px-4 rounded-lg text-sm">
                                Change Password
                            </button>
                        </div>
                        
                        <!-- Two-Factor Authentication -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between p-4 border border-spore-900 rounded-lg">
                            <div class="flex items-center">
                                <div class="bg-spore-primary bg-opacity-10 p-2 rounded-full mr-3">
                                    <i class="fas fa-shield-alt text-spore-primary"></i>
                                </div>
                                <div>
                                    <h3 class="font-medium">Two-Factor Authentication</h3>
                                    <p class="text-sm text-gray-400">Protect your account with an extra layer of security</p>
                                </div>
                            </div>
                            <div class="mt-2 md:mt-0">
                                <label class="switch">
                                    <input type="checkbox" checked>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Login Activity -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between p-4 border border-spore-900 rounded-lg">
                            <div>
                                <h3 class="font-medium">Login Activity</h3>
                                <p class="text-sm text-gray-400">View the history of login attempts on your account</p>
                            </div>
                            <button class="mt-2 md:mt-0 bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 px-4 rounded-lg text-sm">
                                View Activity
                            </button>
                        </div>
                        
                        <!-- Connected Devices -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between p-4 border border-spore-900 rounded-lg">
                            <div>
                                <h3 class="font-medium">Connected Devices</h3>
                                <p class="text-sm text-gray-400">2 devices currently active</p>
                            </div>
                            <button onclick="toggleDevicesModal()" class="mt-2 md:mt-0 bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 px-4 rounded-lg text-sm">
                                Manage Devices
                            </button>
                        </div>
                        
                        <!-- API Keys -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between p-4 border border-spore-900 rounded-lg">
                            <div>
                                <h3 class="font-medium">API Access</h3>
                                <p class="text-sm text-gray-400">Manage your API keys for trading bots and integrations</p>
                            </div>
                            <button class="mt-2 md:mt-0 bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 px-4 rounded-lg text-sm">
                                Manage API Keys
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Notifications Settings -->
            <div id="notifications" class="tab-content hidden">
                <div class="bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900 mb-6">
                    <h2 class="text-lg font-bold mb-6">Notifications Preferences</h2>
                    
                    <div class="space-y-6">
                        <div class="p-4 border border-spore-900 rounded-lg">
                            <h3 class="font-medium mb-3">Email Notifications</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Account Activity</h4>
                                        <p class="text-xs text-gray-400">Login attempts, password changes, etc.</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Transactions</h4>
                                        <p class="text-xs text-gray-400">Deposits, withdrawals, swaps</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Mining Rewards</h4>
                                        <p class="text-xs text-gray-400">Daily mining payouts</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 border border-spore-900 rounded-lg">
                            <h3 class="font-medium mb-3">In-App Notifications</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Price Alerts</h4>
                                        <p class="text-xs text-gray-400">When SPR reaches your target price</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">New Features</h4>
                                        <p class="text-xs text-gray-400">Platform updates and announcements</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Promotional Offers</h4>
                                        <p class="text-xs text-gray-400">Special deals and bonuses</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 border border-spore-900 rounded-lg">
                            <h3 class="font-medium mb-3">Push Notifications</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Security Alerts</h4>
                                        <p class="text-xs text-gray-400">Important security notifications</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Large Transactions</h4>
                                        <p class="text-xs text-gray-400">For transactions above $1000</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Privacy Settings -->
            <div id="privacy" class="tab-content hidden">
                <div class="bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900 mb-6">
                    <h2 class="text-lg font-bold mb-6">Privacy Settings</h2>
                    
                    <div class="space-y-6">
                        <div class="p-4 border border-spore-900 rounded-lg">
                            <h3 class="font-medium mb-3">Data Sharing</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Share anonymous data</h4>
                                        <p class="text-xs text-gray-400">Help improve SporeHub by sharing usage statistics</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Marketing communications</h4>
                                        <p class="text-xs text-gray-400">Receive emails about new features and promotions</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 border border-spore-900 rounded-lg">
                            <h3 class="font-medium mb-3">Profile Visibility</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Public profile</h4>
                                        <p class="text-xs text-gray-400">Allow others to view your mining stats</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Show wallet balance</h4>
                                        <p class="text-xs text-gray-400">Display your SPR balance on public profile</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox">
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 border border-spore-900 rounded-lg">
                            <h3 class="font-medium mb-3">Location Services</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Use precise location</h4>
                                        <p class="text-xs text-gray-400">For regional content and security checks</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 border border-red-900 rounded-lg">
                            <h3 class="font-medium mb-3 text-red-500">Clear Data</h3>
                            <p class="text-sm text-gray-400 mb-3">Remove all cached data and browsing history from this device</p>
                            <button class="bg-red-900 bg-opacity-30 text-red-500 hover:bg-opacity-40 py-2 px-4 rounded-lg text-sm">
                                Clear All Data
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Appearance Settings -->
            <div id="appearance" class="tab-content hidden">
                <div class="bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900 mb-6">
                    <h2 class="text-lg font-bold mb-6">Appearance</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Theme Selection -->
                        <div class="p-4 border border-spore-900 rounded-lg">
                            <h3 class="font-medium mb-3">Theme</h3>
                            <div class="grid grid-cols-3 gap-3">
                                <div onclick="setTheme('dark')" class="cursor-pointer border-2 border-spore-900 p-2 rounded-lg">
                                    <div class="h-16 bg-spore-dark rounded"></div>
                                    <p class="text-center mt-1 text-sm">Dark</p>
                                </div>
                                <div onclick="setTheme('light')" class="cursor-pointer border-2 border-spore-900 p-2 rounded-lg">
                                    <div class="h-16 bg-white rounded"></div>
                                    <p class="text-center mt-1 text-sm">Light</p>
                                </div>
                                <div onclick="setTheme('oled')" class="cursor-pointer border-2 border-spore-900 p-2 rounded-lg">
                                    <div class="h-16 bg-black rounded"></div>
                                    <p class="text-center mt-1 text-sm">OLED</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Accent Color -->
                        <div class="p-4 border border-spore-900 rounded-lg">
                            <h3 class="font-medium mb-3">Accent Color</h3>
                            <div class="grid grid-cols-4 gap-3">
                                <div onclick="setAccent('spore')" class="cursor-pointer p-2 rounded-full border-2 border-spore-900 flex items-center justify-center">
                                    <div class="w-8 h-8 rounded-full bg-spore-primary"></div>
                                </div>
                                <div onclick="setAccent('blue')" class="cursor-pointer p-2 rounded-full border-2 border-spore-900 flex items-center justify-center">
                                    <div class="w-8 h-8 rounded-full bg-blue-500"></div>
                                </div>
                                <div onclick="setAccent('purple')" class="cursor-pointer p-2 rounded-full border-2 border-spore-900 flex items-center justify-center">
                                    <div class="w-8 h-8 rounded-full bg-purple-500"></div>
                                </div>
                                <div onclick="setAccent('orange')" class="cursor-pointer p-2 rounded-full border-2 border-spore-900 flex items-center justify-center">
                                    <div class="w-8 h-8 rounded-full bg-orange-500"></div>
                                </div>
                                <div onclick="setAccent('pink')" class="cursor-pointer p-2 rounded-full border-2 border-spore-900 flex items-center justify-center">
                                    <div class="w-8 h-8 rounded-full bg-pink-500"></div>
                                </div>
                                <div onclick="setAccent('teal')" class="cursor-pointer p-2 rounded-full border-2 border-spore-900 flex items-center justify-center">
                                    <div class="w-8 h-8 rounded-full bg-teal-500"></div>
                                </div>
                                <div onclick="setAccent('red')" class="cursor-pointer p-2 rounded-full border-2 border-spore-900 flex items-center justify-center">
                                    <div class="w-8 h-8 rounded-full bg-red-500"></div>
                                </div>
                                <div onclick="setAccent('custom')" class="cursor-pointer p-2 rounded-full border-2 border-spore-900 flex items-center justify-center">
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-green-400 to-blue-500"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Font Size -->
                        <div class="p-4 border border-spore-900 rounded-lg">
                            <h3 class="font-medium mb-3">Font Size</h3>
                            <div class="flex space-x-4 items-center">
                                <button class="text-2xl hover:text-spore-primary">A</button>
                                <input type="range" min="12" max="18" value="14" class="w-full h-2 bg-spore-900 rounded-lg appearance-none cursor-pointer">
                                <button class="text-2xl hover:text-spore-primary">A</button>
                            </div>
                        </div>
                        
                        <!-- UI Density -->
                        <div class="p-4 border border-spore-900 rounded-lg">
                            <h3 class="font-medium mb-3">UI Density</h3>
                            <div class="space-y-2">
                                <button class="w-full text-left py-2 px-3 text-sm rounded bg-spore-dark hover:bg-spore-primary hover:bg-opacity-10 hover:text-spore-primary">Compact</button>
                                <button class="w-full text-left py-2 px-3 text-sm rounded bg-spore-primary text-spore-dark">Normal</button>
                                <button class="w-full text-left py-2 px-3 text-sm rounded bg-spore-dark hover:bg-spore-primary hover:bg-opacity-10 hover:text-spore-primary">Comfortable</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Advanced Settings -->
            <div id="advanced" class="tab-content hidden">
                <div class="bg-black bg-opacity-50 rounded-xl p-6 border border-spore-900 mb-6">
                    <h2 class="text-lg font-bold mb-6">Advanced Settings</h2>
                    
                    <div class="space-y-6">
                        <div class="p-4 border border-spore-900 rounded-lg">
                            <h3 class="font-medium mb-3">Network Settings</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm text-gray-400 mb-1">Node Connection</label>
                                    <select class="w-full bg-spore-dark border border-spore-900 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-spore-primary">
                                        <option>Automatic (Recommended)</option>
                                        <option>Manual Configuration</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm text-gray-400 mb-1">Gas Price</label>
                                    <select class="w-full bg-spore-dark border border-spore-900 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-spore-primary">
                                        <option>Standard</option>
                                        <option>Fast</option>
                                        <option>Instant</option>
                                        <option>Custom</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 border border-spore-900 rounded-lg">
                            <h3 class="font-medium mb-3">Application Behavior</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Auto-lock wallet</h4>
                                        <p class="text-xs text-gray-400">Lock wallet after 5 minutes of inactivity</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-sm">Auto-update</h4>
                                        <p class="text-xs text-gray-400">Automatically download updates</p>
                                    </div>
                                    <label class="switch">
                                        <input type="checkbox" checked>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4 border border-spore-900 rounded-lg">
                            <h3 class="font-medium mb-3">Reset & Diagnostics</h3>
                            <div class="space-y-2">
                                <button class="w-full text-left py-2 px-3 text-sm rounded bg-spore-dark hover:bg-spore-primary hover:bg-opacity-10 hover:text-spore-primary">
                                    Clear Cache
                                </button>
                                <button class="w-full text-left py-2 px-3 text-sm rounded bg-spore-dark hover:bg-spore-primary hover:bg-opacity-10 hover:text-spore-primary">
                                    Reset Wallet Data
                                </button>
                                <button class="w-full text-left py-2 px-3 text-sm rounded bg-spore-dark hover:bg-spore-primary hover:bg-opacity-10 hover:text-spore-primary">
                                    Run Diagnostics
                                </button>
                                <button class="w-full text-left py-2 px-3 text-sm rounded bg-spore-dark hover:bg-spore-primary hover:bg-opacity-10 hover:text-spore-primary">
                                    Export Debug Logs
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Password Change Modal -->
    <div id="passwordModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 opacity-0 invisible transition-opacity">
        <div class="bg-black bg-opacity-80 backdrop-blur-sm rounded-xl w-full max-w-md max-h-[80vh] overflow-hidden mx-4 border border-spore-900">
            <div class="p-4 border-b border-spore-900 flex justify-between items-center">
                <h3 class="text-lg font-bold">Change Password</h3>
                <button onclick="togglePasswordModal()" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <form class="space-y-4">
                    <div>
                        <label for="currentPassword" class="block text-sm text-gray-400 mb-1">Current Password</label>
                        <input type="password" id="currentPassword" class="w-full bg-spore-dark border border-spore-900 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-spore-primary">
                    </div>
                    <div>
                        <label for="newPassword" class="block text-sm text-gray-400 mb-1">New Password</label>
                        <input type="password" id="newPassword" class="w-full bg-spore-dark border border-spore-900 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-spore-primary">
                        <p class="text-xs text-gray-400 mt-1">Must be at least 8 characters long</p>
                    </div>
                    <div>
                        <label for="confirmPassword" class="block text-sm text-gray-400 mb-1">Confirm New Password</label>
                        <input type="password" id="confirmPassword" class="w-full bg-spore-dark border border-spore-900 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-spore-primary">
                    </div>
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="togglePasswordModal()" class="bg-transparent border border-spore-primary text-spore-primary hover:bg-spore-primary hover:bg-opacity-10 py-2 px-4 rounded-lg font-medium">
                            Cancel
                        </button>
                        <button type="submit" class="bg-spore-primary text-spore-dark py-2 px-6 rounded-lg font-medium hover:bg-opacity-90">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Connected Devices Modal -->
    <div id="devicesModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 opacity-0 invisible transition-opacity">
        <div class="bg-black bg-opacity-80 backdrop-blur-sm rounded-xl w-full max-w-lg max-h-[80vh] overflow-hidden mx-4 border border-spore-900">
            <div class="p-4 border-b border-spore-900 flex justify-between items-center">
                <h3 class="text-lg font-bold">Connected Devices</h3>
                <button onclick="toggleDevicesModal()" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="overflow-y-auto max-h-[60vh] p-4 space-y-4">
                <div class="flex items-center justify-between p-3 bg-spore-dark rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="bg-spore-primary bg-opacity-10 p-2 rounded-full">
                            <i class="fas fa-desktop text-spore-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-medium">Windows 11 PC</h4>
                            <p class="text-xs text-gray-400">192.168.1.5 • Current session</p>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <button class="p-1.5 bg-spore-light hover:bg-spore-lighter rounded">
                            <i class="fas fa-sign-out-alt rotate-180 text-gray-400"></i>
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-spore-dark rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="bg-spore-primary bg-opacity-10 p-2 rounded-full">
                            <i class="fas fa-mobile text-spore-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-medium">iPhone 14 Pro</h4>
                            <p class="text-xs text-gray-400">192.168.1.8 • 2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <button class="p-1.5 bg-spore-light hover:bg-spore-lighter rounded">
                            <i class="fas fa-sign-out-alt rotate-180 text-gray-400"></i>
                        </button>
                    </div>
                </div>
                
                <div class="flex items-center justify-between p-3 bg-spore-dark rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="bg-spore-primary bg-opacity-10 p-2 rounded-full">
                            <i class="fas fa-tablet text-spore-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-medium">iPad Pro</h4>
                            <p class="text-xs text-gray-400">192.168.1.7 • 3 days ago</p>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <button class="p-1.5 bg-gray-800 hover:bg-gray-700 rounded">
                            <i class="fas fa-power-off text-red-400"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="p-4 border-t border-spore-dark text-center">
                <button class="text-spore-primary hover:underline text-sm">Log out all other devices</button>
            </div>
        </div>
    </div>
    
    <!-- Delete Account Modal -->
    <div id="deleteModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 opacity-0 invisible transition-opacity">
        <div class="bg-black bg-opacity-80 backdrop-blur-sm rounded-xl w-full max-w-lg max-h-[80vh] overflow-hidden mx-4 border border-red-900">
            <div class="p-4 border-b border-red-900 flex justify-between items-center">
                <h3 class="text-lg font-bold text-red-500">Delete Account</h3>
                <button onclick="toggleDeleteModal()" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="bg-red-900 bg-opacity-20 p-4 rounded-lg border border-red-900">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-exclamation-triangle text-red-500 mt-1"></i>
                            <div>
                                <h4 class="font-medium">Warning: Permanent Action</h4>
                                <p class="text-sm text-gray-400 mt-1">Deleting your account will permanently remove all your data, including your SPR balance, transaction history, and mining rewards. This action cannot be undone.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label for="verifyEmail" class="block text-sm text-gray-400 mt-4 mb-1">Enter your email to confirm</label>
                        <input type="email" id="verifyEmail" class="w-full bg-spore-dark border border-spore-900 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-spore-primary">
                    </div>
                    
                    <div>
                        <label for="deleteReason" class="block text-sm text-gray-400 mt-4 mb-1">Reason for leaving (optional)</label>
                        <select id="deleteReason" class="w-full bg-spore-dark border border-spore-900 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-spore-primary">
                            <option value="">Select a reason</option>
                            <option>Found a better platform</option>
                            <option>Not satisfied with service</option>
                            <option>Privacy concerns</option>
                            <option>Too complicated</option>
                            <option>Other</option>
                        </select>
                    </div>
                    
                    <div class="flex items-start mt-3">
                        <input type="checkbox" id="confirmDelete" class="mt-1 h-4 w-4 rounded border-spore-900">
                        <label for="confirmDelete" class="ml-2 block text-sm text-gray-300">
                            I understand that all my data will be permanently deleted and I will lose access to my SPR tokens.
                        </label>
                    </div>
                    
                    <div class="flex justify-end space-x-3 pt-6">
                        <button type="button" onclick="toggleDeleteModal()" class="bg-transparent border border-red-500 text-red-500 hover:bg-red-900 hover:bg-opacity-20 py-2 px-4 rounded-lg font-medium">
                            Cancel
                        </button>
                        <button type="button" class="bg-red-600 text-white py-2 px-6 rounded-lg font-medium hover:bg-opacity-90">
                            Delete Account
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Notifications Modal (copied from original) -->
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
        // Tab switching functionality
        function openTab(evt, tabName) {
            // Hide all tab content
            const tabContents = document.getElementsByClassName("tab-content");
            for (let i = 0; i < tabContents.length; i++) {
                tabContents[i].classList.add("hidden");
            }
            
            // Remove active class from all tab buttons
            const tabButtons = document.getElementsByClassName("tab-button");
            for (let i = 0; i < tabButtons.length; i++) {
                tabButtons[i].classList.remove("active");
            }
            
            // Show the current tab and add active class to the button
            document.getElementById(tabName).classList.remove("hidden");
            evt.currentTarget.classList.add("active");
        }
        
        // Modal toggle functions
        function togglePasswordModal() {
            const modal = document.getElementById('passwordModal');
            toggleModalVisibility(modal);
        }
        
        function toggleDevicesModal() {
            const modal = document.getElementById('devicesModal');
            toggleModalVisibility(modal);
        }
        
        function toggleDeleteModal() {
            const modal = document.getElementById('deleteModal');
            toggleModalVisibility(modal);
        }
        
        function toggleNotifications() {
            const modal = document.getElementById('notificationsModal');
            toggleModalVisibility(modal);
        }
        
        function toggleModalVisibility(modal) {
            if (modal.classList.contains('opacity-0')) {
                modal.classList.remove('opacity-0', 'invisible');
                modal.classList.add('opacity-100', 'visible');
            } else {
                modal.classList.remove('opacity-100', 'visible');
                modal.classList.add('opacity-0', 'invisible');
            }
        }
        
        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            const modals = ['passwordModal', 'devicesModal', 'deleteModal', 'notificationsModal'];
            modals.forEach(modalId => {
                const modal = document.getElementById(modalId);
                if (modal && event.target === modal) {
                    modal.classList.remove('opacity-100', 'visible');
                    modal.classList.add('opacity-0', 'invisible');
                }
            });
        });
        
        // Theme settings
        function setTheme(theme) {
            console.log(`Setting theme to ${theme}`);
            // In a real app, this would change the actual theme
        }
        
        function setAccent(color) {
            console.log(`Setting accent color to ${color}`);
            // In a real app, this would change the accent color
        }
        
        // Set the first tab as active by default
        document.addEventListener('DOMContentLoaded', function() {
            const firstTabButton = document.querySelector('.tab-button');
            const firstTabContent = document.getElementById('account');
            
            if (firstTabButton && firstTabContent) {
                firstTabButton.classList.add('active');
                firstTabContent.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>