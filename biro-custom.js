/* ===================================
   BIRÔ - Custom JavaScript
   Consolidated JS from all pages
   =================================== */

/* ===================================
   Filter System - Team & Events Pages
   =================================== */
class BiroFilterSystem {
    constructor() {
        this.searchInput = document.getElementById('search-input');
        this.cards = document.querySelectorAll('.researcher-card, .event-card, .publication-card, .dataset-card');
        this.resultsCounter = document.getElementById('results-counter');
        this.emptyState = document.getElementById('empty-state');
        this.contentContainer = document.getElementById('team-grid') || document.getElementById('events-list');
        this.activeFiltersRow = document.getElementById('active-filters-row');
        this.activeFiltersContainer = document.getElementById('active-filters-container');
        this.clearAllFiltersBtn = document.getElementById('clear-all-filters');
        
        this.filterDropdowns = document.querySelectorAll('.filter-dropdown');
        this.filterCheckboxes = document.querySelectorAll('.filter-checkbox');
        this.tabButtons = document.querySelectorAll('.tab-button');
        
        this.activeFilters = {};
        this.activeTab = 'todos';
        
        this.init();
    }
    
    init() {
        if (!this.searchInput) return;
        
        this.setupDropdowns();
        this.setupCheckboxes();
        this.setupSearch();
        this.setupClearButton();
        this.setupTabs();
    }
    
