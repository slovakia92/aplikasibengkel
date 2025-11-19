// Load riwayat service dari backend
async function loadRiwayatService() {
  const res = await fetch('riwayat.php');
  const data = await res.json();
  const tbody = document.getElementById('table-riwayat-body');
  tbody.innerHTML = '';
  data.forEach(r => {
    tbody.innerHTML += `
      <tr class="hover:bg-blue-50">
        <td class="px-4 py-2">${r.nama_pelanggan}</td>
        <td class="px-4 py-2">${r.kendaraan}</td>
        <td class="px-4 py-2">${r.tanggal_service}</td>
        <td class="px-4 py-2">${r.jenis_service}</td>
        <td class="px-4 py-2">${r.keterangan}</td>
      </tr>
    `;
  });
}
document.addEventListener("DOMContentLoaded", () => {
  // Counter Animation
  const counters = [
    { id: "totalPelanggan", value: 120 },
    { id: "totalKendaraan", value: 85 },
    { id: "reminderTerkirim", value: 340 },
    { id: "reminderHariIni", value: 15 },
  ];

  counters.forEach(counter => {
    const element = document.getElementById(counter.id);
    if (element) {
      let start = 0;
      const increment = Math.ceil(counter.value / 100);
      const interval = setInterval(() => {
        start += increment;
        if (start >= counter.value) {
          element.textContent = counter.value;
          clearInterval(interval);
        } else {
          element.textContent = start;
        }
      }, 20);
    }
  });

  // Fade-in Animation
  const fadeInElements = document.querySelectorAll(".fade-in");
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("opacity-100", "translate-y-0");
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  fadeInElements.forEach(el => {
    el.classList.add("opacity-0", "translate-y-4", "transition", "duration-500");
    observer.observe(el);
  });
});

// Integrasi frontend dengan backend PHP
async function loadPelanggan() {
  const res = await fetch('pelanggan.php');
  const data = await res.json();
  const tbody = document.getElementById('table-pelanggan-body');
  tbody.innerHTML = '';
  data.forEach(p => {
    tbody.innerHTML += `
      <tr class="hover:bg-green-50">
        <td class="px-4 py-2">${p.nama}</td>
        <td class="px-4 py-2">${p.kendaraan}</td>
        <td class="px-4 py-2">${p.whatsapp}</td>
        <td class="px-4 py-2">${p.tanggal_service}</td>
        <td class="px-4 py-2"><span class="text-green-600 font-semibold">Aktif</span></td>
        <td class="px-4 py-2 flex space-x-2">
          <button class="text-blue-600 hover:underline" onclick="editPelanggan(${p.id})">Edit</button>
          <button class="text-red-600 hover:underline" onclick="deletePelanggan(${p.id})">Hapus</button>
        </td>
      </tr>
    `;
  });
}

function getNextReminder(tanggal) {
  const d = new Date(tanggal);
  d.setDate(d.getDate() + 30);
  return d.toISOString().slice(0, 10);
}

// Tambah pelanggan
async function tambahPelanggan(e) {
  e.preventDefault();
  const nama = document.getElementById('input-nama').value;
  const whatsapp = document.getElementById('input-wa').value;
  const kendaraan = document.getElementById('input-kendaraan').value;
  const tanggal_service = document.getElementById('input-tanggal').value;
  const pesan_custom = document.getElementById('input-pesan').value;
  await fetch('pelanggan.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ nama, whatsapp, kendaraan, tanggal_service, pesan_custom })
  });
  loadPelanggan();
  e.target.reset();
}

// Hapus pelanggan
async function deletePelanggan(id) {
  await fetch('pelanggan.php', {
    method: 'DELETE',
    body: `id=${id}`
  });
  loadPelanggan();
}

