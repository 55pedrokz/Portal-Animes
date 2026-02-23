const API_CONFIG = {
    baseURL: 'https://api.jikan.moe/v4',
    delayBetweenRequests: 1000, 
    maxRetries: 3
};

const state = {
    animes: [],
    currentPage: 1,
    totalPages: 1,
    currentQuery: '',
    currentGenre: '',
    isLoading: false,
    viewMode: 'grid',
    userFavorites: [],
    userRatings: {} // Guarda as notas (estrelas) de cada anime
};

const elements = {
    searchInput: document.getElementById('searchInput'),
    searchBtn: document.getElementById('searchBtn'),
    animeGrid: document.getElementById('animeGrid'),
    loadingState: document.getElementById('loadingState'),
    emptyState: document.getElementById('emptyState'),
    totalCount: document.getElementById('totalCount'),
    sectionTitle: document.getElementById('sectionTitle'),
    pagination: document.getElementById('pagination'),
    prevPage: document.getElementById('prevPage'),
    nextPage: document.getElementById('nextPage'),
    pageInfo: document.getElementById('pageInfo'),
    gridView: document.getElementById('gridView'),
    listView: document.getElementById('listView'),
    modal: document.getElementById('animeModal'),
    modalOverlay: document.getElementById('modalOverlay'),
    modalContent: document.getElementById('modalContent'),
    filterBtns: document.querySelectorAll('.filter-btn'),
    btnFavoritos: document.getElementById('btnMeusFavoritos'),
    mobileMenuBtn: document.getElementById('mobileMenuBtn'),
    mobileMenu: document.getElementById('mobileMenu')
};

async function fetchAPI(endpoint, retries = API_CONFIG.maxRetries) {
    try {
        const response = await fetch(`${API_CONFIG.baseURL}${endpoint}`);
        
        if (response.status === 429) {
            if (retries > 0) {
                await delay(API_CONFIG.delayBetweenRequests);
                return fetchAPI(endpoint, retries - 1);
            }
            throw new Error('Rate limit excedido. Tenta novamente mais tarde.');
        }
        
        if (!response.ok) {
            throw new Error(`Erro HTTP: ${response.status}`);
        }
        
        return await response.json();
    } catch (error) {
        if (retries > 0) {
            await delay(API_CONFIG.delayBetweenRequests);
            return fetchAPI(endpoint, retries - 1);
        }
        throw error;
    }
}

