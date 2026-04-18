// ===== PRODUITS DATA =====
const PRODUITS = [
  { id: 1, nom: "Robe Élégante", cat: "mode", prix: 15000, desc: "Robe longue en tissu premium, parfaite pour les grandes occasions.", emoji: "👗" },
  { id: 2, nom: "Sac à Main", cat: "mode", prix: 8500, desc: "Sac à main en cuir synthétique, élégant et résistant.", emoji: "👜" },
  { id: 3, nom: "Chaussures Talon", cat: "mode", prix: 12000, desc: "Escarpins tendance disponibles en plusieurs couleurs.", emoji: "👠" },
  { id: 4, nom: "Smartphone Pro", cat: "tech", prix: 85000, desc: "Téléphone dernière génération, caméra 108MP, batterie 5000mAh.", emoji: "📱" },
  { id: 5, nom: "Casque Bluetooth", cat: "tech", prix: 22000, desc: "Casque sans fil avec réduction de bruit active, 30h d'autonomie.", emoji: "🎧" },
  { id: 6, nom: "Montre Connectée", cat: "tech", prix: 35000, desc: "Smartwatch avec suivi santé, GPS et écran AMOLED.", emoji: "⌚" },
  { id: 7, nom: "Lampe Déco LED", cat: "maison", prix: 7500, desc: "Lampe de chevet moderne avec 16 couleurs personnalisables.", emoji: "💡" },
  { id: 8, nom: "Coussin Luxe", cat: "maison", prix: 4500, desc: "Coussin décoratif en velours, très doux et élégant.", emoji: "🛋️" },
  { id: 9, nom: "Parfum Femme", cat: "beaute", prix: 18000, desc: "Eau de parfum floral, longue tenue 24h, flacon 100ml.", emoji: "🌸" },
  { id: 10, nom: "Crème Visage", cat: "beaute", prix: 6500, desc: "Crème hydratante naturelle, éclat et protection UV.", emoji: "🧴" },
  { id: 11, nom: "T-Shirt Homme", cat: "mode", prix: 5000, desc: "T-shirt en coton 100%, coupe moderne, plusieurs coloris.", emoji: "👕" },
  { id: 12, nom: "Écouteurs TWS", cat: "tech", prix: 14000, desc: "Écouteurs sans fil True Wireless avec boîtier de charge.", emoji: "🎵" },
];

// ===== PANIER =====
let panier = JSON.parse(localStorage.getItem('panier') || '[]');

function sauvegarderPanier() {
  localStorage.setItem('panier', JSON.stringify(panier));
}

function ajouterAuPanier(id, fromModal = false) {
  const produit = PRODUITS.find(p => p.id === id);
  if (!produit) return;
  const existant = panier.find(p => p.id === id);
  if (existant) {
    existant.qte++;
  } else {
    panier.push({ ...produit, qte: 1 });
  }
  sauvegarderPanier();
  updateBadge();
  renderPanier();
  showToast(`✓ ${produit.nom} ajouté au panier`);
  if (fromModal) closeModal('modal-produit');
}

function supprimerDuPanier(id) {
  panier = panier.filter(p => p.id !== id);
  sauvegarderPanier();
  updateBadge();
  renderPanier();
}

function changerQte(id, delta) {
  const item = panier.find(p => p.id === id);
  if (!item) return;
  item.qte += delta;
  if (item.qte <= 0) return supprimerDuPanier(id);
  sauvegarderPanier();
  updateBadge();
  renderPanier();
}

function viderPanier() {
  panier = [];
  sauvegarderPanier();
  updateBadge();
  renderPanier();
}

function updateBadge() {
  const total = panier.reduce((s, p) => s + p.qte, 0);
  document.getElementById('badge-count').textContent = total;
}

function renderPanier() {
  const container = document.getElementById('panier-items');
  const footer = document.getElementById('panier-footer');
  const totalEl = document.getElementById('panier-total');

  if (panier.length === 0) {
    container.innerHTML = `<div class="panier-empty"><i class="fas fa-box-open"></i><p>Votre panier est vide</p></div>`;
    footer.style.display = 'none';
    return;
  }

  footer.style.display = 'block';
  container.innerHTML = panier.map(item => `
    <div class="panier-item">
      <div class="panier-item-emoji">${item.emoji}</div>
      <div class="panier-item-info">
        <div class="panier-item-name">${item.nom}</div>
        <div class="panier-item-prix">${formatPrix(item.prix)}</div>
        <div class="panier-item-qty">
          <button class="qty-btn" onclick="changerQte(${item.id}, -1)">−</button>
          <span class="qty-val">${item.qte}</span>
          <button class="qty-btn" onclick="changerQte(${item.id}, 1)">+</button>
        </div>
      </div>
      <button class="panier-item-del" onclick="supprimerDuPanier(${item.id})"><i class="fas fa-trash-alt"></i></button>
    </div>
  `).join('');

  const total = panier.reduce((s, p) => s + p.prix * p.qte, 0);
  totalEl.textContent = formatPrix(total);
}