    setupDropdowns() {
        this.filterDropdowns.forEach(dropdown => {
            const btn = dropdown.querySelector('.filter-dropdown-btn');
            const menu = dropdown.querySelector('.filter-dropdown-menu');
            
            if (!btn || !menu) return;
            
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                
                this.filterDropdowns.forEach(otherDropdown => {
                    if (otherDropdown !== dropdown) {
                        otherDropdown.querySelector('.filter-dropdown-menu')?.classList.add('hidden');
                    }
                });
                
                menu.classList.toggle('hidden');
            });
        });
        
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.filter-dropdown')) {
                document.querySelectorAll('.filter-dropdown-menu').forEach(menu => {
                    menu.classList.add('hidden');
                });
            }
        });
    }
    
    setupCheckboxes() {
        this.filterCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                const filterType = checkbox.dataset.filterType;
                const filterValue = checkbox.dataset.filterValue;
                const filterLabel = checkbox.dataset.filterLabel;
                
                if (!this.activeFilters[filterType]) {
                    this.activeFilters[filterType] = [];
                }
                
                if (checkbox.checked) {
                    if (!this.activeFilters[filterType].includes(filterValue)) {
                        this.activeFilters[filterType].push(filterValue);
                        this.addFilterBadge(filterType, filterValue, filterLabel);
                    }
                } else {
                    this.activeFilters[filterType] = this.activeFilters[filterType].filter(f => f !== filterValue);
                    this.removeFilterBadge(filterType, filterValue);
                }
                
                this.updateActiveFiltersDisplay();
                this.applyFilters();
            });
        });
    }
    
    setupSearch() {
        if (this.searchInput) {
            this.searchInput.addEventListener('input', () => this.applyFilters());
        }
    }
    
    setupClearButton() {
        if (this.clearAllFiltersBtn) {
            this.clearAllFiltersBtn.addEventListener('click', () => {
                this.activeFilters = {};
                
                this.filterCheckboxes.forEach(checkbox => {
                    checkbox.checked = false;
                });
                
                if (this.activeFiltersContainer) {
                    this.activeFiltersContainer.innerHTML = '';
                }
                
                this.updateActiveFiltersDisplay();
                this.applyFilters();
            });
        }
    }
    
    setupTabs() {
        this.tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                this.tabButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                
                this.activeTab = button.dataset.tab;
                this.applyFilters();
            });
        });
    }
    
    addFilterBadge(filterType, filterValue, filterLabel) {
        if (!this.activeFiltersContainer) return;
        
        const badge = document.createElement('div');
        badge.className = 'filter-badge';
        badge.dataset.filterType = filterType;
        badge.dataset.filterValue = filterValue;
        badge.innerHTML = `
            <span>${filterLabel}</span>
            <button type="button" aria-label="Remover filtro ${filterLabel}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        `;
        
        badge.querySelector('button').addEventListener('click', () => {
            this.removeFilter(filterType, filterValue);
        });
        
        this.activeFiltersContainer.appendChild(badge);
    }
    
    removeFilterBadge(filterType, filterValue) {
        if (!this.activeFiltersContainer) return;
        
        const badge = this.activeFiltersContainer.querySelector(
            `[data-filter-type="${filterType}"][data-filter-value="${filterValue}"]`
        );
        if (badge) {
            badge.remove();
        }
    }
    
    removeFilter(filterType, filterValue) {
        if (this.activeFilters[filterType]) {
            this.activeFilters[filterType] = this.activeFilters[filterType].filter(f => f !== filterValue);
        }
        
        const checkbox = document.querySelector(
            `.filter-checkbox[data-filter-type="${filterType}"][data-filter-value="${filterValue}"]`
        );
        if (checkbox) {
            checkbox.checked = false;
        }
        
        this.removeFilterBadge(filterType, filterValue);
        this.updateActiveFiltersDisplay();
        this.applyFilters();
    }
    
    updateActiveFiltersDisplay() {
        if (!this.activeFiltersRow) return;
        
        const hasFilters = Object.values(this.activeFilters).some(arr => arr.length > 0);
        
        if (hasFilters) {
            this.activeFiltersRow.classList.remove('hidden');
        } else {
            this.activeFiltersRow.classList.add('hidden');
        }
    }
    
    applyFilters() {
        const searchTerm = this.searchInput ? this.searchInput.value.toLowerCase() : '';
        let visibleCount = 0;
        
        this.cards.forEach(card => {
            let matches = true;
            
            // Search term
            if (searchTerm) {
                const searchableContent = [
                    card.dataset.name,
                    card.dataset.title,
                    card.dataset.expertise,
                    card.dataset.area,
                    card.dataset.projects,
                    card.dataset.type,
                    card.dataset.role
                ].filter(Boolean).join(' ').toLowerCase();
                
                matches = matches && searchableContent.includes(searchTerm);
            }
            
            // Filter checkboxes (OR logic within type, AND logic between types)
            Object.keys(this.activeFilters).forEach(filterType => {
                if (this.activeFilters[filterType].length > 0) {
                    const cardValue = card.dataset[filterType]?.toLowerCase() || '';
                    const matchesThisType = this.activeFilters[filterType].some(
                        filter => cardValue.includes(filter)
                    );
                    matches = matches && matchesThisType;
                }
            });
            
            // Tab filter (for events)
            if (this.activeTab && card.dataset.status) {
                if (this.activeTab === 'proximos') {
                    matches = matches && card.dataset.status === 'proximo';
                } else if (this.activeTab === 'passados') {
                    matches = matches && card.dataset.status === 'passado';
                }
            }
            
            // Show/hide card
            if (matches) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });
        
        // Update counter
        this.updateCounter(visibleCount);
        
        // Show/hide empty state
        this.updateEmptyState(visibleCount);
    }
    
    updateCounter(count) {
        if (!this.resultsCounter) return;
        
        const cardType = this.cards[0]?.classList.contains('researcher-card') ? 'pesquisador' :
                        this.cards[0]?.classList.contains('event-card') ? 'evento' : 'resultado';
        
        const plural = count !== 1 ? (cardType === 'pesquisador' ? 'es' : 's') : '';
        this.resultsCounter.textContent = `${count} ${cardType}${plural}`;
    }
    
    updateEmptyState(count) {
        if (!this.emptyState || !this.contentContainer) return;
        
        if (count === 0) {
            this.emptyState.classList.remove('hidden');
            this.contentContainer.classList.add('hidden');
        } else {
            this.emptyState.classList.add('hidden');
            this.contentContainer.classList.remove('hidden');
        }
    }
}

/* ===================================
   Countdown Timer - Event Pages
   =================================== */
class BiroCountdown {
    constructor(targetDate, elementIds) {
        this.targetDate = new Date(targetDate).getTime();
        this.elements = {
            days: document.getElementById(elementIds.days),
            hours: document.getElementById(elementIds.hours),
            minutes: document.getElementById(elementIds.minutes),
            seconds: document.getElementById(elementIds.seconds)
        };
        
        if (this.elements.days) {
            this.start();
        }
    }
    
    start() {
        this.update();
        this.interval = setInterval(() => this.update(), 1000);
    }
    
    update() {
        const now = new Date().getTime();
        const distance = this.targetDate - now;
        
        if (distance < 0) {
            this.stop();
            return;
        }
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        if (this.elements.days) this.elements.days.textContent = days.toString().padStart(2, '0');
        if (this.elements.hours) this.elements.hours.textContent = hours.toString().padStart(2, '0');
        if (this.elements.minutes) this.elements.minutes.textContent = minutes.toString().padStart(2, '0');
        if (this.elements.seconds) this.elements.seconds.textContent = seconds.toString().padStart(2, '0');
    }
    