function delay(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

async function getTopAnimes(page = 1) {
    const data = await fetchAPI(`/top/anime?page=${page}&limit=24`);
    return { animes: data.data, pagination: data.pagination };
}

async function searchAnimes(query, page = 1) {
    const encodedQuery = encodeURIComponent(query);
    const data = await fetchAPI(`/anime?q=${encodedQuery}&page=${page}&limit=24&sfw=true`);
    return { animes: data.data, pagination: data.pagination };
}

async function getAnimeDetails(id) {
    const data = await fetchAPI(`/anime/${id}/full`);
    return data.data;
}

function createSkeletonCards(count = 8) {
    return Array(count).fill(0).map(() => `
        <div class="glass-effect rounded-2xl overflow-hidden">
            <div class="aspect-[3/4] skeleton"></div>
            <div class="p-4 space-y-3">
                <div class="h-4 skeleton rounded w-3/4"></div>
                <div class="h-3 skeleton rounded w-1/2"></div>
                <div class="flex gap-2">
                    <div class="h-6 w-16 skeleton rounded-full"></div>
                    <div class="h-6 w-16 skeleton rounded-full"></div>
                </div>
            </div>
        </div>
    `).join('');
}

function extractAnimeData(anime) {
    return {
        id: anime.mal_id,
        title: anime.title || 'Título não disponível',
        titleJapanese: anime.title_japanese || '',
        image: anime.images?.jpg?.large_image_url || anime.images?.jpg?.image_url || 'https://via.placeholder.com/300x400?text=No+Image',
        synopsis: anime.synopsis || 'Sinopse não disponível.',
        score: anime.score || 'N/A',
        episodes: anime.episodes || '?',
        status: anime.status || 'Desconhecido',
        aired: anime.aired?.string || 'Data desconhecida',
        genres: anime.genres || [],
        studios: anime.studios || [],
        rating: anime.rating || 'N/A',
        rank: anime.rank || null,
        popularity: anime.popularity || null,
        members: anime.members || 0,
        type: anime.type || 'TV',
        duration: anime.duration || 'Desconhecido'
    };
}

async function toggleFavorite(event, animeId, title, image) {
    event.stopPropagation();
    
    try {
        const res = await fetch('api_favoritos.php?acao=toggle', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: animeId, title: title, image: image })
        });
        
        const data = await res.json();
        if(data.erro) {
            alert('Faz login para adicionar aos favoritos!');
            window.location.href = 'login.php';
            return;
        }

        const icon = document.querySelector(`.heart-icon-${animeId}`);
        if (data.status === 'adicionado') {
            state.userFavorites.push(animeId);
            state.userRatings[animeId] = 0; // Inicia sem nota
            icon.classList.add('fill-red-500', 'text-red-500');
            icon.classList.remove('text-white');
        } else {
            state.userFavorites = state.userFavorites.filter(id => id !== animeId);
            delete state.userRatings[animeId]; // Remove a nota se remover dos favoritos
            icon.classList.remove('fill-red-500', 'text-red-500');
            icon.classList.add('text-white');
            
            // Força a re-renderização para esconder a nota se estivermos na grelha
            const btn = document.getElementById(`rating-badge-${animeId}`);
            if(btn) btn.remove();
        }
    } catch (err) {
        console.error("Erro ao favoritar", err);
    }
}

// NOVA FUNÇÃO: Dar nota ao anime
window.setAnimeRating = async function(animeId, rating) {
    try {
        const res = await fetch('api_favoritos.php?acao=rate', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: animeId, rating: rating })
        });
        const data = await res.json();
        
        if(data.status === 'sucesso') {
            state.userRatings[animeId] = rating;
            
            // Atualiza as estrelas visualmente no modal
            const container = document.getElementById(`stars-container-${animeId}`);
            if(container) {
                let starsHtml = '';
                for(let i=1; i<=5; i++) {
                    const isFilled = i <= rating;
                    starsHtml += `<i data-lucide="star" class="w-8 h-8 cursor-pointer transition-transform hover:scale-110 ${isFilled ? 'fill-yellow-400 text-yellow-400' : 'text-gray-500 hover:text-yellow-400'}" onclick="setAnimeRating(${animeId}, ${i})"></i>`;
                }
                container.innerHTML = starsHtml;
                lucide.createIcons();
            }
            
            // Re-renderiza a lista para atualizar a nota nos cards
            renderAnimes(state.animes);
        }
    } catch (err) {
        console.error("Erro ao dar nota", err);
    }
}