// ===== COMMANDE WHATSAPP =====
function commanderWhatsapp() {
  if (panier.length === 0) {
    showToast('⚠️ Votre panier est vide !');
    return;
  }
  const paiement = document.getElementById('mode-paiement').value;
  if (!paiement) {
    showToast('⚠️ Choisissez un mode de paiement');
    return;
  }

  const total = panier.reduce((s, p) => s + p.prix * p.qte, 0);
  let msg = `🛍️ *Nouvelle Commande – MonShop*\n\n`;
  msg += `📋 *Détail de la commande :*\n`;
  panier.forEach(item => {
    msg += `• ${item.emoji} ${item.nom} × ${item.qte} = ${formatPrix(item.prix * item.qte)}\n`;
  });
  msg += `\n💰 *Total : ${formatPrix(total)}*\n`;
  msg += `💳 *Paiement : ${paiement}*\n\n`;
  msg += `📌 Veuillez confirmer ma commande et m'envoyer les instructions de paiement. Merci !`;

  const url = `https://wa.me/237698310991?text=${encodeURIComponent(msg)}`;
  window.open(url, '_blank');
}

// ===== PRODUITS RENDERING =====
function renderProduits(categorie = 'tous') {
  const grid = document.getElementById('produits-grid');
  const liste = categorie === 'tous' ? PRODUITS : PRODUITS.filter(p => p.cat === categorie);

  grid.innerHTML = liste.map(p => `
    <div class="produit-card" data-cat="${p.cat}" onclick="openProduitModal(${p.id})">
      <div class="card-img">${p.emoji}</div>
      <div class="card-body">
        <div class="card-cat">${p.cat}</div>
        <div class="card-name">${p.nom}</div>
        <div class="card-desc">${p.desc}</div>
        <div class="card-bottom">
          <div class="card-prix">${formatPrix(p.prix)} <span>FCFA</span></div>
          <button class="btn-add" onclick="event.stopPropagation(); ajouterAuPanier(${p.id})">
            <i class="fas fa-plus"></i> Ajouter
          </button>
        </div>
      </div>
    </div>
  `).join('');
}

function filtrer(cat, btn) {
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  renderProduits(cat);
}

// ===== MODAL PRODUIT =====
function openProduitModal(id) {
  const p = PRODUITS.find(prod => prod.id === id);
  if (!p) return;
  document.getElementById('modal-produit-content').innerHTML = `
    <div class="modal-prod-img">${p.emoji}</div>
    <div class="modal-prod-body">
      <div class="modal-prod-cat">${p.cat}</div>
      <div class="modal-prod-name">${p.nom}</div>
      <div class="modal-prod-desc">${p.desc}</div>
      <div class="modal-prod-prix">${formatPrix(p.prix)} FCFA</div>
      <div class="modal-btns">
        <button class="btn-add" onclick="ajouterAuPanier(${p.id}, true)">
          <i class="fas fa-shopping-bag"></i> Ajouter au panier
        </button>
        <a href="https://wa.me/237698310991?text=${encodeURIComponent(`Bonjour, je veux commander : ${p.emoji} ${p.nom} (${formatPrix(p.prix)} FCFA)`)}" 
           target="_blank" class="btn-whatsapp">
          <i class="fab fa-whatsapp"></i> Commander
        </a>
      </div>
    </div>
  `;
  openModal('modal-produit');
}

// ===== PANIER SIDEBAR =====
function togglePanier() {
  const sidebar = document.getElementById('panier-sidebar');
  const overlay = document.getElementById('panier-overlay');
  sidebar.classList.toggle('open');
  overlay.classList.toggle('open');
  document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
}

// ===== MODALS =====
function openModal(id) {
  document.getElementById(id).classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
  document.body.style.overflow = '';
}
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    document.querySelectorAll('.modal-overlay.open').forEach(m => m.classList.remove('open'));
    document.body.style.overflow = '';
  }
});

// ===== TOAST =====
let toastTimeout;
function showToast(msg) {
  let toast = document.getElementById('toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'toast';
    toast.className = 'toast';
    document.body.appendChild(toast);
  }
  toast.textContent = msg;
  toast.classList.add('show');
  clearTimeout(toastTimeout);
  toastTimeout = setTimeout(() => toast.classList.remove('show'), 2800);
}

// ===== NAVBAR SCROLL =====
window.addEventListener('scroll', () => {
  const nav = document.getElementById('navbar');
  if (window.scrollY > 50) {
    nav.style.background = 'rgba(10,10,10,0.98)';
  } else {
    nav.style.background = 'rgba(10,10,10,0.95)';
  }
});

// ===== MENU MOBILE =====
function toggleMenu() {
  const links = document.querySelector('.nav-links');
  links.style.display = links.style.display === 'flex' ? 'none' : 'flex';
  links.style.flexDirection = 'column';
  links.style.position = 'absolute';
  links.style.top = '70px';
  links.style.left = '0'; links.style.right = '0';
  links.style.background = '#0a0a0a';
  links.style.padding = '1.5rem 2rem';
  links.style.gap = '1.2rem';
}

// ===== FORMAT PRIX =====
function formatPrix(p) {
  return new Intl.NumberFormat('fr-CM').format(p) + ' FCFA';
}

// ===== INIT =====
document.addEventListener('DOMContentLoaded', () => {
  renderProduits();
  renderPanier();
  updateBadge();
});
