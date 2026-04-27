// ── Destination search & filter ──
const searchInput = document.getElementById('search');
const cards = document.querySelectorAll('.dest-card');
const filterTabs = document.querySelectorAll('.filter-tab');

function filterCards() {
  const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
  const activeTab = document.querySelector('.filter-tab.active');
  const category = activeTab ? activeTab.dataset.filter : 'all';

  let visibleCount = 0;
  cards.forEach(card => {
    const name = (card.dataset.name || '').toLowerCase();
    const cat  = (card.dataset.category || '').toLowerCase();
    const matchSearch = !query || name.includes(query);
    const matchCat    = category === 'all' || cat === category;
    const show = matchSearch && matchCat;
    card.style.display = show ? '' : 'none';
    if (show) visibleCount++;
  });

  const empty = document.getElementById('no-results');
  if (empty) empty.style.display = visibleCount === 0 ? 'block' : 'none';
}

if (searchInput) {
  searchInput.addEventListener('input', filterCards);
}

filterTabs.forEach(tab => {
  tab.addEventListener('click', () => {
    filterTabs.forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    filterCards();
  });
});
