<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Global - AnimeDPM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="style.css">
    <style>
        .rank-1 { background: linear-gradient(135deg, #fbbf24, #d97706); text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
        .rank-2 { background: linear-gradient(135deg, #9ca3af, #4b5563); text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
        .rank-3 { background: linear-gradient(135deg, #b45309, #78350f); text-shadow: 0 2px 4px rgba(0,0,0,0.3); }
        .rank-other { background: #1f2937; color: #9ca3af; }
    </style>
</head>
<body class="bg-gray-950 min-h-screen text-white overflow-x-hidden transition-colors duration-300">
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-yellow-600/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-600/10 rounded-full blur-3xl"></div>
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
                    <a href="top_global.php" class="text-sm font-bold text-yellow-400 border-b-2 border-yellow-500 pb-1 mr-4">Top Global</a>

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
                </div>

                <button class="md:hidden flex items-center gap-4 text-gray-300 hover:text-white" id="mobileMenuBtn">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>

            <div id="mobileMenu" class="hidden md:hidden mt-4 pt-4 border-t border-gray-800 flex-col gap-4">
                <a href="index.php" class="text-center p-2 text-gray-400 hover:text-white">Início</a>
                <a href="calendario.php" class="text-center p-2 text-gray-400 hover:text-white">Calendário Semanal</a>
                <a href="top_global.php" class="text-center p-2 text-yellow-400 font-bold bg-yellow-900/20 rounded-lg">Top Global</a>
                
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

    <section class="relative z-10 pt-12 pb-8 px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold mb-4 flex items-center justify-center gap-3">
                <i data-lucide="trophy" class="w-10 h-10 text-yellow-400"></i>
                Top <span class="text-yellow-400">Global</span>
            </h2>
            <p class="text-gray-400 text-lg">
                Os animes mais bem avaliados de todos os tempos pela comunidade.
            </p>
        </div>
    </section>

    <section class="relative z-10 px-4 pb-16">
        <div class="max-w-4xl mx-auto">
            
            <div id="loadingState" class="flex flex-col gap-4">
                </div>

            <div id="rankingGrid" class="flex flex-col gap-4 hidden">
                </div>
            
        </div>
    </section>

    <script>
        lucide.createIcons();

        // Lógica do Menu Mobile
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                mobileMenu.classList.toggle('flex');
            });
        }

        const rankingGrid = document.getElementById('rankingGrid');
        const loadingState = document.getElementById('loadingState');

        // Cria o efeito de esqueleto visual
        loadingState.innerHTML = Array(10).fill(0).map(() => `
            <div class="glass-effect rounded-2xl p-4 flex gap-4 h-40 animate-pulse">
                <div class="w-24 bg-gray-800 rounded-xl"></div>
                <div class="flex-1 py-2"><div class="h-6 bg-gray-700 rounded w-1/2 mb-4"></div><div class="h-4 bg-gray-700 rounded w-1/4"></div></div>
            </div>
        `).join('');

        async function loadTopAnimes() {
            try {
                // Vai buscar os 25 melhores animes de sempre!
                const response = await fetch('https://api.jikan.moe/v4/top/anime?limit=25');
                const data = await response.json();
                
                renderRanking(data.data);
            } catch (error) {
                rankingGrid.innerHTML = `<div class="text-center py-12 text-red-400">Erro ao carregar o ranking.</div>`;
            } finally {
                loadingState.classList.add('hidden');
                rankingGrid.classList.remove('hidden');
                lucide.createIcons();
            }
        }

        function renderRanking(animes) {
            rankingGrid.innerHTML = animes.map((anime, index) => {
                const rank = index + 1;
                const image = anime.images?.jpg?.large_image_url || 'https://via.placeholder.com/300x400';
                
                // Define a cor da medalha/posição
                let rankBadge = '';
                if (rank === 1) rankBadge = 'rank-1 text-white text-2xl w-14 h-14';
                else if (rank === 2) rankBadge = 'rank-2 text-white text-xl w-12 h-12';
                else if (rank === 3) rankBadge = 'rank-3 text-white text-xl w-12 h-12';
                else rankBadge = 'rank-other w-10 h-10 text-lg border border-gray-700';

                return `
                    <article class="glass-effect rounded-2xl overflow-hidden flex flex-col sm:flex-row gap-4 p-4 card-hover relative group">
                        
                        <div class="absolute top-0 left-0 ${rankBadge} flex items-center justify-center font-bold rounded-br-2xl z-20 shadow-lg">
                            #${rank}
                        </div>

                        <div class="relative w-full sm:w-32 h-48 sm:h-32 flex-shrink-0 mt-4 sm:mt-0 ml-0 sm:ml-6 rounded-xl overflow-hidden">
                            <img src="${image}" alt="${anime.title}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        </div>
                        
                        <div class="flex-1 flex flex-col justify-center">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-xl font-bold text-white group-hover:text-yellow-400 transition-colors line-clamp-1" title="${anime.title}">${anime.title}</h3>
                                    <p class="text-sm text-gray-400 mb-2">${anime.type} • ${anime.episodes || '?'} episódios • ${anime.aired?.string.split(' to ')[0]}</p>
                                </div>
                                
                                <div class="flex flex-col items-end hidden sm:flex">
                                    <span class="text-2xl font-black text-white flex items-center gap-1">
                                        <i data-lucide="star" class="w-6 h-6 fill-yellow-400 text-yellow-400"></i> ${anime.score}
                                    </span>
                                    <span class="text-xs text-gray-500">${anime.scored_by ? anime.scored_by.toLocaleString() : 0} votos</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-2 mb-2 sm:hidden">
                                <span class="text-lg font-bold text-white flex items-center gap-1">
                                    <i data-lucide="star" class="w-4 h-4 fill-yellow-400 text-yellow-400"></i> ${anime.score}
                                </span>
                            </div>

                            <div class="flex flex-wrap gap-2 mt-2">
                                ${anime.genres.slice(0, 3).map(g => `<span class="px-2 py-1 rounded bg-gray-800 border border-gray-700 text-xs text-gray-300">${g.name}</span>`).join('')}
                            </div>
                        </div>

                    </article>
                `;
            }).join('');
        }

        // Arranca a função assim que a página abre
        loadTopAnimes();
    </script>
</body>
</html>