<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SporeHub Community | SPR Cryptocurrency</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/ethers@5.7.2/dist/ethers.umd.min.js"></script>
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
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;500;600;700&display=swap');
        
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
        
        .coin-animation {
            animation: float 4s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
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
        
        .community-post {
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .community-post:hover {
            border-left: 3px solid #22c55e;
            transform: translateX(5px);
        }
        
        .active-tab {
            background-color: rgba(34,197,94,0.2);
            border-bottom: 2px solid #22c55e;
        }
        
        .mycelium-bg {
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(34,197,94,0.05) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(34,197,94,0.05) 0%, transparent 20%);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="border-b border-spore-900 sticky top-0 z-50 bg-black bg-opacity-80 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <span class="text-spore-400 text-2xl font-bold">Spore<span class="gradient-text">Hub</span></span>
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-10 flex items-baseline space-x-4">
                            <a href="SporeHub.php" class="text-gray-300 hover:text-spore-400 px-3 py-2 rounded-md text-sm font-medium">Home</a>
                            <a href="AboutSPR.php" class="text-gray-300 hover:text-spore-400 px-3 py-2 rounded-md text-sm font-medium">About SPR</a>
                            <a href="#" class="text-spore-400 px-3 py-2 rounded-md text-sm font-medium">Community</a>
                        </div>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="ml-4 flex items-center md:ml-6">
                        <button onclick="toggleModal('loginModal')" class="bg-spore-900 text-white px-4 py-2 rounded-md text-sm font-medium mr-3 hover:bg-spore-800 transition">
                        Log In
                        </button>
                        <button onclick="toggleModal('signupModal')" class="bg-spore-600 text-black px-4 py-2 rounded-md text-sm font-medium hover:bg-spore-500 transition">
                        Sign Up
                        </button>
                    </div>
                </div>
                <div class="-mr-2 flex md:hidden">
                    <!-- Mobile menu button -->
                    <button class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none" id="mobile-menu-button">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile menu, toggle classes based on menu state -->
        <div class="hidden md:hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="SporeHub.php" class="text-gray-300 hover:text-spore-400 block px-3 py-2 rounded-md text-base font-medium">Home</a>
                <a href="AboutSPR.php" class="text-gray-300 hover:text-spore-400 block px-3 py-2 rounded-md text-base font-medium">About SPR</a>
                <a href="#" class="text-spore-400 block px-3 py-2 rounded-md text-base font-medium">Community</a>
            </div>
            <div class="pt-4 pb-3 border-t border-gray-700">
                <div class="flex items-center px-5">
                    <button onclick="toggleModal('loginModal')" class="bg-spore-900 text-white px-4 py-2 rounded-md text-sm font-medium mr-3 hover:bg-spore-800 transition">
                    Log In
                    </button>
                    <button onclick="toggleModal('signupModal')" class="bg-spore-600 text-black px-4 py-2 rounded-md text-sm font-medium hover:bg-spore-500 transition">
                    Sign Up
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Community Hero Section -->
    <div class="relative overflow-hidden mycelium-bg">
        <div class="max-w-7xl mx-auto py-20 px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-5xl tracking-tight font-extrabold sm:text-6xl">
                    <span class="block gradient-text">SporeHub Community</span>
                </h1>
                <p class="mt-5 max-w-xl mx-auto text-xl text-gray-300">
                    Connect, collaborate, and grow with thousands of SPR enthusiasts worldwide.
                </p>
                <div class="mt-8 flex justify-center gap-4">
                    <div class="inline-flex rounded-md shadow">
                        <a href="#" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-black bg-spore-400 hover:bg-spore-300">
                            <i class="fab fa-discord mr-2"></i> Join Discord
                        </a>
                    </div>
                    <div class="inline-flex rounded-md shadow">
                        <a href="#" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-base font-medium rounded-md text-spore-400 border-spore-400 hover:border-spore-300 hover:text-spore-300">
                            <i class="fab fa-twitter mr-2"></i> Follow Twitter
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-4 text-center">
                <div class="px-4 py-5 bg-spore-950 rounded-lg">
                    <span class="text-3xl font-extrabold text-spore-400">25K+</span>
                    <p class="mt-1 text-sm text-spore-200">Community Members</p>
                </div>
                <div class="px-4 py-5 bg-spore-950 rounded-lg">
                    <span class="text-3xl font-extrabold text-spore-400">500+</span>
                    <p class="mt-1 text-sm text-spore-200">Active Developers</p>
                </div>
                <div class="px-4 py-5 bg-spore-950 rounded-lg">
                    <span class="text-3xl font-extrabold text-spore-400">1.2K</span>
                    <p class="mt-1 text-sm text-spore-200">Projects Built</p>
                </div>
                <div class="px-4 py-5 bg-spore-950 rounded-lg">
                    <span class="text-3xl font-extrabold text-spore-400">24/7</span>
                    <p class="mt-1 text-sm text-spore-200">Support</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Community Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Main Content -->
            <div class="lg:w-2/3">
                <!-- Community Tabs -->
                <div class="border-b border-spore-900">
                    <nav class="-mb-px flex space-x-8">
                        <button onclick="changeTab('discussions')" id="discussions-tab" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm active-tab text-spore-400">
                            <i class="fas fa-comments mr-2"></i> Discussions
                        </button>
                        <button onclick="changeTab('announcements')" id="announcements-tab" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm text-gray-500 hover:text-spore-400 border-transparent">
                            <i class="fas fa-bullhorn mr-2"></i> Announcements
                        </button>
                        <button onclick="changeTab('events')" id="events-tab" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm text-gray-500 hover:text-spore-400 border-transparent">
                            <i class="fas fa-calendar-alt mr-2"></i> Events
                        </button>
                    </nav>
                </div>
                
                <!-- Discussions Tab Content -->
                <div id="discussions-content" class="mt-4">
                    <!-- Search and Post Creation -->
                    <div class="mb-6 flex flex-col sm:flex-row gap-4">
                        <div class="relative flex-grow">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-500"></i>
                            </div>
                            <input type="text" class="block w-full pl-10 pr-3 py-2 bg-spore-950 border border-spore-900 rounded-md text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-spore-500 focus:border-transparent" placeholder="Search community discussions...">
                        </div>
                        <button onclick="toggleModal('createPostModal')" class="bg-spore-600 text-black px-4 py-2 rounded-md text-sm font-medium hover:bg-spore-500 transition flex items-center">
                            <i class="fas fa-plus mr-2"></i> New Post
                        </button>
                    </div>
                    
                    <!-- Discussion Posts -->
                    <div class="space-y-4">
                        <!-- Pinned Post -->
                        <div class="community-post rounded-lg p-4 bg-black bg-opacity-40 border border-spore-900">
                            <div class="flex items-start">
                                <img class="h-10 w-10 rounded-full border border-spore-700" src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                                <div class="ml-3 flex-1">
                                    <div class="flex items-center">
                                        <div class="flex items-center space-x-1">
                                            <span class="text-sm font-medium text-spore-400">@core_dev</span>
                                            <span class="text-xs text-gray-500">•</span>
                                            <span class="text-xs text-gray-500">Pinned</span>
                                        </div>
                                        <span class="text-xs ml-auto px-2 py-1 rounded-full bg-spore-900 text-spore-200">Official</span>
                                    </div>
                                    <h4 class="mt-1 text-lg font-medium text-white">SPR Network Upgrade - v2.0.0 Coming Soon</h4>
                                    <p class="mt-2 text-sm text-gray-400">We're excited to announce that SPR Network v2.0.0 is scheduled for deployment on January 15th, 2024. This upgrade will introduce a new staking mechanism with higher APY, reduced gas fees, and enhanced security features...</p>
                                    <div class="mt-3 flex justify-between items-center">
                                        <div class="flex space-x-4">
                                            <span class="text-xs text-gray-500 hover:text-spore-300 cursor-pointer flex items-center">
                                                <i class="far fa-comment mr-1"></i> 42 comments
                                            </span>
                                            <span class="text-xs text-gray-500 hover:text-spore-300 cursor-pointer flex items-center">
                                                <i class="far fa-eye mr-1"></i> 1.2k views
                                            </span>
                                            <span class="text-xs text-gray-500 hover:text-spore-300 cursor-pointer flex items-center">
                                                <i class="far fa-clock mr-1"></i> 2 days ago
                                            </span>
                                        </div>
                                        <button class="text-xs text-spore-400 hover:text-spore-300">
                                            <i class="far fa-bookmark"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Regular Post 1 -->
                        <div class="community-post rounded-lg p-4 bg-black bg-opacity-40 border border-spore-900">
                            <div class="flex items-start">
                                <img class="h-10 w-10 rounded-full border border-spore-700" src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                                <div class="ml-3 flex-1">
                                    <div class="flex items-center">
                                        <div class="flex items-center space-x-1">
                                            <span class="text-sm font-medium text-spore-400">@fungi_lover</span>
                                            <span class="text-xs text-gray-500">•</span>
                                            <span class="text-xs text-gray-500">Posted by</span>
                                            <span class="text-xs px-2 py-1 rounded-full bg-spore-900 text-spore-200 flex items-center">
                                                <i class="fas fa-check-circle mr-1"></i> Verified
                                            </span>
                                        </div>
                                        <span class="text-xs ml-auto text-gray-500">5h ago</span>
                                    </div>
                                    <h4 class="mt-1 text-lg font-medium text-white">How to build a dApp on Spore Network</h4>
                                    <p class="mt-2 text-sm text-gray-400">I've been experimenting with building decentralized applications on Spore Network and wanted to share my journey. The first thing you'll want to do is set up your development environment...</p>
                                    <div class="mt-3 flex justify-between items-center">
                                        <div class="flex space-x-4">
                                            <span class="text-xs text-gray-500 hover:text-spore-300 cursor-pointer flex items-center">
                                                <i class="far fa-comment mr-1"></i> 18 comments
                                            </span>
                                            <span class="text-xs text-gray-500 hover:text-spore-300 cursor-pointer flex items-center">
                                                <i class="far fa-eye mr-1"></i> 320 views
                                            </span>
                                        </div>
                                        <button class="text-xs text-spore-400 hover:text-spore-300">
                                            <i class="far fa-bookmark"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Regular Post 2 -->
                        <div class="community-post rounded-lg p-4 bg-black bg-opacity-40 border border-spore-900">
                            <div class="flex items-start">
                                <img class="h-10 w-10 rounded-full border border-spore-700" src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                                <div class="ml-3 flex-1">
                                    <div class="flex items-center">
                                        <div class="flex items-center space-x-1">
                                            <span class="text-sm font-medium text-spore-400">@myco_investor</span>
                                            <span class="text-xs text-gray-500">•</span>
                                            <span class="text-xs text-gray-500">Posted by</span>
                                        </div>
                                        <span class="text-xs ml-auto text-gray-500">1d ago</span>
                                    </div>
                                    <h4 class="mt-1 text-lg font-medium text-white">SPR staking rewards analysis Q4 2023</h4>
                                    <p class="mt-2 text-sm text-gray-400">After staking SPR tokens for 3 months, I wanted to analyze the actual APY compared to what was promised. Here are my findings based on a 10,000 SPR stake...</p>
                                    <div class="mt-3 flex justify-between items-center">
                                        <div class="flex space-x-4">
                                            <span class="text-xs text-gray-500 hover:text-spore-300 cursor-pointer flex items-center">
                                                <i class="far fa-comment mr-1"></i> 26 comments
                                            </span>
                                            <span class="text-xs text-gray-500 hover:text-spore-300 cursor-pointer flex items-center">
                                                <i class="far fa-eye mr-1"></i> 510 views
                                            </span>
                                        </div>
                                        <button class="text-xs text-spore-400 hover:text-spore-300">
                                            <i class="far fa-bookmark"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="flex justify-between items-center mt-8">
                            <button class="inline-flex items-center px-3 py-2 border border-spore-900 text-sm font-medium rounded-md text-spore-400 bg-spore-950 hover:bg-spore-900">
                                <i class="fas fa-arrow-left mr-2"></i> Previous
                            </button>
                            <div class="flex space-x-1">
                                <button class="px-3 py-2 rounded-md text-sm font-medium text-white bg-spore-700">1</button>
                                <button class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:text-white">2</button>
                                <button class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:text-white">3</button>
                                <span class="px-3 py-2 text-gray-400">...</span>
                                <button class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:text-white">8</button>
                            </div>
                            <button class="inline-flex items-center px-3 py-2 border border-spore-900 text-sm font-medium rounded-md text-spore-400 bg-spore-950 hover:bg-spore-900">
                                Next <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Announcements Tab Content (Hidden by default) -->
                <div id="announcements-content" class="mt-4 hidden">
                    <div class="text-center py-10">
                        <i class="fas fa-bullhorn text-4xl text-spore-400 mb-4"></i>
                        <h3 class="text-xl font-medium text-white">Official Announcements</h3>
                        <p class="mt-2 text-gray-400">Important updates from the SporeHub team will appear here.</p>
                    </div>
                </div>
                
                <!-- Events Tab Content (Hidden by default) -->
                <div id="events-content" class="mt-4 hidden">
                    <div class="text-center py-10">
                        <i class="fas fa-calendar-alt text-4xl text-spore-400 mb-4"></i>
                        <h3 class="text-xl font-medium text-white">Upcoming Events</h3>
                        <p class="mt-2 text-gray-400">Community meetups, AMAs, and hackathons will be listed here.</p>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="lg:w-1/3">
                <!-- Community Guidelines -->
                <div class="bg-black bg-opacity-40 rounded-lg p-6 border border-spore-900 mb-6">
                    <h3 class="text-lg font-medium text-white mb-4 flex items-center">
                        <i class="fas fa-info-circle text-spore-400 mr-2"></i> Community Guidelines
                    </h3>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-start">
                            <div class="flex-shrink-0 h-5 w-5 text-spore-400 pt-0.5">
                                <i class="fas fa-seedling"></i>
                            </div>
                            <span class="ml-2">Be respectful and inclusive at all times.</span>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 h-5 w-5 text-spore-400 pt-0.5">
                                <i class="fas fa-seedling"></i>
                            </div>
                            <span class="ml-2">No spam, self-promotion without permission, or referral links.</span>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 h-5 w-5 text-spore-400 pt-0.5">
                                <i class="fas fa-seedling"></i>
                            </div>
                            <span class="ml-2">Keep discussions relevant to SporeHub and blockchain technology.</span>
                        </li>
                        <li class="flex items-start">
                            <div class="flex-shrink-0 h-5 w-5 text-spore-400 pt-0.5">
                                <i class="fas fa-seedling"></i>
                            </div>
                            <span class="ml-2">No price speculation, market discussion, or trading advice.</span>
                        </li>
                    </ul>
                    <button class="mt-4 w-full text-center text-sm text-spore-400 hover:text-spore-300">
                        View full guidelines →
                    </button>
                </div>
                
                <!-- Online Members -->
                <div class="bg-black bg-opacity-40 rounded-lg p-6 border border-spore-900 mb-6">
                    <h3 class="text-lg font-medium text-white mb-4 flex items-center">
                        <i class="fas fa-users text-spore-400 mr-2"></i> Online Members
                    </h3>
                    <div class="flex flex-wrap gap-3">
                        <img class="h-10 w-10 rounded-full border border-spore-700 hover:border-spore-400 transition" src="https://randomuser.me/api/portraits/women/44.jpg" alt="" title="@alice_spr">
                        <img class="h-10 w-10 rounded-full border border-spore-700 hover:border-spore-400 transition" src="https://randomuser.me/api/portraits/men/32.jpg" alt="" title="@bob_fungi">
                        <img class="h-10 w-10 rounded-full border border-spore-700 hover:border-spore-400 transition" src="https://randomuser.me/api/portraits/women/68.jpg" alt="" title="@crypto_carol">
                        <img class="h-10 w-10 rounded-full border border-spore-700 hover:border-spore-400 transition" src="https://randomuser.me/api/portraits/men/75.jpg" alt="" title="@dave_myco">
                        <img class="h-10 w-10 rounded-full border border-spore-700 hover:border-spore-400 transition" src="https://randomuser.me/api/portraits/women/12.jpg" alt="" title="@eve_spore">
                        <img class="h-10 w-10 rounded-full border border-spore-700 hover:border-spore-400 transition" src="https://randomuser.me/api/portraits/men/91.jpg" alt="" title="@frank_decentral">
                        <span class="h-10 px-4 inline-flex items-center justify-center rounded-full border border-spore-700 text-xs text-spore-300">
                            +124 more
                        </span>
                    </div>
                </div>
                
                <!-- Trending Topics -->
                <div class="bg-black bg-opacity-40 rounded-lg p-6 border border-spore-900">
                    <h3 class="text-lg font-medium text-white mb-4 flex items-center">
                        <i class="fas fa-fire text-spore-400 mr-2"></i> Trending Topics
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <span class="text-sm font-medium text-spore-400">#1</span>
                            <div class="ml-3">
                                <a href="#" class="text-sm font-medium text-white hover:text-spore-400">v2.0.0 Upgrade</a>
                                <p class="text-xs text-gray-400">382 posts this week</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <span class="text-sm font-medium text-spore-400">#2</span>
                            <div class="ml-3">
                                <a href="#" class="text-sm font-medium text-white hover:text-spore-400">Staking Rewards</a>
                                <p class="text-xs text-gray-400">271 posts this week</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <span class="text-sm font-medium text-spore-400">#3</span>
                            <div class="ml-3">
                                <a href="#" class="text-sm font-medium text-white hover:text-spore-400">Wallet Integration</a>
                                <p class="text-xs text-gray-400">198 posts this week</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <span class="text-sm font-medium text-spore-400">#4</span>
                            <div class="ml-3">
                                <a href="#" class="text-sm font-medium text-white hover:text-spore-400">Developer Tools</a>
                                <p class="text-xs text-gray-400">152 posts this week</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <span class="text-sm font-medium text-spore-400">#5</span>
                            <div class="ml-3">
                                <a href="#" class="text-sm font-medium text-white hover:text-spore-400">Hackathon 2024</a>
                                <p class="text-xs text-gray-400">127 posts this week</p>
                            </div>
                        </div>
                    </div>
                    <button class="mt-4 w-full text-center text-sm text-spore-400 hover:text-spore-300">
                        View all trending topics →
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Community Spotlight -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                <span class="gradient-text">Community Spotlight</span>
            </h2>
            <p class="mt-3 max-w-2xl mx-auto text-gray-400 sm:mt-4">
                Meet the most active and helpful members of our community
            </p>
        </div>
        
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Member 1 -->
            <div class="pt-6 bg-black bg-opacity-40 rounded-lg overflow-hidden border border-spore-900">
                <div class="px-6 pb-8 text-center">
                    <img class="h-24 w-24 rounded-full border-2 border-spore-500 mx-auto mb-4" src="https://images.unsplash.com/photo-1506863530036-1efeddceb993?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                    <h3 class="text-lg font-medium text-white mb-1">@myco_wizard</h3>
                    <p class="text-xs text-spore-400 mb-3">Community Lead</p>
                    <p class="text-sm text-gray-400 mb-4">Helping new users navigate the SporeHub ecosystem since 2022. Host of weekly AMAs.</p>
                    <div class="flex justify-center space-x-4">
                        <span class="text-xs px-2 py-1 rounded-full bg-spore-900 text-spore-200 flex items-center">
                            <i class="fas fa-medal mr-1"></i> Top Contributor
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Member 2 -->
            <div class="pt-6 bg-black bg-opacity-40 rounded-lg overflow-hidden border border-spore-900">
                <div class="px-6 pb-8 text-center">
                    <img class="h-24 w-24 rounded-full border-2 border-spore-500 mx-auto mb-4" src="https://images.unsplash.com/photo-1499952127939-9bbf5af6c51c?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                    <h3 class="text-lg font-medium text-white mb-1">@decentral_jane</h3>
                    <p class="text-xs text-spore-400 mb-3">Core Developer</p>
                    <p class="text-sm text-gray-400 mb-4">Building developer tools and documentation for the Spore Network protocol.</p>
                    <div class="flex justify-center space-x-4">
                        <span class="text-xs px-2 py-1 rounded-full bg-spore-900 text-spore-200 flex items-center">
                            <i class="fas fa-code mr-1"></i> Dev Team
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Member 3 -->
            <div class="pt-6 bg-black bg-opacity-40 rounded-lg overflow-hidden border border-spore-900">
                <div class="px-6 pb-8 text-center">
                    <img class="h-24 w-24 rounded-full border-2 border-spore-500 mx-auto mb-4" src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                    <h3 class="text-lg font-medium text-white mb-1">@fungal_flip</h3>
                    <p class="text-xs text-spore-400 mb-3">Moderator</p>
                    <p class="text-sm text-gray-400 mb-4">Keeping the community productive and positive. Creator of the Community Guidelines.</p>
                    <div class="flex justify-center space-x-4">
                        <span class="text-xs px-2 py-1 rounded-full bg-spore-900 text-spore-200 flex items-center">
                            <i class="fas fa-shield-alt mr-1"></i> Moderator
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Member 4 -->
            <div class="pt-6 bg-black bg-opacity-40 rounded-lg overflow-hidden border border-spore-900">
                <div class="px-6 pb-8 text-center">
                    <img class="h-24 w-24 rounded-full border-2 border-spore-500 mx-auto mb-4" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="">
                    <h3 class="text-lg font-medium text-white mb-1">@spore_artist</h3>
                    <p class="text-xs text-spore-400 mb-3">Community Artist</p>
                    <p class="text-sm text-gray-400 mb-4">Creator of all the amazing SporeHub artwork and infographics you see across our platforms.</p>
                    <div class="flex justify-center space-x-4">
                        <span class="text-xs px-2 py-1 rounded-full bg-spore-900 text-spore-200 flex items-center">
                            <i class="fas fa-palette mr-1"></i> Designer
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="bg-gradient-to-r from-spore-950 to-black rounded-xl p-8 border border-spore-900">
            <div class="text-center">
                <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                    <span class="gradient-text">Join the Conversation</span>
                </h2>
                <p class="mt-3 max-w-2xl mx-auto text-gray-300 sm:mt-4">
                    Connect with thousands of SPR enthusiasts, developers, and investors across our ecosystem.
                </p>
                <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4 max-w-2xl mx-auto">
                    <a href="#" class="col-span-1 flex items-center justify-center px-4 py-3 rounded-md bg-spore-900 hover:bg-spore-800 text-white">
                        <i class="fab fa-discord mr-2"></i> Discord
                    </a>
                    <a href="#" class="col-span-1 flex items-center justify-center px-4 py-3 rounded-md bg-spore-900 hover:bg-spore-800 text-white">
                        <i class="fab fa-twitter mr-2"></i> Twitter
                    </a>
                    <a href="#" class="col-span-1 flex items-center justify-center px-4 py-3 rounded-md bg-spore-900 hover:bg-spore-800 text-white">
                        <i class="fab fa-telegram-plane mr-2"></i> Telegram
                    </a>
                    <a href="#" class="col-span-1 flex items-center justify-center px-4 py-3 rounded-md bg-spore-900 hover:bg-spore-800 text-white">
                        <i class="fab fa-github mr-2"></i> GitHub
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-black border-t border-spore-900">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-sm font-semibold text-spore-300 tracking-wider uppercase">SporeHub</h3>
                    <ul class="mt-4 space-y-4">
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">About</a></li>
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">Careers</a></li>
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">Blog</a></li>
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">Press</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-spore-300 tracking-wider uppercase">Resources</h3>
                    <ul class="mt-4 space-y-4">
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">Documentation</a></li>
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">Guides</a></li>
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">API</a></li>
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">Status</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-spore-300 tracking-wider uppercase">Community</h3>
                    <ul class="mt-4 space-y-4">
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">Discord</a></li>
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">Twitter</a></li>
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">Telegram</a></li>
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">GitHub</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-spore-300 tracking-wider uppercase">Legal</h3>
                    <ul class="mt-4 space-y-4">
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">Privacy</a></li>
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">Terms</a></li>
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">Cookie Policy</a></li>
                        <li><a href="#" class="text-base text-gray-300 hover:text-spore-400">Licenses</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-12 border-t border-spore-900 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-base text-gray-400">
                    &copy; 2023 SporeHub. All rights reserved.
                </p>
                <div class="mt-4 md:mt-0 flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-spore-400">
                        <span class="sr-only">Facebook</span>
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-spore-400">
                        <span class="sr-only">Twitter</span>
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-spore-400">
                        <span class="sr-only">GitHub</span>
                        <i class="fab fa-github"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-spore-400">
                        <span class="sr-only">Telegram</span>
                        <i class="fab fa-telegram-plane"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-spore-400">
                        <span class="sr-only">Discord</span>
                        <i class="fab fa-discord"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Create Post Modal -->
    <div id="createPostModal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center hidden z-50">
        <div class="bg-spore-900 bg-opacity-80 rounded-xl p-8 max-w-2xl w-full border border-spore-800 backdrop-blur-sm">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-white">Create New Post</h2>
                <button onclick="closeModal('createPostModal')" class="text-gray-400 hover:text-white">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form class="space-y-4">
                <div>
                    <label for="postTitle" class="block text-sm font-medium text-spore-200 mb-1">Title</label>
                    <input type="text" id="postTitle" class="w-full bg-spore-950 border border-spore-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-spore-500 focus:border-transparent" placeholder="What's your post about?">
                </div>
                
                <div>
                    <label for="postCategory" class="block text-sm font-medium text-spore-200 mb-1">Category</label>
                    <select id="postCategory" class="w-full bg-spore-950 border border-spore-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-spore-500 focus:border-transparent">
                        <option value="" disabled selected>Select a category</option>
                        <option value="discussion">Discussion</option>
                        <option value="question">Question</option>
                        <option value="announcement">Announcement</option>
                        <option value="technical">Technical Help</option>
                    </select>
                </div>
                
                <div>
                    <label for="postContent" class="block text-sm font-medium text-spore-200 mb-1">Content</label>
                    <textarea id="postContent" rows="6" class="w-full bg-spore-950 border border-spore-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-spore-500 focus:border-transparent" placeholder="Write your post content here (supports Markdown)..."></textarea>
                </div>
                
                <div class="flex justify-between">
                    <div>
                        <button type="button" class="inline-flex items-center px-4 py-2 border border-spore-800 rounded-md shadow-sm text-sm font-medium text-spore-200 bg-transparent hover:bg-spore-800">
                            <i class="fas fa-paperclip mr-2"></i> Attach File
                        </button>
                        <button type="button" class="ml-2 inline-flex items-center px-4 py-2 border border-spore-800 rounded-md shadow-sm text-sm font-medium text-spore-200 bg-transparent hover:bg-spore-800">
                            <i class="fas fa-code mr-2"></i> Code Block
                        </button>
                    </div>
                    <div>
                        <button type="button" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-black bg-spore-400 hover:bg-spore-300">
                            Preview Post
                        </button>
                        <button type="submit" class="ml-2 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-black bg-spore-600 hover:bg-spore-500">
                            Publish
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Login Modal -->
    <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center hidden z-50">
        <div class="bg-spore-900 bg-opacity-80 rounded-xl p-8 max-w-md w-full border border-spore-800 backdrop-blur-sm">
            <div class="flex justify-start">
                <button onclick="closeModal('loginModal')" class="text-spore-400 hover:text-spore-300 text-sm mb-4 flex items-center">
                    ← Back
                </button>
            </div>
            <div class="text-center mb-8">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-16 h-16 rounded-full bg-spore-500 flex items-center justify-center text-2xl font-bold text-spore-950">
                        SPR
                    </div>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Welcome Back</h1>
                <p class="text-spore-300">Sign in to your SporeHub account</p>
            </div>

            <form class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-spore-200 mb-1">Email Address</label>
                    <input type="email" id="email" class="w-full bg-spore-950 border border-spore-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-spore-500" placeholder="your@email.com">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-spore-200 mb-1">Password</label>
                    <input type="password" id="password" class="w-full bg-spore-950 border border-spore-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-spore-500" placeholder="••••••••">
                    <div class="flex justify-end mt-1">
                        <a href="#" class="text-sm text-spore-400 hover:text-spore-300">Forgot password?</a>
                    </div>
                </div>
                <button type="submit" class="w-full bg-spore-500 hover:bg-spore-400 text-black font-bold py-3 px-4 rounded-lg transition duration-200">
                    Sign In
                </button>
                <div class="text-center pt-4 border-t border-spore-800">
                    <p class="text-spore-300">Don't have an account? <a href="#" onclick="toggleAuthForms()" class="text-spore-400 hover:text-spore-300 font-medium">Sign up</a></p>
                </div>
            </form>
        </div>
    </div>

    <!-- Sign Up Modal -->
    <div id="signupModal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center hidden z-50">
        <div class="bg-spore-900 bg-opacity-80 rounded-xl p-8 max-w-md w-full border border-spore-800 backdrop-blur-sm">
            <div class="flex justify-start">
                <button onclick="closeModal('signupModal')" class="text-spore-400 hover:text-spore-300 text-sm mb-4 flex items-center">
                    ← Back
                </button>
            </div>

            <div class="text-center mb-8">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-16 h-16 rounded-full bg-spore-500 flex items-center justify-center text-2xl font-bold text-spore-950">
                        SPR
                    </div>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Create Account</h1>
                <p class="text-spore-300">Join the SporeHub ecosystem</p>
            </div>

            <form class="space-y-4">
                <div>
                    <label for="signupEmail" class="block text-sm font-medium text-spore-200 mb-1">Email Address</label>
                    <input type="email" id="signupEmail" class="w-full bg-spore-950 border border-spore-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-spore-500" placeholder="your@email.com">
                </div>
                <div>
                    <label for="signupPassword" class="block text-sm font-medium text-spore-200 mb-1">Password</label>
                    <input type="password" id="signupPassword" class="w-full bg-spore-950 border border-spore-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-spore-500" placeholder="••••••••">
                    <p class="text-xs text-gray-500 mt-1">Use 8+ characters with a mix of letters, numbers and symbols</p>
                </div>
                <div>
                    <label for="confirmPassword" class="block text-sm font-medium text-spore-200 mb-1">Confirm Password</label>
                    <input type="password" id="confirmPassword" class="w-full bg-spore-950 border border-spore-800 rounded-lg py-3 px-4 text-white focus:outline-none focus:ring-2 focus:ring-spore-500" placeholder="••••••••">
                </div>
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="terms" aria-describedby="terms" type="checkbox" class="w-4 h-4 border border-spore-800 rounded bg-spore-950 focus:ring-3 focus:ring-spore-500">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="terms" class="font-light text-gray-300">I accept the <a class="font-medium text-spore-400 hover:text-spore-300" href="#">Terms and Conditions</a></label>
                    </div>
                </div>
                <button type="submit" class="w-full bg-spore-500 hover:bg-spore-400 text-black font-bold py-3 px-4 rounded-lg transition duration-200">
                    Create Account
                </button>
                <div class="text-center pt-4 border-t border-spore-800">
                    <p class="text-spore-300">Already have an account? <a href="#" onclick="toggleAuthForms()" class="text-spore-400 hover:text-spore-300 font-medium">Sign in</a></p>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Tab functionality
        function changeTab(tabName) {
            // Hide all tab contents
            document.getElementById('discussions-content').classList.add('hidden');
            document.getElementById('announcements-content').classList.add('hidden');
            document.getElementById('events-content').classList.add('hidden');
            
            // Remove active state from all tabs
            document.getElementById('discussions-tab').classList.remove('active-tab', 'text-spore-400');
            document.getElementById('discussions-tab').classList.add('text-gray-500');
            document.getElementById('announcements-tab').classList.remove('active-tab', 'text-spore-400');
            document.getElementById('announcements-tab').classList.add('text-gray-500');
            document.getElementById('events-tab').classList.remove('active-tab', 'text-spore-400');
            document.getElementById('events-tab').classList.add('text-gray-500');
            
            // Show selected tab content and mark tab as active
            document.getElementById(`${tabName}-content`).classList.remove('hidden');
            document.getElementById(`${tabName}-tab`).classList.add('active-tab', 'text-spore-400');
            document.getElementById(`${tabName}-tab`).classList.remove('text-gray-500');
        }

        // Modal functionality
        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.toggle('hidden');
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('hidden');
            }
        }

        // Connect Wallet functionality
        window.onload = function () {
            const connectWalletBtn = document.getElementById('connectWalletBtn');
            const walletDisplay = document.getElementById('walletAddress');

            if (!connectWalletBtn) return; // make sure the button exists

            connectWalletBtn.onclick = async () => {
                if (typeof window.ethereum !== 'undefined') {
                    try {
                        const provider = new ethers.providers.Web3Provider(window.ethereum);
                        await provider.send("eth_requestAccounts", []);
                        const signer = provider.getSigner();
                        const address = await signer.getAddress();

                        walletDisplay.textContent = "Connected: " + address;
                        connectWalletBtn.textContent = "Connected";
                        connectWalletBtn.disabled = true;
                    } catch (error) {
                        console.error("Connection error:", error);
                        walletDisplay.textContent = "Error connecting wallet.";
                    }
                } else {
                    alert("MetaMask is not installed. Please install it to use SporeHub.");
                }
            };
        };
    </script>
</body>
</html>