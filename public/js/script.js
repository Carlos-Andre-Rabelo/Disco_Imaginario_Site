// --- Função para criar notificações Toast Flutuantes ---
const showToast = (message, type = 'success') => {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 400);
    }, 4000);
};

// Formatação amigável dos tipos de mídia
const formatTypeName = (rawType) => {
    const map = {
        'cd': 'CD',
        'vinil_7': 'Vinil 7"',
        'vinil_10': 'Vinil 10"',
        'vinil_12': 'Vinil 12"',
        'k7': 'Fita K7'
    };
    const key = (rawType || '').toLowerCase().trim();
    if (map[key]) return map[key];
    return key.charAt(0).toUpperCase() + key.slice(1).replace('_', ' ');
};

document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('album-modal');
    const modalClose = modal ? modal.querySelector('.modal-close') : null;
    const albumGrid = document.getElementById('album-grid');
    const body = document.body;
    const searchBar = document.getElementById('search-bar') || document.getElementById('searchInput');
    const userRole = body.dataset.userRole || 'guest';

    // Dispara busca programática a partir de links de artista/gênero
    const triggerSearch = (term) => {
        closeModal();
        if (searchBar) {
            searchBar.value = term;
            searchBar.dispatchEvent(new Event('input', { bubbles: true }));
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    };

    // Função para abrir o modal de detalhes do álbum
    const openModal = (card) => {
        if (!modal) return;

        // 1. Preenchimento de dados de cabeçalho e metadados
        const tituloEl = document.getElementById('modal-titulo');
        const anoEl = document.getElementById('modal-ano');
        const gravadoraEl = document.getElementById('modal-gravadora');
        const duracaoEl = document.getElementById('modal-duracao');
        const capaEl = document.getElementById('modal-capa');

        if (tituloEl) tituloEl.textContent = card.dataset.titulo || 'Sem Título';
        if (anoEl) anoEl.textContent = card.dataset.ano || 'N/A';
        if (gravadoraEl) gravadoraEl.textContent = card.dataset.gravadora || 'Independente';
        if (duracaoEl) duracaoEl.textContent = card.dataset.duracao || 'N/A';
        if (capaEl) {
            capaEl.src = card.dataset.capa || '';
            capaEl.alt = `Capa do álbum ${card.dataset.titulo || ''}`;
        }

        // 2. Aplicação do efeito de fundo desfocado (Backdrop Blur)
        const modalContent = modal.querySelector('.modal-content');
        if (modalContent && card.dataset.capa) {
            modalContent.style.setProperty('--modal-bg-image', `url('${card.dataset.capa}')`);
        }

        // 3. Links clicáveis de artista(s)
        const modalArtista = document.getElementById('modal-artista');
        if (modalArtista) {
            const artistas = (card.dataset.artista || 'Artista Desconhecido').split(',').map(a => a.trim()).filter(a => a);
            modalArtista.innerHTML = artistas.map(art => `<a href="#" class="modal-search-link" data-search-term="${art}">${art}</a>`).join(', ');
        }

        // 4. Links clicáveis de gênero(s)
        const generoDisplay = document.getElementById('modal-genero-display');
        if (generoDisplay) {
            const generos = (card.dataset.genero || '').split(',').map(g => g.trim()).filter(g => g);
            if (generos.length > 0) {
                generoDisplay.innerHTML = '<strong>Gênero:</strong> ' + generos.map(gen => `<a href="#" class="modal-search-link" data-search-term="${gen}">${gen}</a>`).join(', ');
                generoDisplay.style.display = 'inline-block';
            } else {
                generoDisplay.style.display = 'none';
            }
        }

        // 5. Geração minuciosa da lista de formatos disponíveis
        const formatosList = document.getElementById('modal-formatos');
        if (formatosList) {
            formatosList.innerHTML = '';
            let formatos = [];
            try {
                formatos = JSON.parse(card.dataset.formatos || '[]');
            } catch (e) {
                console.error('Erro ao ler formatos do álbum:', e);
                formatos = [];
            }

            if (formatos.length === 0) {
                const li = document.createElement('li');
                li.style.justifyContent = 'center';
                li.style.color = 'var(--cor-texto-secundario)';
                li.textContent = 'Nenhum formato cadastrado para este álbum.';
                formatosList.appendChild(li);
            } else {
                formatos.forEach(formato => {
                    const li = document.createElement('li');
                    const preco = parseFloat(formato.price || formato.preco || 0);
                    const precoFormatado = preco.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                    const estoque = parseInt(formato.stock_quantity || formato.quantidade_estoque || 0, 10);
                    const isOutOfStock = estoque <= 0;
                    const formatoTipo = (formato.type || formato.tipo || '').toLowerCase();
                    const tipoLabel = formatTypeName(formatoTipo);

                    let actionHtml = '';
                    if (userRole === 'guest') {
                        actionHtml = `<a href="/login" class="btn-add-cart-login">Login para Comprar</a>`;
                    } else if (userRole === 'client') {
                        if (isOutOfStock) {
                            actionHtml = `<span class="out-of-stock" style="color: #ff5252; font-weight: 600; font-size: 0.9rem;">Esgotado</span>`;
                        } else {
                            actionHtml = `
                                <div class="formato-acao-cliente">
                                    <div class="quantity-control">
                                        <button type="button" class="quantity-btn quantity-minus" aria-label="Diminuir quantidade">-</button>
                                        <input type="number" class="quantidade-input" value="1" min="1" max="${estoque}" readonly>
                                        <button type="button" class="quantity-btn quantity-plus" aria-label="Aumentar quantidade">+</button>
                                    </div>
                                    <button type="button" class="btn-add-cart-icon" data-album-id="${card.dataset.id}" data-formato-tipo="${formatoTipo}" title="Adicionar ao carrinho">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                                    </button>
                                </div>
                            `;
                        }
                    } else if (userRole === 'admin') {
                        actionHtml = `<span style="color: var(--cor-texto-secundario); font-size: 0.9rem;">${estoque > 0 ? `${estoque} em estoque` : 'Sem estoque'}</span>`;
                    }

                    li.innerHTML = `
                        <div class="formato-info">
                            <span class="formato-tipo">${tipoLabel}</span>
                            <span class="formato-preco">${precoFormatado}</span>
                        </div>
                        ${actionHtml}
                    `;
                    formatosList.appendChild(li);
                });
            }
        }

        // 6. Transição suave de abertura do modal
        modal.style.display = 'flex';
        requestAnimationFrame(() => {
            modal.style.opacity = '1';
            if (modalContent) modalContent.style.transform = 'scale(1)';
            body.classList.add('modal-open');
        });
    };

    // Função para fechar o modal
    const closeModal = () => {
        if (!modal) return;
        modal.style.opacity = '0';
        const modalContent = modal.querySelector('.modal-content');
        if (modalContent) modalContent.style.transform = 'scale(0.9)';
        body.classList.remove('modal-open');
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
    };

    // Event listener para abrir modal ao clicar no card
    if (albumGrid) {
        albumGrid.addEventListener('click', function(e) {
            const card = e.target.closest('.album-card');
            if (card && !e.target.closest('.card-actions') && !e.target.closest('.edit-link')) {
                openModal(card);
            }
        });
    }

    // Fechar modal no 'X' ou clicando no overlay externo
    if (modalClose) {
        modalClose.addEventListener('click', closeModal);
    }
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });
    }

    // Fechar modal ao pressionar ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal && modal.style.display === 'flex') {
            closeModal();
        }
    });

    // Interações dentro do modal
    if (modal) {
        // Clicar em link de busca dentro do modal
        modal.addEventListener('click', function(e) {
            const searchLink = e.target.closest('.modal-search-link');
            if (searchLink) {
                e.preventDefault();
                const searchTerm = searchLink.dataset.searchTerm;
                triggerSearch(searchTerm);
            }
        });

        // Controles de quantidade (+/-)
        modal.addEventListener('click', function(e) {
            const minusBtn = e.target.closest('.quantity-minus');
            const plusBtn = e.target.closest('.quantity-plus');
            if (!minusBtn && !plusBtn) return;

            const controlDiv = e.target.closest('.quantity-control');
            const input = controlDiv ? controlDiv.querySelector('.quantidade-input') : null;
            if (!input) return;

            let val = parseInt(input.value, 10) || 1;
            const min = parseInt(input.min, 10) || 1;
            const max = parseInt(input.max, 10) || 99;

            if (minusBtn && val > min) {
                input.value = val - 1;
            }
            if (plusBtn && val < max) {
                input.value = val + 1;
            }
        });

        // Adicionar ao Carrinho via AJAX
        modal.addEventListener('click', async function(e) {
            const addButton = e.target.closest('.btn-add-cart-icon');
            if (!addButton || addButton.disabled) return;

            const albumId = addButton.dataset.albumId;
            const formatoTipo = addButton.dataset.formatoTipo;
            const parentLi = addButton.closest('li');
            const qtyInput = parentLi ? parentLi.querySelector('.quantidade-input') : null;
            const quantity = qtyInput ? parseInt(qtyInput.value, 10) : 1;

            const formData = new FormData();
            formData.append('album_id', albumId);
            formData.append('format_type', formatoTipo);
            formData.append('quantity', quantity);

            try {
                addButton.disabled = true;
                const response = await fetch('/carrinho/adicionar', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.status === 'success') {
                    showToast(data.message || 'Item adicionado ao carrinho!', 'success');
                    const badge = document.getElementById('cartBadge');
                    if (badge && data.cartCount !== undefined) {
                        badge.textContent = data.cartCount;
                    }
                } else {
                    showToast(data.message || 'Erro ao adicionar item.', 'error');
                }
            } catch (err) {
                console.error('Erro na requisição:', err);
                showToast('Erro de comunicação com o servidor.', 'error');
            } finally {
                addButton.disabled = false;
            }
        });
    }

    // Busca Instantânea em Tempo Real no Catálogo
    if (searchBar && albumGrid) {
        searchBar.addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase().trim();
            const cards = albumGrid.querySelectorAll('.album-card');

            cards.forEach(card => {
                const title = (card.dataset.titulo || '').toLowerCase();
                const artist = (card.dataset.artista || '').toLowerCase();
                const genre = (card.dataset.genero || '').toLowerCase();

                if (title.includes(term) || artist.includes(term) || genre.includes(term)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }

    // Redirecionamento móvel para Administradores
    if (userRole === 'admin' && window.innerWidth < 768 && albumGrid) {
        const albumCards = albumGrid.querySelectorAll('.album-card');
        albumCards.forEach(card => {
            card.addEventListener('click', function(e) {
                if (e.target.tagName.toLowerCase() === 'a') return;
                const albumId = this.dataset.id;
                if (albumId) {
                    window.location.href = `/admin/albuns/editar/${albumId}`;
                }
            });
        });
    }
});