function createAnimeCard(anime) {
    const data = extractAnimeData(anime);
    const isFav = state.userFavorites.includes(data.id);
    const heartClass = isFav ? 'fill-red-500 text-red-500' : 'text-white';
    const safeTitle = data.title.replace(/'/g, "\\'").replace(/"/g, '&quot;'); 
    
    // Mostra a nota pessoal no Card se for favorito e tiver nota
    const myRating = state.userRatings[data.id] || 0;
    const myRatingBadge = (isFav && myRating > 0) ? `
        <div id="rating-badge-${data.id}" class="absolute top-12 left-3 z-20">
            <span class="bg-black/70 text-yellow-400 px-2 py-1 rounded text-xs font-bold flex items-center gap-1 backdrop-blur-sm border border-yellow-500/30">
                <i data-lucide="star" class="w-3 h-3 fill-yellow-400"></i> A minha nota: ${myRating}
            </span>
        </div>
    ` : '';

    return `
        <article class="glass-effect rounded-2xl overflow-hidden card-hover cursor-pointer fade-in group" onclick="openAnimeModal(${data.id})">
            <div class="relative aspect-[3/4] overflow-hidden">
                <img src="${data.image}" alt="${data.title}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" loading="lazy" onerror="this.src='https://via.placeholder.com/300x400?text=No+Image'">
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent opacity-60"></div>
                
                <button onclick="toggleFavorite(event, ${data.id}, '${safeTitle}', '${data.image}')" class="absolute top-3 left-3 w-8 h-8 bg-black/60 rounded-full flex items-center justify-center backdrop-blur-sm hover:bg-black transition-colors z-20">
                    <i data-lucide="heart" class="w-4 h-4 ${heartClass} heart-icon-${data.id} transition-all"></i>
                </button>

                ${myRatingBadge}

                <div class="absolute top-3 right-3">
                    <span class="score-badge px-3 py-1 rounded-full text-sm font-bold text-gray-900 flex items-center gap-1">
                        <i data-lucide="star" class="w-4 h-4"></i> ${data.score}
                    </span>
                </div>
                <div class="absolute bottom-3 left-3 right-3">
                    <span class="text-xs text-gray-300 bg-black/50 px-2 py-1 rounded backdrop-blur-sm">
                        ${data.type} • ${data.episodes} eps
                    </span>
                </div>
            </div>
            <div class="p-4">
                <h4 class="font-semibold text-white line-clamp-2 mb-2 group-hover:text-purple-400 transition-colors">${data.title}</h4>
                <div class="flex flex-wrap gap-1 mb-3">
                    ${data.genres.slice(0, 3).map(g => `<span class="genre-tag px-2 py-1 rounded-full text-xs text-purple-300 border border-purple-500/30">${g.name}</span>`).join('')}
                </div>
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span class="flex items-center gap-1"><i data-lucide="calendar" class="w-3 h-3"></i> ${data.aired.split(' to ')[0]}</span>
                    <span class="flex items-center gap-1"><i data-lucide="users" class="w-3 h-3"></i> ${formatNumber(data.members)}</span>
                </div>
            </div>
        </article>
    `;
}

function formatNumber(num) {
    if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M';
    if (num >= 1000) return (num / 1000).toFixed(1) + 'K';
    return num.toString();
}

function renderAnimes(animes) {
    if (animes.length === 0) {
        elements.animeGrid.classList.add('hidden');
        elements.emptyState.classList.remove('hidden');
        return;
    }
    
    elements.emptyState.classList.add('hidden');
    elements.animeGrid.classList.remove('hidden');
    elements.animeGrid.innerHTML = animes.map(createAnimeCard).join('');
    lucide.createIcons();
    elements.totalCount.textContent = animes.length;
}

function setLoading(loading) {
    state.isLoading = loading;
    if (loading) {
        elements.loadingState.classList.remove('hidden');
        elements.animeGrid.classList.add('hidden');
        elements.emptyState.classList.add('hidden');
        elements.loadingState.innerHTML = createSkeletonCards(12);
    } else {
        elements.loadingState.classList.add('hidden');
    }
}

function updatePagination(pagination) {
    if(!pagination) {
        elements.pagination.classList.add('hidden');
        return;
    }
    state.totalPages = pagination.last_visible_page || 1;
    elements.pageInfo.textContent = `Página ${state.currentPage} de ${state.totalPages}`;
    elements.prevPage.disabled = state.currentPage <= 1;
    elements.nextPage.disabled = state.currentPage >= state.totalPages;
    elements.pagination.classList.remove('hidden');
}

