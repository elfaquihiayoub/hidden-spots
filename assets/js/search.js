// Live search functionality
const searchInput = document.getElementById('searchInput');
const placesGrid = document.getElementById('placesGrid');
const filterTabs = document.querySelectorAll('.filter-tab');

let currentCategory = 'all';
let searchTimeout;

// Search input handler
if (searchInput) {
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            performSearch(this.value, currentCategory);
        }, 300);
    });
}

// Filter tabs handler
filterTabs.forEach(tab => {
    tab.addEventListener('click', function() {
        filterTabs.forEach(t => t.classList.remove('active'));
        this.classList.add('active');

        currentCategory = this.dataset.category;

        if (searchInput) {
            performSearch(searchInput.value, currentCategory);
        }
    });
});

// Perform search via API
function performSearch(keyword, categoryId) {
    let url = '../../actions/search_api.php?keyword=' + encodeURIComponent(keyword);

    if (categoryId && categoryId !== 'all') {
        url += '&category_id=' + encodeURIComponent(categoryId);
    }

    fetch(url)
        .then(response => response.json())
        .then(response => {
            if (response.success) {
                displayResults(response.data);
            } else {
                console.error('Search failed:', response.error);
            }
        })
        .catch(error => {
            console.error('Search error:', error);
        });
}

// Display search results
function displayResults(places) {
    if (!placesGrid) return;

    if (places.length === 0) {
        placesGrid.innerHTML = '<div class="empty-state col-span-full flex flex-col items-center gap-4 rounded-2xl border border-dashed border-stone-300 bg-white px-6 py-14 text-center text-stone-500"><p>No places found.</p></div>';
        return;
    }

    placesGrid.innerHTML = places.map(place => `
        <div class="place-card group flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm transition hover:shadow-lg" data-category="${escapeHtml(place.category_id)}">
            <a href="details.php?id=${escapeHtml(place.id)}" class="place-card-image-link block overflow-hidden">
                <img src="${place.image ? '../../' + escapeHtml(place.image) : '../../assets/images/placeholder.jpg'}"
                     alt="${escapeHtml(place.name)}"
                     class="place-card-img h-52 w-full object-cover transition duration-300 group-hover:scale-105">
            </a>
            <div class="place-card-body flex grow flex-col gap-2 p-5">
                <span class="card-category inline-flex w-fit items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">${escapeHtml(place.category_name || '')}</span>
                <h3 class="place-card-title font-display text-lg font-semibold text-stone-900 hover:text-emerald-700">
                    <a href="details.php?id=${escapeHtml(place.id)}">${escapeHtml(place.name)}</a>
                </h3>
                <div class="place-card-info flex items-center gap-1.5 text-sm text-stone-500">
                    <span class="location-dot text-xs text-emerald-600">&#9679;</span>
                    <span class="location-text">${escapeHtml(place.location_name || 'Unknown')}</span>
                    <span style="margin-left:auto;">&#9733; ${place.avg_rating && place.avg_rating > 0 ? Number(place.avg_rating).toFixed(1) : '\u2014'}</span>
                </div>
            </div>
        </div>
    `).join('');

    // Trigger reveal transitions for dynamic cards
    document.querySelectorAll('#placesGrid .place-card').forEach(el => {
        el.classList.add('reveal-item');
        // Instantly trigger observation or delay transition slightly for cascading effect
        setTimeout(() => {
            el.classList.add('revealed');
        }, 50);
    });
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    if (text == null || text === '') return '';
    const str = String(text);
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return str.replace(/[&<>"']/g, m => map[m]);
}