    stop() {
        if (this.interval) {
            clearInterval(this.interval);
        }
    }
}

/* ===================================
   Form Handler - Registration Forms
   =================================== */
class BiroFormHandler {
    constructor(formId, options = {}) {
        this.form = document.getElementById(formId);
        this.options = {
            successMessage: 'Formulário enviado com sucesso!',
            errorMessage: 'Erro ao enviar formulário. Tente novamente.',
            resetOnSuccess: true,
            ...options
        };
        
        if (this.form) {
            this.init();
        }
    }
    
    init() {
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
    }
    
    async handleSubmit(e) {
        e.preventDefault();
        
        const formData = new FormData(this.form);
        const data = Object.fromEntries(formData);
        
        try {
            // Here you would typically send data to your backend
            console.log('Form submitted:', data);
            
            // Simulate API call
            await new Promise(resolve => setTimeout(resolve, 500));
            
            this.showSuccess();
            
            if (this.options.resetOnSuccess) {
                this.form.reset();
            }
            
            if (this.options.onSuccess) {
                this.options.onSuccess(data);
            }
        } catch (error) {
            this.showError();
            
            if (this.options.onError) {
                this.options.onError(error);
            }
        }
    }
    
    showSuccess() {
        alert(this.options.successMessage);
    }
    
    showError() {
        alert(this.options.errorMessage);
    }
}

/* ===================================
   Smooth Scroll - Navigation
   =================================== */
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

/* ===================================
   Add to Calendar - Event Pages
   =================================== */
function addToCalendar(eventData) {
    // Generate .ics file content
    const icsContent = `BEGIN:VCALENDAR
VERSION:2.0
PRODID:-//Birô de Inovação//Event//PT
BEGIN:VEVENT
UID:${Date.now()}@biro.imd.ufrn.br
DTSTAMP:${formatICSDate(new Date())}
DTSTART:${formatICSDate(new Date(eventData.startDate))}
DTEND:${formatICSDate(new Date(eventData.endDate))}
SUMMARY:${eventData.title}
DESCRIPTION:${eventData.description}
LOCATION:${eventData.location}
URL:${window.location.href}
END:VEVENT
END:VCALENDAR`;
    
    // Create download link
    const blob = new Blob([icsContent], { type: 'text/calendar;charset=utf-8' });
    const link = document.createElement('a');
    link.href = window.URL.createObjectURL(blob);
    link.setAttribute('download', 'evento-biro.ics');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function formatICSDate(date) {
    return date.toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z';
}

/* ===================================
   Initialize on DOM Ready
   =================================== */
document.addEventListener('DOMContentLoaded', function() {
    // Initialize filter system if elements exist
    if (document.querySelector('.researcher-card, .event-card')) {
        new BiroFilterSystem();
    }
    
    // Initialize countdown if elements exist
    if (document.getElementById('days')) {
        // Example: new BiroCountdown('2025-12-05T08:00:00', { days: 'days', hours: 'hours', minutes: 'minutes', seconds: 'seconds' });
    }
    
    // Initialize form handlers if forms exist
    if (document.getElementById('registration-form')) {
        new BiroFormHandler('registration-form', {
            successMessage: 'Inscrição realizada com sucesso! Você receberá um e-mail de confirmação em breve.',
            onSuccess: (data) => {
                console.log('Registration successful:', data);
            }
        });
    }
    
    // Initialize smooth scroll
    initSmoothScroll();
    
    // Add to calendar button handler
    const addToCalendarBtn = document.getElementById('add-to-calendar');
    if (addToCalendarBtn) {
        addToCalendarBtn.addEventListener('click', (e) => {
            e.preventDefault();
            alert('Funcionalidade de exportar para Google Calendar/iCal será implementada.');
            // Example usage:
            // addToCalendar({
            //     title: 'Workshop QGIS',
            //     description: 'Workshop prático de QGIS',
            //     location: 'IMD/UFRN',
            //     startDate: '2025-12-05T08:00:00',
            //     endDate: '2025-12-05T17:00:00'
            // });
        });
    }
});

/* ===================================
   Export for module usage (optional)
   =================================== */
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        BiroFilterSystem,
        BiroCountdown,
        BiroFormHandler,
        addToCalendar
    };
}