async function openAnimeModal(animeId) {
    elements.modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    elements.modalContent.innerHTML = `<div class="p-8 text-center"><div class="w-16 h-16 mx-auto mb-4 rounded-full border-4 border-purple-600 border-t-transparent animate-spin"></div><p class="text-gray-400">A carregar os detalhes...</p></div>`;
    
    try {
        const anime = await getAnimeDetails(animeId);
        const data = extractAnimeData(anime);
        const searchQuery = encodeURIComponent(data.title + " anime");
        const youtubeLink = `https://www.youtube.com/results?search_query=${searchQuery}`;

        // Lógica para mostrar as estrelas no modal se o anime estiver nos favoritos
        let ratingHtml = '';
        if (state.userFavorites.includes(data.id)) {
            const currentRating = state.userRatings[data.id] || 0;
            let starsHtml = '';
            for(let i=1; i<=5; i++) {
                const isFilled = i <= currentRating;
                starsHtml += `<i data-lucide="star" class="w-8 h-8 cursor-pointer transition-transform hover:scale-110 ${isFilled ? 'fill-yellow-400 text-yellow-400' : 'text-gray-500 hover:text-yellow-400'}" onclick="setAnimeRating(${data.id}, ${i})"></i>`;
            }
            ratingHtml = `
                <div class="mt-6 p-4 bg-gray-900/50 rounded-xl border border-gray-700/50 flex flex-col items-center sm:items-start">
                    <h3 class="text-sm font-semibold text-gray-300 mb-3 flex items-center gap-2">
                        <i data-lucide="star" class="w-4 h-4 text-yellow-400"></i> Avalia este anime (Favorito)
                    </h3>
                    <div class="flex gap-2" id="stars-container-${data.id}">
                        ${starsHtml}
                    </div>
                </div>
            `;
        }

        elements.modalContent.innerHTML = `
            <div class="relative">
                <div class="aspect-video bg-gray-900 relative group overflow-hidden">
                    <img src="${data.image}" alt="${data.title}" class="w-full h-full object-cover opacity-40 group-hover:opacity-20 transition-opacity blur-sm scale-110">
                    <a href="${youtubeLink}" target="_blank" class="absolute inset-0 flex flex-col items-center justify-center hover:scale-105 transition-transform cursor-pointer">
                        <div class="w-16 h-16 bg-red-600 rounded-full flex items-center justify-center mb-3 shadow-[0_0_30px_rgba(220,38,38,0.6)]">
                            <i data-lucide="play" class="w-8 h-8 text-white fill-white translate-x-0.5"></i>
                        </div>
                        <span class="text-white font-medium bg-black/50 px-4 py-2 rounded-full backdrop-blur-md border border-gray-700">Procurar vídeos no YouTube</span>
                    </a>
                </div>
                <button onclick="closeAnimeModal()" class="absolute top-4 right-4 w-10 h-10 rounded-full bg-black/50 backdrop-blur-sm flex items-center justify-center hover:bg-black/70 transition-colors z-50">
                    <i data-lucide="x" class="w-5 h-5 text-white"></i>
                </button>
            </div>
            <div class="p-6 md:p-8">
                <div class="flex flex-col md:flex-row gap-6">
                    <div class="md:w-1/3 flex-shrink-0">
                        <img src="${data.image}" alt="${data.title}" class="w-full rounded-xl shadow-2xl">
                        ${ratingHtml}
                    </div>
                    <div class="md:w-2/3">
                        <h2 class="text-2xl md:text-3xl font-bold mb-2">${data.title}</h2>
                        ${data.titleJapanese ? `<p class="text-gray-400 text-sm mb-4">${data.titleJapanese}</p>` : ''}
                        <div class="flex flex-wrap gap-3 mb-4">
                            <span class="score-badge px-3 py-1 rounded-full text-sm font-bold text-gray-900 flex items-center gap-1"><i data-lucide="star" class="w-4 h-4"></i> ${data.score}</span>
                            <span class="px-3 py-1 rounded-full text-sm bg-gray-800 text-gray-300">${data.type}</span>
                            <span class="px-3 py-1 rounded-full text-sm bg-gray-800 text-gray-300">${data.episodes} episódios</span>
                            <span class="px-3 py-1 rounded-full text-sm bg-gray-800 text-gray-300">${data.status}</span>
                        </div>
                        <div class="flex flex-wrap gap-2 mb-6">
                            ${data.genres.map(g => `<span class="genre-tag px-3 py-1 rounded-full text-sm text-purple-300 border border-purple-500/30">${g.name}</span>`).join('')}
                        </div>
                        <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                            <div><span class="text-gray-500">Estúdio</span><p class="text-white">${data.studios.map(s => s.name).join(', ') || 'Desconhecido'}</p></div>
                            <div><span class="text-gray-500">Exibição</span><p class="text-white">${data.aired}</p></div>
                            <div><span class="text-gray-500">Duração</span><p class="text-white">${data.duration}</p></div>
                            <div><span class="text-gray-500">Classificação</span><p class="text-white">${data.rating}</p></div>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-2 flex items-center gap-2"><i data-lucide="book-open" class="w-4 h-4 text-purple-400"></i> Sinopse</h3>
                            <p class="text-gray-400 leading-relaxed text-sm md:text-base">${data.synopsis}</p>
                        </div>
                    </div>
                </div>
            </div>
        `;
        lucide.createIcons();
    } catch (error) {
        elements.modalContent.innerHTML = `<div class="p-8 text-center"><i data-lucide="alert-circle" class="w-16 h-16 text-red-500 mx-auto mb-4"></i><h3 class="text-xl font-semibold text-gray-300 mb-2">Erro ao carregar</h3><button onclick="closeAnimeModal()" class="mt-4 px-6 py-2 rounded-lg bg-purple-600 text-white">Fechar</button></div>`;
        lucide.createIcons();
    }
}

