<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendário Semanal - AnimeDPM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-gray-950 min-h-screen text-white overflow-x-hidden transition-colors duration-300">
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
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
                    <a href="calendario.php" class="text-sm font-bold text-purple-400 border-b-2 border-purple-500 pb-1 mr-4">Calendário</a>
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
                </div>

                <button class="md:hidden flex items-center gap-4 text-gray-300 hover:text-white" id="mobileMenuBtn">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
            </div>

            <div id="mobileMenu" class="hidden md:hidden mt-4 pt-4 border-t border-gray-800 flex-col gap-4">
                <a href="index.php" class="text-center p-2 text-gray-400 hover:text-white">Início</a>
                <a href="calendario.php" class="text-center p-2 text-purple-400 font-bold bg-purple-900/20 rounded-lg">Calendário Semanal</a>
                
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
        <div class="max-w-7xl mx-auto text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold mb-4">
                Calendário <span class="gradient-text">Semanal</span>
            </h2>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto">
                Descobre quais animes estão a sair novos episódios hoje.
            </p>
        </div>
    </section>

    <section class="relative z-10 px-4 mb-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-wrap justify-center gap-2 bg-gray-900/50 p-2 rounded-2xl border border-gray-800 backdrop-blur-md" id="dayFilters">
                <button data-day="monday" class="day-btn flex-1 min-w-[100px] py-3 px-4 rounded-xl text-sm font-medium text-gray-400 hover:bg-gray-800 hover:text-white transition-all">Segunda</button>
                <button data-day="tuesday" class="day-btn flex-1 min-w-[100px] py-3 px-4 rounded-xl text-sm font-medium text-gray-400 hover:bg-gray-800 hover:text-white transition-all">Terça</button>
                <button data-day="wednesday" class="day-btn flex-1 min-w-[100px] py-3 px-4 rounded-xl text-sm font-medium text-gray-400 hover:bg-gray-800 hover:text-white transition-all">Quarta</button>
                <button data-day="thursday" class="day-btn flex-1 min-w-[100px] py-3 px-4 rounded-xl text-sm font-medium text-gray-400 hover:bg-gray-800 hover:text-white transition-all">Quinta</button>
                <button data-day="friday" class="day-btn flex-1 min-w-[100px] py-3 px-4 rounded-xl text-sm font-medium text-gray-400 hover:bg-gray-800 hover:text-white transition-all">Sexta</button>
                <button data-day="saturday" class="day-btn flex-1 min-w-[100px] py-3 px-4 rounded-xl text-sm font-medium text-gray-400 hover:bg-gray-800 hover:text-white transition-all">Sábado</button>
                <button data-day="sunday" class="day-btn flex-1 min-w-[100px] py-3 px-4 rounded-xl text-sm font-medium text-gray-400 hover:bg-gray-800 hover:text-white transition-all">Domingo</button>
            </div>
        </div>
    </section>

    <section class="relative z-10 px-4 pb-16">
        <div class="max-w-7xl mx-auto">
            <div id="loadingState" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                </div>
            
            <div id="calendarGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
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

        // Lógica do Calendário (Jikan API)
        const daysMap = {
            0: 'sunday', 1: 'monday', 2: 'tuesday', 3: 'wednesday', 
            4: 'thursday', 5: 'friday', 6: 'saturday'
        };
        
        // Descobre que dia é hoje
        const today = new Date().getDay();
        const currentDayStr = daysMap[today];

        const dayBtns = document.querySelectorAll('.day-btn');
        const calendarGrid = document.getElementById('calendarGrid');
        const loadingState = document.getElementById('loadingState');

        // Cria efeito de esqueleto enquanto carrega
        loadingState.innerHTML = Array(8).fill(0).map(() => `
            <div class="glass-effect rounded-2xl overflow-hidden h-[300px] animate-pulse">
                <div class="h-3/4 bg-gray-800"></div>
                <div class="p-4"><div class="h-4 bg-gray-700 rounded w-3/4 mb-2"></div><div class="h-3 bg-gray-700 rounded w-1/2"></div></div>
            </div>
        `).join('');

        async function fetchSchedule(day) {
            // Atualiza botões
            dayBtns.forEach(btn => {
                if(btn.dataset.day === day) {
                    btn.classList.add('bg-purple-600', 'text-white', 'shadow-lg', 'shadow-purple-500/30');
                    btn.classList.remove('text-gray-400', 'hover:bg-gray-800');
                } else {
                    btn.classList.remove('bg-purple-600', 'text-white', 'shadow-lg', 'shadow-purple-500/30');
                    btn.classList.add('text-gray-400', 'hover:bg-gray-800');
                }
            });

            calendarGrid.classList.add('hidden');
            loadingState.classList.remove('hidden');

            try {
                const response = await fetch(`https://api.jikan.moe/v4/schedules?filter=${day}&limit=24`);
                const data = await response.json();
                
                if(data.data && data.data.length > 0) {
                    renderSchedule(data.data);
                } else {
                    calendarGrid.innerHTML = `<div class="col-span-full text-center py-12 text-gray-400">Nenhum anime encontrado para este dia.</div>`;
                }
            } catch (error) {
                calendarGrid.innerHTML = `<div class="col-span-full text-center py-12 text-red-400">Erro ao carregar o calendário. Tenta novamente.</div>`;
            } finally {
                loadingState.classList.add('hidden');
                calendarGrid.classList.remove('hidden');
                lucide.createIcons();
            }
        }

        function renderSchedule(animes) {
            calendarGrid.innerHTML = animes.map(anime => {
                const image = anime.images?.jpg?.large_image_url || 'https://via.placeholder.com/300x400?text=No+Image';
                const time = anime.broadcast?.string || 'Horário Desconhecido';
                
                return `
                    <article class="glass-effect rounded-2xl overflow-hidden card-hover group relative">
                        <div class="aspect-square overflow-hidden relative">
                            <img src="${image}" alt="${anime.title}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent opacity-80"></div>
                            
                            <div class="absolute top-3 right-3">
                                <span class="bg-purple-600 text-white px-3 py-1 rounded-full text-xs font-bold shadow-lg flex items-center gap-1">
                                    <i data-lucide="clock" class="w-3 h-3"></i> ${time.split(' ')[0]} </span>
                            </div>
                        </div>
                        <div class="p-4 border-t border-gray-800">
                            <h4 class="font-bold text-white line-clamp-1 mb-1" title="${anime.title}">${anime.title}</h4>
                            <p class="text-xs text-gray-400 line-clamp-2">${anime.studios && anime.studios[0] ? anime.studios[0].name : 'Estúdio Desconhecido'}</p>
                        </div>
                        <a href="index.php" class="absolute inset-0 z-10" title="Ver no Início"></a>
                    </article>
                `;
            }).join('');
        }

        // Adiciona evento de clique a todos os dias
        dayBtns.forEach(btn => {
            btn.addEventListener('click', (e) => fetchSchedule(e.target.dataset.day));
        });

        // Inicia carregando o dia de hoje
        fetchSchedule(currentDayStr);
    </script>
</body>
</html>