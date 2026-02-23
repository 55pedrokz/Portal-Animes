<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AnimeDPM - Portal de Animes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-gray-950 min-h-screen text-white overflow-x-hidden transition-colors duration-300">
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-pink-600/20 rounded-full blur-3xl"></div>
    </div>

    <header class="relative z-50 bg-gray-900 border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                
                <a href="index.php" class="flex items-center gap-3 hover:opacity-80 transition-opacity cursor-pointer">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-pink-500 via-purple-500 to-indigo-500 flex items-center justify-center shadow-lg">
                        <i data-lucide="play-circle" class="w-6 h-6 text-white"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold gradient-text">AnimeDPM</h1>
                        <p class="text-xs text-gray-400">Portal de Animes</p>
                    </div>
                </a>
          
                <div class="hidden md:flex items-center gap-4">
                    <a href="index.php" class="text-sm font-medium text-gray-400 hover:text-white transition-colors mr-4">Início</a>
                    <a href="calendario.php" class="text-sm font-medium text-gray-400 hover:text-white transition-colors mr-4">Calendário</a>
                    <a href="top_global.php" class="text-sm font-medium text-gray-400 hover:text-white transition-colors mr-4">Top Global</a>

                    <?php if(isset($_SESSION['usuario_id'])): 
                        $fotoMenu = (!empty($_SESSION['usuario_foto']) && file_exists($_SESSION['usuario_foto'])) 
                            ? $_SESSION['usuario_foto'] 
                            : 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['usuario_nome']) . '&background=random';
                    ?>
                        <span class="text-sm text-gray-300">Olá, <span class="text-purple-400 font-semibold"><?php echo $_SESSION['usuario_nome']; ?></span></span>
                        
                        <a href="perfil.php" class="block w-10 h-10 rounded-full overflow-hidden border-2 border-transparent hover:border-purple-500 transition-all" title="O Meu Perfil">
                            <img src="<?php echo $fotoMenu; ?>" alt="Perfil" class="w-full h-full object-cover">
                        </a>

                        <a href="logout.php" class="px-4 py-2 rounded-xl bg-gray-800 text-sm hover:bg-red-500/20 hover:text-red-400 transition-colors">Sair</a>
                    <?php else: ?>
                        <a href="login.php" class="px-6 py-2 rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 text-sm font-medium hover:opacity-90 transition-opacity">Entrar / Registar</a>
                    <?php endif; ?>

                    <button id="themeToggle" class="p-2 ml-2 rounded-full bg-gray-800 hover:bg-gray-700 transition-colors flex items-center justify-center border border-gray-700" title="Mudar Tema">
                        <div id="iconSun"><i data-lucide="sun" class="w-5 h-5 text-yellow-400"></i></div>
                        <div id="iconMoon" class="hidden"><i data-lucide="moon" class="w-5 h-5 text-purple-600"></i></div>
                    </button>
                </div>

                <button class="md:hidden flex items-center gap-4 text-gray-300 hover:text-white" id="mobileMenuBtn">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>

            <div id="mobileMenu" class="hidden md:hidden mt-4 pt-4 border-t border-gray-800 flex-col gap-4">
                <a href="index.php" class="text-center p-2 text-gray-400 hover:text-white">Início</a>
                <a href="calendario.php" class="text-center p-2 text-gray-400 hover:text-white">Calendário Semanal</a>
                <a href="top_global.php" class="text-center p-2 text-gray-400 hover:text-white">Top Global</a>

                <?php if(isset($_SESSION['usuario_id'])): 
                    $fotoMenuMobile = (!empty($_SESSION['usuario_foto']) && file_exists($_SESSION['usuario_foto'])) 
                        ? $_SESSION['usuario_foto'] 
                        : 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['usuario_nome']) . '&background=random';
                ?>
                    <div class="flex items-center justify-center gap-3 mb-2 mt-2 border-t border-gray-800 pt-4">
                        <img src="<?php echo $fotoMenuMobile; ?>" alt="Perfil" class="w-10 h-10 rounded-full object-cover border border-gray-700">
                        <span class="text-sm text-gray-300">Olá, <span class="text-purple-400 font-semibold"><?php echo $_SESSION['usuario_nome']; ?></span></span>
                    </div>
                    
                    <a href="perfil.php" class="flex items-center justify-center gap-2 p-3 rounded-lg bg-gray-800 text-gray-300 hover:text-purple-400 transition-colors">
                        <i data-lucide="user" class="w-5 h-5"></i> O Meu Perfil
                    </a>

                    <a href="logout.php" class="px-4 py-3 text-center rounded-xl bg-gray-800 text-sm hover:bg-red-500/20 hover:text-red-400 transition-colors">Sair</a>
                <?php else: ?>
                    <a href="login.php" class="px-6 py-3 mt-4 text-center rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 text-sm font-medium hover:opacity-90 transition-opacity flex-1">Entrar / Registar</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <section class="relative z-10 pt-16 pb-12 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="gradient-text text-5xl md:text-7xl font-extrabold mb-4">
                Descubra o seu próximo<br>
                <span class="gradient-text">anime favorito</span>
            </h2>
            <p class="text-gray-400 text-lg mb-8 max-w-2xl mx-auto">
                Explore uma grande coleção de animes, desde os clássicos até às últimas novidades que estão bombando.
            </p>
            
            <div class="relative max-w-2xl mx-auto">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
                    <input type="text" id="searchInput" placeholder="Pesquisar anime..." class="w-full pl-12 pr-4 py-4 rounded-2xl bg-gray-900/80 border border-gray-700 text-white placeholder-gray-500 focus:outline-none focus:border-purple-500 search-glow transition-all">
                    <button id="searchBtn" class="absolute right-2 top-1/2 -translate-y-1/2 px-6 py-2 rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 text-sm font-medium hover:opacity-90 transition-opacity">Pesquisar</button>
                </div>
            </div>

            <div class="flex flex-wrap justify-center gap-2 mt-6">
                <button class="filter-btn px-4 py-2 rounded-full bg-gray-800/80 text-sm text-gray-300 hover:bg-purple-600/20 hover:text-purple-300 transition-all border border-gray-700" data-genre="action">Ação</button>
                <button class="filter-btn px-4 py-2 rounded-full bg-gray-800/80 text-sm text-gray-300 hover:bg-purple-600/20 hover:text-purple-300 transition-all border border-gray-700" data-genre="romance">Romance</button>
                <button class="filter-btn px-4 py-2 rounded-full bg-gray-800/80 text-sm text-gray-300 hover:bg-purple-600/20 hover:text-purple-300 transition-all border border-gray-700" data-genre="fantasy">Fantasia</button>
                <button class="filter-btn px-4 py-2 rounded-full bg-gray-800/80 text-sm text-gray-300 hover:bg-purple-600/20 hover:text-purple-300 transition-all border border-gray-700" data-genre="horror">Terror</button>
                
                <?php if(isset($_SESSION['usuario_id'])): ?>
                <button id="btnMeusFavoritos" class="px-4 py-2 rounded-full bg-red-500/20 text-sm text-red-400 hover:bg-red-500/30 transition-all border border-red-500/30 flex items-center gap-2">
                    <i data-lucide="heart" class="w-4 h-4 fill-red-400"></i> Os Meus Favoritos
                </button>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="relative z-10 px-4 mb-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center justify-between glass-effect rounded-xl p-4">
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        <span class="text-sm text-gray-300">API: <span class="text-green-400 font-medium">Jikan API</span></span>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-400">Total carregado:</span>
                    <span id="totalCount" class="text-lg font-bold gradient-text">0</span>
                </div>
            </div>
        </div>
    </section>

    <section class="relative z-10 px-4 pb-16">
        <div class="max-w-7xl mx-auto">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold flex items-center gap-2">
                    <i data-lucide="flame" class="w-5 h-5 text-orange-500"></i>
                    <span id="sectionTitle">Animes Populares</span>
                </h3>
                <div class="flex items-center gap-2">
                    <button id="gridView" class="p-2 rounded-lg bg-purple-600/20 text-purple-400"><i data-lucide="grid-3x3" class="w-5 h-5"></i></button>
                    <button id="listView" class="p-2 rounded-lg bg-gray-800 text-gray-400 hover:text-purple-400 transition-colors"><i data-lucide="list" class="w-5 h-5"></i></button>
                </div>
            </div>

            <div id="loadingState" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"></div>
            <div id="animeGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 hidden"></div>
            
            <div id="emptyState" class="hidden text-center py-16">
                <div class="w-24 h-24 mx-auto mb-4 rounded-full bg-gray-800 flex items-center justify-center">
                    <i data-lucide="search-x" class="w-12 h-12 text-gray-600"></i>
                </div>
                <h4 class="text-xl font-semibold text-gray-300 mb-2">Nenhum anime encontrado.</h4>
                <p class="text-gray-500">Tenta pesquisar de outra forma.</p>
            </div>

            <div id="pagination" class="flex items-center justify-center gap-2 mt-12 hidden">
                <button id="prevPage" class="px-4 py-2 rounded-lg bg-gray-800 text-gray-300 hover:bg-gray-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"><i data-lucide="chevron-left" class="w-5 h-5"></i></button>
                <span id="pageInfo" class="px-4 py-2 text-gray-400">Página 1</span>
                <button id="nextPage" class="px-4 py-2 rounded-lg bg-gray-800 text-gray-300 hover:bg-gray-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"><i data-lucide="chevron-right" class="w-5 h-5"></i></button>
            </div>
        </div>
    </section>

    <div id="animeModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" id="modalOverlay"></div>
        <div class="relative z-10 flex items-center justify-center min-h-screen p-4">
            <div class="glass-effect rounded-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto" id="modalContent"></div>
        </div>
    </div>

    <script src="script.js?v=6"></script>
</body>
</html>