function closeAnimeModal() {
    elements.modal.classList.add('hidden');
    document.body.style.overflow = '';
}

async function performSearch() {
    const query = elements.searchInput.value.trim();
    if (!query) { await loadTopAnimes(); return; }
    state.currentQuery = query;
    state.currentPage = 1;
    elements.sectionTitle.textContent = `Resultados para "${query}"`;
    setLoading(true);
    try {
        const result = await searchAnimes(query, state.currentPage);
        state.animes = result.animes;
        renderAnimes(state.animes);
        updatePagination(result.pagination);
    } catch (error) {
        elements.loadingState.innerHTML = `<div class="col-span-full text-center py-12"><i data-lucide="alert-triangle" class="w-16 h-16 text-red-500 mx-auto mb-4"></i><h3 class="text-xl font-semibold text-gray-300">Erro na busca</h3></div>`;
        lucide.createIcons();
    } finally { setLoading(false); }
}

async function loadTopAnimes() {
    state.currentQuery = '';
    state.currentPage = 1;
    elements.searchInput.value = '';
    elements.sectionTitle.textContent = 'Animes Populares';
    setLoading(true);
    try {
        const result = await getTopAnimes(state.currentPage);
        state.animes = result.animes;
        renderAnimes(state.animes);
        updatePagination(result.pagination);
    } catch (error) {
        elements.loadingState.innerHTML = `<div class="col-span-full text-center py-12"><i data-lucide="wifi-off" class="w-16 h-16 text-red-500 mx-auto mb-4"></i><h3 class="text-xl font-semibold text-gray-300">Erro de ligação</h3></div>`;
        lucide.createIcons();
    } finally { setLoading(false); }
}

async function changePage(direction) {
    const newPage = state.currentPage + direction;
    if (newPage < 1 || newPage > state.totalPages) return;
    state.currentPage = newPage;
    setLoading(true);
    try {
        let result = state.currentQuery ? await searchAnimes(state.currentQuery, state.currentPage) : await getTopAnimes(state.currentPage);
        state.animes = result.animes;
        renderAnimes(state.animes);
        updatePagination(result.pagination);
        elements.animeGrid.scrollIntoView({ behavior: 'smooth', block: 'start' });
    } catch (error) {} finally { setLoading(false); }
}

