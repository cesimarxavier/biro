/**
 * Motor de Filtragem Modular para CPTs (Eventos, Equipa, Iniciativas)
 * Intercepta atributos data-* nos cards e atualiza o DOM em tempo real.
 */
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('search-input');
    const cards = document.querySelectorAll('[class*="-card"]'); // Captura project-card, event-card, researcher-card
    const resultsCounter = document.getElementById('results-counter');
    const emptyState = document.getElementById('empty-state-js');
    const gridContainer = document.querySelector('[id*="-grid"]') || document.getElementById('events-list');

    // Botões de aba simples (ex: Iniciativas, Eventos Status)
    const filterButtons = document.querySelectorAll('.filter-button, .tab-button');
    
    // Checkboxes complexos (ex: Equipa, Tipos de Evento)
    const filterCheckboxes = document.querySelectorAll('.filter-checkbox');
    const activeFiltersContainer = document.getElementById('active-filters-container');
    const activeFiltersRow = document.getElementById('active-filters-row');
    const clearAllBtn = document.getElementById('clear-all-filters');

    let activeState = { search: '', tab: 'all', checkboxes: {} };

    // Inicializa mapeamento de categorias de checkbox
    filterCheckboxes.forEach(cb => {
        const type = cb.dataset.filterType;
        if (!activeState.checkboxes[type]) activeState.checkboxes[type] = [];
    });

    const applyFilters = () => {
        let visibleCount = 0;

        cards.forEach(card => {
            const data = card.dataset;
            let matchSearch = true;
            let matchTab = true;
            let matchCheckboxes = true;

            // Busca por texto (Valida atributos dataset ou innerText)
            if (activeState.search) {
                const term = activeState.search.toLowerCase();
                const content = (card.innerText + ' ' + Object.values(data).join(' ')).toLowerCase();
                matchSearch = content.includes(term);
            }

            // Tabs simples (data-filter ou data-tab)
            if (activeState.tab !== 'all' && activeState.tab !== 'todos') {
                const targetVal = activeState.tab;
                matchTab = Object.values(data).some(val => typeof val === 'string' && val.includes(targetVal));
            }

            // Checkboxes (Filtro composto)
            for (const [key, values] of Object.entries(activeState.checkboxes)) {
                if (values.length > 0) {
                    const cardValue = data[key] || '';
                    if (!values.some(v => cardValue.includes(v))) {
                        matchCheckboxes = false;
                        break;
                    }
                }
            }

            if (matchSearch && matchTab && matchCheckboxes) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        if (resultsCounter) resultsCounter.textContent = `${visibleCount} resultado${visibleCount !== 1 ? 's' : ''}`;
        
        if (emptyState && gridContainer) {
            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
                gridContainer.classList.add('hidden');
            } else {
                emptyState.classList.add('hidden');
                gridContainer.classList.remove('hidden');
            }
        }
    };

    // Listeners
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            activeState.search = e.target.value;
            applyFilters();
        });
    }

    filterButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            filterButtons.forEach(b => b.classList.remove('active'));
            e.target.classList.add('active');
            activeState.tab = e.target.dataset.filter || e.target.dataset.tab;
            applyFilters();
        });
    });

    filterCheckboxes.forEach(cb => {
        cb.addEventListener('change', (e) => {
            const type = e.target.dataset.filterType;
            const val = e.target.dataset.filterValue;
            
            if (e.target.checked) {
                activeState.checkboxes[type].push(val);
            } else {
                activeState.checkboxes[type] = activeState.checkboxes[type].filter(v => v !== val);
            }
            
            updateBadges();
            applyFilters();
        });
    });

    if (clearAllBtn) {
        clearAllBtn.addEventListener('click', () => {
            filterCheckboxes.forEach(cb => cb.checked = false);
            for (const key in activeState.checkboxes) activeState.checkboxes[key] = [];
            updateBadges();
            applyFilters();
        });
    }

    const updateBadges = () => {
        if (!activeFiltersRow || !activeFiltersContainer) return;
        
        activeFiltersContainer.innerHTML = '';
        let hasFilters = false;

        for (const [type, values] of Object.entries(activeState.checkboxes)) {
            values.forEach(val => {
                hasFilters = true;
                const checkbox = document.querySelector(`.filter-checkbox[data-filter-value="${val}"]`);
                const label = checkbox ? checkbox.dataset.filterLabel : val;
                
                const badge = document.createElement('div');
                badge.className = 'filter-badge inline-flex items-center gap-2 px-3 py-1 bg-primary text-white text-xs rounded-full';
                badge.innerHTML = `<span>${label}</span><button class="remove-filter ml-1">&times;</button>`;
                
                badge.querySelector('button').addEventListener('click', () => {
                    if (checkbox) checkbox.click();
                });
                
                activeFiltersContainer.appendChild(badge);
            });
        }

        activeFiltersRow.classList.toggle('hidden', !hasFilters);
    };
});