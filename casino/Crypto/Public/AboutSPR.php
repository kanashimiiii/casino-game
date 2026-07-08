<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SporeHub | SPR Cryptocurrency</title>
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
        
        .graph-container {
            position: relative;
            height: 300px;
            overflow: hidden;
        }
        
        .graph-line {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, rgba(34,197,94,0), rgba(34,197,94,1), rgba(34,197,94,0));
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
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="border-b border-spore-900 sticky top-0 z-50 bg-black bg-opacity-80 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto pxExample-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <span class="text-spore-400 text-2xl font-bold">Spore<span class="gradient-text">Hub</span></span>
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-10 flex items-baseline space-x-4">
                            <a href="SporeHub.php" class="text-gray-300 hover:text-spore-400 px-3 py-2 rounded-md text-sm font-medium">Home</a>
                            <a href="AboutSPR.php" class="text-spore-400 px-3 py-2 rounded-md text-sm font-medium">About SPR</a>
                            <a href="Community.php" class="text-gray-300 hover:text-spore-400 px-3 py-2 rounded-md text-sm font-medium">Community</a>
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
                <a href="SporeHub.php" class="text-spore-400 block px-3 py-2 rounded-md text-base font-medium">Home</a>
                <a href="AboutSPR.php" class="text-gray-300 hover:text-spore-400 block px-3 py-2 rounded-md text-base font-medium">About SPR</a>
                <a href="Community.php" class="text-gray-300 hover:text-spore-400 block px-3 py-2 rounded-md text-base font-medium">Community</a>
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
    
    <!-- Hero Section (About SPR) -->
    <div class="relative overflow-hidden bg-gradient-to-b from-spore-950 to-black">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:py-24 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl tracking-tight font-extrabold text-white sm:text-5xl md:text-6xl">
                <span class="block gradient-text">About Spores (SPR)</span>
            </h1>
            <p class="mt-3 max-w-md mx-auto text-base text-gray-300 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                The revolutionary cryptocurrency inspired by nature's most resilient organisms
            </p>
        </div>
    </div>

    <!-- Video Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="relative aspect-w-16 aspect-h-9 rounded-xl overflow-hidden border border-spore-900">
            <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                <button class="bg-spore-600 bg-opacity-80 hover:bg-spore-500 text-white rounded-full w-20 h-20 flex items-center justify-center transition-all">
                    <i class="fas fa-play text-2xl"></i>
                </button>
            </div>
            <img src="https://images.unsplash.com/photo-1639762681057-408e52192e55" alt="Spore Network" class="w-full h-full object-cover">
        </div>
    </div>

    <!-- About Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="prose prose-invert max-w-none">
            <h2 class="gradient-text">The Fungal Inspiration</h2>
            <p>
                Spores (SPR) draws its inspiration from nature's most resilient and interconnected organisms - fungi. 
                Just as mycelium networks efficiently distribute nutrients across vast ecosystems, SPR creates 
                a decentralized network for value exchange that is:
            </p>
            <ul>
                <li>Self-healing (automatic node replacement)</li>
                <li>Scalable (grows with demand)</li>
                <li>Efficient (low energy consumption)</li>
                <li>Resilient (distributed network architecture)</li>
            </ul>

            <h2 class="gradient-text mt-12">Technical Specifications</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-6">
                <div class="bg-black bg-opacity-50 p-6 rounded-lg border border-spore-900">
                    <h3 class="text-spore-400">Blockchain Technology</h3>
                    <ul class="mt-4 space-y-3">
                        <li><span class="font-medium">Consensus:</span> Proof-of-Spore (PoS++ variant)</li>
                        <li><span class="font-medium">Block Time:</span> 2 seconds</li>
                        <li><span class="font-medium">Transactions/sec:</span> 5,000+</li>
                        <li><span class="font-medium">Smart Contracts:</span> SporeScript EVM-compatible</li>
                    </ul>
                </div>
                <div class="bg-black bg-opacity-50 p-6 rounded-lg border border-spore-900">
                    <h3 class="text-spore-400">Network Stats</h3>
                    <ul class="mt-4 space-y-3">
                        <li><span class="font-medium">Nodes:</span> 2,450+ worldwide</li>
                        <li><span class="font-medium">Staked:</span> 42% of total supply</li>
                        <li><span class="font-medium">Avg. Fee:</span> $0.0004 per transaction</li>
                        <li><span class="font-medium">Carbon Neutral:</span> Since 2022</li>
                    </ul>
                </div>
            </div>

            <h2 class="gradient-text mt-12">Our Vision</h2>
            <p>
                Spores aims to create the first truly biomimetic cryptocurrency that learns from nature's 350 
                million years of fungal network optimization. Our three core principles:
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <div class="bg-spore-900 bg-opacity-30 p-6 rounded-lg border border-spore-800">
                    <h3 class="text-spore-400 flex items-center">
                        <i class="fas fa-recycle mr-2"></i> Sustainability
                    </h3>
                    <p class="mt-2">Energy-efficient consensus that grows without waste</p>
                </div>
                <div class="bg-spore-900 bg-opacity-30 p-6 rounded-lg border border-spore-800">
                    <h3 class="text-spore-400 flex items-center">
                        <i class="fas fa-project-diagram mr-2"></i> Connection
                    </h3>
                    <p class="mt-2">Network that thrives through node cooperation</p>
                </div>
                <div class="bg-spore-900 bg-opacity-30 p-6 rounded-lg border border-spore-800">
                    <h3 class="text-spore-400 flex items-center">
                        <i class="fas fa-seedling mr-2"></i> Growth
                    </h3>
                    <p class="mt-2">Organic expansion through community and technology</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Developer Tools -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                <span class="gradient-text">Built on SPR</span>
            </h2>
            <p class="mt-3 max-w-2xl mx-auto text-gray-400 sm:mt-4">
                Resources for developers building on the Spore network
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <a href="#" class="bg-black bg-opacity-50 hover:bg-spore-900 hover:bg-opacity-30 rounded-lg p-5 border border-spore-900 transition-all">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-spore-900 h-10 w-10 rounded-md flex items-center justify-center text-spore-400">
                        <i class="fas fa-code"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-medium text-white">Documentation</h3>
                        <p class="mt-1 text-sm text-gray-400">API references and guides</p>
                    </div>
                </div>
            </a>

            <a href="#" class="bg-black bg-opacity-50 hover:bg-spore-900 hover:bg-opacity-30 rounded-lg p-5 border border-spore-900 transition-all">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-spore-900 h-10 w-10 rounded-md flex items-center justify-center text-spore-400">
                        <i class="fab fa-github"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-medium text-white">GitHub</h3>
                        <p class="mt-1 text-sm text-gray-400">Open-source repositories</p>
                    </div>
                </div>
            </a>

            <a href="#" class="bg-black bg-opacity-50 hover:bg-spore-900 hover:bg-opacity-30 rounded-lg p-5 border border-spore-900 transition-all">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-spore-900 h-10 w-10 rounded-md flex items-center justify-center text-spore-400">
                        <i class="fas fa-plug"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-medium text-white">SDK</h3>
                        <p class="mt-1 text-sm text-gray-400">Development kits and tools</p>
                    </div>
                </div>
            </a>

            <a href="#" class="bg-black bg-opacity-50 hover:bg-spore-900 hover:bg-opacity-30 rounded-lg p-5 border border-spore-900 transition-all">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-spore-900 h-10 w-10 rounded-md flex items-center justify-center text-spore-400">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-medium text-white">Community</h3>
                        <p class="mt-1 text-sm text-gray-400">Connect with other devs</p>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Founders Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                <span class="gradient-text">The Mycelium Minds</span>
            </h2>
            <p class="mt-3 max-w-2xl mx-auto text-gray-400 sm:mt-4">
                The team behind Spores (SPR) combines blockchain expertise with biomimicry research
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            <div class="pt-6 bg-black bg-opacity-40 rounded-lg overflow-hidden border border-spore-900">
                <div class="px-6 pb-8 text-center">
                    <img class="mx-auto h-32 w-32 rounded-full border-2 border-spore-500" src="https://randomuser.me/api/portraits/women/43.jpg" alt="Dr. Jane Fungus">
                    <h3 class="mt-4 text-lg font-medium text-white">Allana Mae Ilawan</h3>
                    <p class="text-spore-400">Founder & Chief Mycologist</p>
                    <p class="mt-3 text-gray-400 text-sm">
                        PhD in Mycology, 10+ years researching fungal networks applied to distributed systems
                    </p>
                    <div class="mt-4 flex justify-center space-x-4">
                        <a href="#" class="text-gray-400 hover:text-spore-400">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-spore-400">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-6 bg-black bg-opacity-40 rounded-lg overflow-hidden border border-spore-900">
                <div class="px-6 pb-8 text-center">
                    <img class="mx-auto h-32 w-32 rounded-full border-2 border-spore-500" src="https://randomuser.me/api/portraits/men/32.jpg" alt="Alex Block">
                    <h3 class="mt-4 text-lg font-medium text-white">Grace Ann Andal</h3>
                    <p class="text-spore-400">CTO & Blockchain Architect</p>
                    <p class="mt-3 text-gray-400 text-sm">
                        Former Ethereum core developer, created 5+ blockchain protocols
                    </p>
                    <div class="mt-4 flex justify-center space-x-4">
                        <a href="#" class="text-gray-400 hover:text-spore-400">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-spore-400">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="pt-6 bg-black bg-opacity-40 rounded-lg overflow-hidden border border-spore-900">
                <div class="px-6 pb-8 text-center">
                    <img class="mx-auto h-32 w-32 rounded-full border-2 border-spore-500" src="https://randomuser.me/api/portraits/women/65.jpg" alt="Maria Sporez">
                    <h3 class="mt-4 text-lg font-medium text-white">Jasmine Fernandez</h3>
                    <p class="text-spore-400">Head of Ecosystem Growth</p>
                    <p class="mt-3 text-gray-400 text-sm">
                        Community building specialist, grew 3 crypto projects to 1M+ users
                    </p>
                    <div class="mt-4 flex justify-center space-x-4">
                        <a href="#" class="text-gray-400 hover:text-spore-400">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-spore-400">
                            <i class="fab fa-telegram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-white sm:text-4xl">
                <span class="gradient-text">Why Choose Spores</span>
            </h2>
            <p class="mt-3 max-w-2xl mx-auto text-gray-400 sm:mt-4">
                Spores (SPR) is designed with unique features that set it apart from traditional cryptocurrencies.
            </p>
        </div>

        <div class="mt-10">
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                <!-- Feature 1 -->
                <div class="feature-card pt-6 bg-black bg-opacity-40 rounded-lg overflow-hidden">
                    <div class="px-6 pb-8">
                        <div class="h-12 w-12 rounded-md bg-spore-900 flex items-center justify-center text-spore-400 mb-4">
                            <i class="fas fa-network-wired text-xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-white mb-2">Decentralized Network</h3>
                        <p class="text-gray-400">
                            SPR operates on a truly decentralized network that grows organically, much like fungal mycelium in nature.
                        </p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card pt-6 bg-black bg-opacity-40 rounded-lg overflow-hidden">
                    <div class="px-6 pb-8">
                        <div class="h-12 w-12 rounded-md bg-spore-900 flex items-center justify-center text-spore-400 mb-4">
                            <i class="fas fa-bolt text-xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-white mb-2">Lightning Fast</h3>
                        <p class="text-gray-400">
                            With our innovative spore protocol, transactions are confirmed in milliseconds at minimal cost.
                        </p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card pt-6 bg-black bg-opacity-40 rounded-lg overflow-hidden">
                    <div class="px-6 pb-8">
                        <div class="h-12 w-12 rounded-md bg-spore-900 flex items-center justify-center text-spore-400 mb-4">
                            <i class="fas fa-lock text-xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-white mb-2">Enhanced Security</h3>
                        <p class="text-gray-400">
                            Our network uses advanced cryptographic techniques inspired by natural patterns found in fungi.
                        </p>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="feature-card pt-6 bg-black bg-opacity-40 rounded-lg overflow-hidden">
                    <div class="px-6 pb-8">
                        <div class="h-12 w-12 rounded-md bg-spore-900 flex items-center justify-center text-spore-400 mb-4">
                            <i class="fas fa-leaf text-xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-white mb-2">Sustainable</h3>
                        <p class="text-gray-400">
                            Unlike traditional proof-of-work systems, SPR grows without wasting energy, making it eco-friendly.
                        </p>
                    </div>
                </div>

                <!-- Feature 5 -->
                <div class="feature-card pt-6 bg-black bg-opacity-40 rounded-lg overflow-hidden">
                    <div class="px-6 pb-8">
                        <div class="h-12 w-12 rounded-md bg-spore-900 flex items-center justify-center text-spore-400 mb-4">
                            <i class="fas fa-code-branch text-xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-white mb-2">Scalable</h3>
                        <p class="text-gray-400">
                            Our network scales like mycelium in nature - the more nodes join, the stronger the network becomes.
                        </p>
                    </div>
                </div>

                <!-- Feature 6 -->
                <div class="feature-card pt-6 bg-black bg-opacity-40 rounded-lg overflow-hidden">
                    <div class="px-6 pb-8">
                        <div class="h-12 w-12 rounded-md bg-spore-900 flex items-center justify-center text-spore-400 mb-4">
                            <i class="fas fa-hand-holding-usd text-xl"></i>
                        </div>
                        <h3 class="text-lg font-medium text-white mb-2">Rewarding</h3>
                        <p class="text-gray-400">
                            Staking SPR tokens allows you to grow your holdings organically through our innovative rewards system.
                        </p>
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
                    <span class="gradient-text">Ready to Join the Mycelium Network?</span>
                </h2>
                <p class="mt-3 max-w-2xl mx-auto text-gray-300 sm:mt-4">
                    Become part of the growing ecosystem and start your SPR journey today.
                </p>
                <div class="mt-8">
                    <a onclick="toggleModal('signupModal')" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-black bg-spore-400 hover:bg-spore-300 transition">
                        Create Your SporeHub Account
                        <i class="fas fa-arrow-right ml-2"></i>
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
        
        // Price Chart
        const priceCtx = document.getElementById('priceChart').getContext('2d');
        
        // Generate mock data for the chart
        function generateMockData(length, min, max) {
            const data = [];
            let currentValue = Math.random() * (max - min) + min;
            
            for (let i = 0; i < length; i++) {
                data.push(currentValue);
                const changePercent = (Math.random() * 2 - 1) * 0.5;
                currentValue = currentValue * (1 + changePercent / 100);
            }
            
            return data;
        }
        
        const mockPriceData = generateMockData(30, 0.35, 0.45);
        
        new Chart(priceCtx, {
            type: 'line',
            data: {
                labels: Array.from({length: 30}, (_, i) => i + 1 + 'd'),
                datasets: [{
                    data: mockPriceData,
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    borderWidth: 2,
                    tension: 0.4,
                    pointRadius: 0,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: false
                    }
                },
                scales: {
                    x: {
                        display: false,
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        display: false,
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        
        // Tokenomics Chart
        const tokenomicsCtx = document.getElementById('tokenomicsChart').getContext('2d');
        
        new Chart(tokenomicsCtx, {
            type: 'doughnut',
            data: {
                labels: ['Community Rewards', 'Development', 'Team', 'Advisors', 'Ecosystem'],
                datasets: [{
                    data: [45, 25, 15, 5, 10],
                    backgroundColor: [
                        '#15803d',
                        '#22c55e',
                        '#4ade80',
                        '#86efac',
                        '#bbf7d0'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            color: '#f5f5f5',
                            font: {
                                family: "'Roboto Mono', monospace",
                                size: 12
                            }
                        }
                    }
                },
                cutout: '65%'
            }
        });
    </script>

    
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
                    <p class="text-spore-300">Don't have an account? <a href="#" class="text-spore-400 hover:text-spore-300 font-medium">Sign up</a></p>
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
  function toggleModal(id) {
    const modal = document.getElementById(id);
    modal.classList.toggle("hidden");
  }

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('hidden');
    }
}


</script>

</body>
</html>