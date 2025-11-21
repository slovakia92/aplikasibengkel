// Sidebar toggle
const sidebar = document.getElementById('sidebar');
const collapseBtn = document.getElementById('collapseBtn');
const mobileMenuBtn = document.getElementById('mobileMenuBtn');

collapseBtn && collapseBtn.addEventListener('click', () => {
  if (sidebar.style.width && sidebar.style.width !== '0px') {
    sidebar.style.width = '72px';
    document.querySelector('.main-area').style.marginLeft = '72px';
    // collapse labels visually
    document.querySelectorAll('.brand-text, .nav-item').forEach(el => el.style.display = 'none');
  } else {
    sidebar.style.width = '260px';
    document.querySelector('.main-area').style.marginLeft = '260px';
    document.querySelectorAll('.brand-text, .nav-item').forEach(el => el.style.display = '');
  }
});

mobileMenuBtn && mobileMenuBtn.addEventListener('click', ()=>{
  sidebar.classList.toggle('open');
});

// Close sidebar on outside click for small screens
window.addEventListener('click', (e)=>{
  if(window.innerWidth <= 900){
    if(!sidebar.contains(e.target) && !document.getElementById('mobileMenuBtn').contains(e.target)){
      sidebar.classList.remove('open');
    }
  }
});

// Table search/filter
const tableSearch = document.getElementById('tableSearch');
if(tableSearch){
  tableSearch.addEventListener('input', (e)=>{
    const q = e.target.value.trim().toLowerCase();
    const tbody = document.querySelector('.table tbody');
    if(!tbody) return;
    Array.from(tbody.rows).forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.indexOf(q) > -1 ? '' : 'none';
    });
  });
}