async function loadUserFavorites() {
    elements.sectionTitle.textContent = 'Os Meus Favoritos';
    setLoading(true);
    try {
        const res = await fetch('api_favoritos.php?acao=meus_favoritos');
        const data = await res.json();
        if(data.erro) return;
        state.animes = data;
        renderAnimes(state.animes);
        updatePagination(null); 
    } catch (error) {} finally { setLoading(false); }
}

async function init() {
    const themeToggle = document.getElementById('themeToggle');
    const iconSun = document.getElementById('iconSun');
    const iconMoon = document.getElementById('iconMoon');

    function applyTheme(isLight) {
        if (isLight) {
            document.body.classList.add('light-mode');
            if (iconSun) iconSun.classList.add('hidden');
            if (iconMoon) iconMoon.classList.remove('hidden');
        } else {
            document.body.classList.remove('light-mode');
            if (iconSun) iconSun.classList.remove('hidden');
            if (iconMoon) iconMoon.classList.add('hidden');
        }
    }

    if (localStorage.getItem('theme') === 'light') applyTheme(true);

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const isLight = !document.body.classList.contains('light-mode');
            localStorage.setItem('theme', isLight ? 'light' : 'dark');
            applyTheme(isLight);
        });
    }

    if (elements.mobileMenuBtn && elements.mobileMenu) {
        elements.mobileMenuBtn.addEventListener('click', () => {
            elements.mobileMenu.classList.toggle('hidden');
            elements.mobileMenu.classList.toggle('flex');
        });
    }

    try {
        // Busca IDs e Notas na inicialização
        const res = await fetch('api_favoritos.php?acao=listar_ids');
        const data = await res.json();
        if (!data.erro) {
            state.userFavorites = data.map(item => item.id);
            data.forEach(item => {
                state.userRatings[item.id] = item.rating;
            });
        }
    } catch(e) {}

    elements.searchBtn.addEventListener('click', performSearch);
    elements.searchInput.addEventListener('keypress', (e) => { if (e.key === 'Enter') performSearch(); });
    elements.prevPage.addEventListener('click', () => changePage(-1));
    elements.nextPage.addEventListener('click', () => changePage(1));
    elements.modalOverlay.addEventListener('click', closeAnimeModal);
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeAnimeModal(); });
    
    elements.filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            elements.searchInput.value = btn.dataset.genre;
            performSearch();
        });
    });

    if(elements.btnFavoritos) elements.btnFavoritos.addEventListener('click', loadUserFavorites);
    
    elements.gridView.addEventListener('click', () => {
        state.viewMode = 'grid';
        elements.gridView.classList.add('bg-purple-600/20', 'text-purple-400');
        elements.gridView.classList.remove('bg-gray-800', 'text-gray-400');
        elements.listView.classList.remove('bg-purple-600/20', 'text-purple-400');
        elements.listView.classList.add('bg-gray-800', 'text-gray-400');
        elements.animeGrid.classList.remove('grid-cols-1');
        elements.animeGrid.classList.add('sm:grid-cols-2', 'lg:grid-cols-3', 'xl:grid-cols-4');
    });
    
    elements.listView.addEventListener('click', () => {
        state.viewMode = 'list';
        elements.listView.classList.add('bg-purple-600/20', 'text-purple-400');
        elements.listView.classList.remove('bg-gray-800', 'text-gray-400');
        elements.gridView.classList.remove('bg-purple-600/20', 'text-purple-400');
        elements.gridView.classList.add('bg-gray-800', 'text-gray-400');
        elements.animeGrid.classList.remove('sm:grid-cols-2', 'lg:grid-cols-3', 'xl:grid-cols-4');
        elements.animeGrid.classList.add('grid-cols-1');
    });
    
    loadTopAnimes();
    lucide.createIcons();
}

document.addEventListener('DOMContentLoaded', init);