// Load log notifikasi reminder dari backend
async function loadLogNotifikasi() {
  const res = await fetch('reminder.php');
  const data = await res.json();
  const tbody = document.getElementById('table-log-notifikasi');
  tbody.innerHTML = '';
  data.forEach(r => {
    tbody.innerHTML += `
      <tr class="hover:bg-blue-50">
        <td class="px-4 py-2">${r.nama_pelanggan}</td>
        <td class="px-4 py-2">${r.kendaraan || '-'}</td>
        <td class="px-4 py-2">${r.jadwal || '-'}</td>
        <td class="px-4 py-2 ${r.status === 'Terkirim' ? 'text-green-600' : 'text-red-600'} font-semibold">${r.status}</td>
        <td class="px-4 py-2"><button class="text-blue-600 hover:underline text-xs">Kirim Ulang</button></td>
      </tr>
    `;
  });
}

// Sidebar toggle system
const sidebar = document.getElementById('sidebar');
const sidebarToggle = document.getElementById('sidebar-toggle');
const overlay = document.getElementById('sidebar-overlay');

function openSidebar() {
  sidebar.classList.remove('translate-x-[-250px]');
  sidebar.classList.add('translate-x-0');
  overlay.classList.remove('hidden');
}
function closeSidebar() {
  sidebar.classList.remove('translate-x-0');
  sidebar.classList.add('translate-x-[-250px]');
  overlay.classList.add('hidden');
}
if (sidebarToggle) sidebarToggle.onclick = openSidebar;
if (overlay) overlay.onclick = closeSidebar;

// Counter animation
function animateCounter(el, target) {
  let count = 0;
  const step = Math.ceil(target / 60);
  const interval = setInterval(() => {
    count += step;
    if (count >= target) {
      el.textContent = target;
      clearInterval(interval);
    } else {
      el.textContent = count;
    }
  }, 20);
}
document.querySelectorAll('.count-up').forEach(card => {
  animateCounter(card, parseInt(card.dataset.count));
});

// Scroll reveal animation
function revealOnScroll() {
  document.querySelectorAll('.reveal').forEach(el => {
    const rect = el.getBoundingClientRect();
    if (rect.top < window.innerHeight - 50) {
      el.classList.add('opacity-100', 'translate-y-0');
    }
  });
}
window.addEventListener('scroll', revealOnScroll);
window.addEventListener('DOMContentLoaded', revealOnScroll);

// Active menu handler & Main Content switcher
const menuMap = {
  'Dashboard': 'content-dashboard',
  'Data Pelanggan': 'content-pelanggan',
  'Riwayat Service': 'content-riwayat',
  'Jadwal Reminder': 'content-jadwal',
  'Pesan Custom WA': 'content-wa',
  'Status Pengiriman': 'content-status',
  'Import / Export': 'content-import',
  'Pengaturan Bengkel': 'content-pengaturan',
  'Bantuan': 'content-bantuan'
};
const sidebarLinks = document.querySelectorAll('.sidebar-link');
const mainSections = document.querySelectorAll('.main-section');
sidebarLinks.forEach(link => {
  link.onclick = function(e) {
    e.preventDefault();
    sidebarLinks.forEach(l => l.classList.remove('bg-blue-800', 'font-bold'));
    this.classList.add('bg-blue-800', 'font-bold');
    mainSections.forEach(sec => sec.classList.add('hidden'));
    const menuText = this.textContent.trim();
    const sectionId = menuMap[menuText];
    if (sectionId) {
      document.getElementById(sectionId).classList.remove('hidden');
    }
  };
});
// Default: show dashboard
document.getElementById('content-dashboard').classList.remove('hidden');

// Inisialisasi
window.addEventListener('DOMContentLoaded', () => {
  loadPelanggan();
  loadLogNotifikasi();
  loadRiwayatService();
  // document.getElementById('form-tambah-pelanggan').addEventListener('submit', tambahPelanggan);
  // Karakter counter untuk pesan custom
  const textarea = document.getElementById('customMessage');
  const charCount = document.getElementById('charCount');
  if (textarea && charCount) {
    textarea.addEventListener('input', function() {
      charCount.textContent = 'Karakter: ' + textarea.value.length;
    });
  }
});