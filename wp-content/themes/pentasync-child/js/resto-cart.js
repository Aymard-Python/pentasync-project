document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // --------------------------------------------------
    // Configuration & Localisation (Variables PHP)
    // --------------------------------------------------
    const settings = window.restoCartSettings || {};
    const whatsappBaseNumber = settings.whatsappNumber || '';
    const currencySymbol = settings.currencySymbol || '';

    // Modèles de messages dynamiques par défaut
    const msgOrderTemplate = settings.msgOrder || "🍽️ *NOUVELLE COMMANDE (EN LIGNE)*\n----------------------------------\n{items}----------------------------------\n💰 *Total estimé :* {total}\n\n_(Vous pouvez ajouter une précision ou modifier les quantités avant d'envoyer)_";
    const msgBookingTemplate = settings.msgBooking || "🥂 *DEMANDE DE RÉSERVATION DE TABLE*\n----------------------------------\n👤 *Nom :* {name}\n📞 *Téléphone :* {phone}\n👥 *Couverts :* {guests}\n📅 *Date :* {date}\n🕒 *Heure :* {time}\n📝 *Note :* {note}\n----------------------------------";

    // --------------------------------------------------
    // 1. Initialisation de AOS (Animate On Scroll)
    // --------------------------------------------------
    if (typeof AOS !== 'undefined') {
        AOS.init({ once: true, duration: 800 });
    }

    // --------------------------------------------------
    // 2. Section 3 : Plats Favoris (Bouton "Voir plus")
    // --------------------------------------------------
    const loadMoreBtn = document.getElementById('btn-load-more-resto');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            const hiddenCards = document.querySelectorAll('.fav-card-hidden');
            hiddenCards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.remove('fav-card-hidden');
                    card.classList.add('fav-card-animated');
                }, index * 100);
            });
            if (this.parentElement) {
                this.parentElement.style.display = 'none';
            }
        });
    }

    // --------------------------------------------------
    // 3. Section 7 : Formulaire de réservation WhatsApp + Enregistrement MySQL
    // --------------------------------------------------
    const bookingForm = document.getElementById('whatsapp-booking-form');
    if (bookingForm) {
        bookingForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const getValue = (id) => {
                const el = document.getElementById(id);
                return el ? el.value.trim() : '';
            };

            const name   = getValue('bk-name');
            const phone  = getValue('bk-phone');
            const email  = getValue('bk-email');
            const guests = getValue('bk-guests');
            const date   = getValue('bk-date');
            const time   = getValue('bk-time');
            const msg    = getValue('bk-message');

            const bookingId = "RES-" + Math.floor(100000 + Math.random() * 900000);

            const bookingPayload = {
                id_commande: bookingId,
                type_interaction: "Réservation",
                table_canal: "Formulaire Réservation Web",
                categorie: "Réservation",
                nom_article: `Réservation de Table (${guests} couverts)`,
                quantite: parseInt(guests) || 1,
                prix_unitaire: 0,
                total_ligne: 0,
                mode_paiement: "N/A"
            };

            const ajaxUrl = 'https://pentasyncdemo.orbiteplus.com/wp-admin/admin-ajax.php?action=save_pentasync_interaction';
            
            if (navigator.sendBeacon) {
                navigator.sendBeacon(ajaxUrl, new Blob([JSON.stringify(bookingPayload)], { type: 'application/json' }));
            } else {
                fetch(ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(bookingPayload),
                    keepalive: true
                }).catch(err => console.error("Erreur réservation :", err));
            }

            let template = msgBookingTemplate.replace(/\\n/g, '\n');
            let text = template
                .replace(/{name}/g, name)
                .replace(/{phone}/g, phone)
                .replace(/{email}/g, email)
                .replace(/{guests}/g, guests)
                .replace(/{date}/g, date)
                .replace(/{time}/g, time)
                .replace(/{note}/g, msg || 'Aucune');

            const cleanPhone = whatsappBaseNumber.replace(/[^0-9]/g, '');
            const waUrl = `https://wa.me/${cleanPhone}?text=${encodeURIComponent(text)}`;
            
            window.location.href = waUrl;
        });
    }

    // --------------------------------------------------
    // 4. Gestion du Panier Multi-Menu (WEB DIRECT vs SCAN QR TABLE)
    // --------------------------------------------------
    const urlParams = new URLSearchParams(window.location.search);
    const tableNumber = urlParams.get('table');

    let cart = [];
    try {
        cart = JSON.parse(localStorage.getItem('penta_resto_cart')) || [];
    } catch (err) {
        cart = [];
    }

    const modal = document.getElementById('penta-cart-modal');
    const openModalBtn = document.getElementById('open-cart-modal');
    const closeModalBtn = document.getElementById('close-cart-modal');

    function openModal() {
        if (modal) modal.style.display = 'flex';
    }

    function closeModal() {
        if (modal) modal.style.display = 'none';
    }

    if (openModalBtn) openModalBtn.addEventListener('click', openModal);
    if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    
    window.addEventListener('click', function(e) {
        if (e.target === modal) closeModal();
    });

    function updateCartUI() {
        const cartBar = document.getElementById('penta-cart-bar');
        const cartCount = document.getElementById('cart-count');
        const cartTotalText = document.getElementById('cart-total-text');
        const modalTotalText = document.getElementById('modal-cart-total');
        const itemsContainer = document.getElementById('cart-items-container');

        if (!cartBar) return;

        const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
        const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        const formattedTotal = `${totalPrice.toLocaleString()} ${currencySymbol}`;

        if (totalItems > 0) {
            cartBar.style.display = 'flex';
            if (cartCount) cartCount.innerText = totalItems;
            if (cartTotalText) cartTotalText.innerText = formattedTotal;
            if (modalTotalText) modalTotalText.innerText = formattedTotal;
            document.body.classList.add('cart-active');
        } else {
            cartBar.style.display = 'none';
            document.body.classList.remove('cart-active');
            closeModal();
        }

        if (itemsContainer) {
            if (cart.length === 0) {
                itemsContainer.innerHTML = '<p class="empty-cart-msg">Votre panier est vide.</p>';
            } else {
                let html = '';
                cart.forEach(item => {
                    const itemTotal = item.price * item.qty;
                    const defaultPlaceholder = 'https://placehold.co/60x60/222222/ffffff?text=Plat';
                    const imgSrc = (item.image && item.image.trim() !== '') ? item.image : defaultPlaceholder;

                    html += `
                        <div class="cart-item-row" data-id="${item.id}">
                            <img src="${imgSrc}" alt="${item.title}" class="cart-item-thumb">
                            <div class="cart-item-info">
                                <span class="cart-item-title">${item.title}</span>
                                <span class="cart-item-price">${itemTotal.toLocaleString()} ${currencySymbol}</span>
                            </div>
                            <div class="cart-item-actions">
                                <button class="btn-qty-minus" data-id="${item.id}" type="button"><i class="fa-solid fa-minus"></i></button>
                                <span class="cart-item-qty">${item.qty}</span>
                                <button class="btn-qty-plus" data-id="${item.id}" type="button"><i class="fa-solid fa-plus"></i></button>
                            </div>
                            <button class="btn-remove-item" data-id="${item.id}" title="Supprimer" type="button">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    `;
                });
                itemsContainer.innerHTML = html;
            }
        }
    }

    function clearCart() {
        if (confirm('Voulez-vous vraiment vider tout le panier ?')) {
            cart = [];
            localStorage.removeItem('penta_resto_cart');
            updateCartUI();
        }
    }

    const clearBtnBar = document.getElementById('btn-clear-cart');
    const clearBtnModal = document.getElementById('btn-empty-cart-modal');
    if (clearBtnBar) clearBtnBar.addEventListener('click', clearCart);
    if (clearBtnModal) clearBtnModal.addEventListener('click', clearCart);

    const itemsContainer = document.getElementById('cart-items-container');
    if (itemsContainer) {
        itemsContainer.addEventListener('click', function(e) {
            const targetBtn = e.target.closest('[data-id]');
            if (!targetBtn) return;

            const id = targetBtn.getAttribute('data-id');
            const itemIndex = cart.findIndex(item => item.id === id);
            if (itemIndex === -1) return;

            if (e.target.closest('.btn-qty-plus')) {
                cart[itemIndex].qty += 1;
            } else if (e.target.closest('.btn-qty-minus')) {
                cart[itemIndex].qty -= 1;
                if (cart[itemIndex].qty <= 0) cart.splice(itemIndex, 1);
            } else if (e.target.closest('.btn-remove-item')) {
                cart.splice(itemIndex, 1);
            }

            localStorage.setItem('penta_resto_cart', JSON.stringify(cart));
            updateCartUI();
        });
    }

    document.addEventListener('click', function(e) {
        const button = e.target.closest('.btn-add-cart-js');
        if (!button) return;

        e.preventDefault();
        e.stopPropagation();

        const id = button.getAttribute('data-id');
        const title = button.getAttribute('data-title');
        const image = button.getAttribute('data-image') || '';
        
        let rawPriceAttr = button.getAttribute('data-price') || '0';
        rawPriceAttr = rawPriceAttr.replace(',', '.').replace(/[^0-9.]/g, '');
        const price = parseFloat(rawPriceAttr) || 0;

        const existingIndex = cart.findIndex(item => item.id === id);
        if (existingIndex > -1) {
            cart[existingIndex].qty += 1;
        } else {
            cart.push({ id, title, price, image, qty: 1 });
        }

        localStorage.setItem('penta_resto_cart', JSON.stringify(cart));
        updateCartUI();

        const originalHtml = button.innerHTML;
        button.innerHTML = '<i class="fa-solid fa-check"></i>';
        button.style.transform = 'scale(1.2)';
        
        setTimeout(() => {
            button.innerHTML = originalHtml;
            button.style.transform = 'scale(1)';
        }, 600);
    });

    const sendBtn = document.getElementById('btn-send-whatsapp-cart');
    if (sendBtn) {
        sendBtn.addEventListener('click', function(e) {
            e.preventDefault(); 
            if (cart.length === 0) return;

            let itemsList = '';
            let total = 0;
            const orderId = "CMD-" + Math.floor(100000 + Math.random() * 900000);

            const currentTable = tableNumber ? `Table ${tableNumber} (QR)` : "En Ligne / WhatsApp Direct";
            const interactionType = tableNumber ? "Commande Sur Place" : "Commande En Ligne";

            cart.forEach(item => {
                const itemTotal = item.price * item.qty;
                total += itemTotal;
                itemsList += `* ${item.qty}x ${item.title}`;
                if (item.price > 0) {
                    itemsList += ` (${itemTotal.toLocaleString()} ${currencySymbol})`;
                }
                itemsList += `\n`;
            });

            const globalPayload = {
                id_commande: orderId,
                type_interaction: interactionType,
                table_canal: currentTable,
                mode_paiement: "Mobile Money",
                items: cart
            };

            const ajaxUrl = 'https://pentasyncdemo.orbiteplus.com/wp-admin/admin-ajax.php?action=save_pentasync_interaction';

            // --- ENREGISTREMENT UNIQUE ET SÉCURISÉ (Plus de duplication) ---
            try {
                fetch(ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(globalPayload),
                    keepalive: true // Garantit que la requête survit à la redirection vers WhatsApp sur mobile
                }).catch(err => console.log("Erreur fetch :", err));
            } catch (e) {
                console.log("Erreur catch :", e);
            }

            // Préparation propre du message WhatsApp
            const formattedTotal = `${total.toLocaleString()} ${currencySymbol}`;
            let message = "";

            if (tableNumber) {
                message = `🍽️ *NOUVELLE COMMANDE - TABLE ${tableNumber}*\n----------------------------------\n` + 
                          itemsList + 
                          `----------------------------------\n💰 *Total estimé :* ${formattedTotal}`;
            } else {
                let template = msgOrderTemplate.replace(/\\n/g, '\n');
                message = template.replace(/{items}/g, itemsList).replace(/{total}/g, formattedTotal);
            }

            const cleanPhone = whatsappBaseNumber.replace(/[^0-9]/g, '');
            const waUrl = `https://wa.me/${cleanPhone}?text=${encodeURIComponent(message)}`;
            
            // Vidage du panier
            localStorage.removeItem('penta_resto_cart');
            cart = [];
            updateCartUI();

            // Délai de sécurité pour laisser partir la requête réseau unique avant redirection
            setTimeout(function() {
                window.location.href = waUrl; 
            }, 300);
        });
    }

    // --------------------------------------------------
    // 5. Section 5 : Filtrage & Pagination des plats
    // --------------------------------------------------
    const itemsPerPage = 4;
    const paginationContainer = document.getElementById("menu-pagination");
    const menuList = document.querySelector(".menu-lines-list");

    if (menuList && paginationContainer) {
        let currentFilter = "all";
        let currentPage = 1;

        function applyFilterAndPagination() {
            const allItems = Array.from(menuList.querySelectorAll(".menu-line-row"));
            
            const visibleItems = allItems.filter(item => {
                const itemCategories = (item.getAttribute("data-category") || "").split(" ");
                return currentFilter === "all" || itemCategories.includes(currentFilter);
            });

            const totalPages = Math.ceil(visibleItems.length / itemsPerPage);
            if (currentPage > totalPages || currentPage < 1) currentPage = 1;

            const start = (currentPage - 1) * itemsPerPage;
            const end = start + itemsPerPage;

            allItems.forEach(item => item.style.display = "none");
            visibleItems.slice(start, end).forEach(item => item.style.display = "flex");

            renderPaginationControls(totalPages);
        }

        function renderPaginationControls(totalPages) {
            paginationContainer.innerHTML = "";
            if (totalPages <= 1) return;

            const prevBtn = document.createElement("button");
            prevBtn.type = "button";
            prevBtn.classList.add("menu-page-btn");
            prevBtn.innerHTML = "‹";
            prevBtn.disabled = (currentPage === 1);
            prevBtn.addEventListener("click", function() {
                currentPage--;
                applyFilterAndPagination();
            });
            paginationContainer.appendChild(prevBtn);

            for (let i = 1; i <= totalPages; i++) {
                const pageBtn = document.createElement("button");
                pageBtn.type = "button";
                pageBtn.classList.add("menu-page-btn");
                pageBtn.innerText = i;
                if (i === currentPage) pageBtn.classList.add("active");

                pageBtn.addEventListener("click", function() {
                    currentPage = i;
                    applyFilterAndPagination();
                });
                paginationContainer.appendChild(pageBtn);
            }

            const nextBtn = document.createElement("button");
            nextBtn.type = "button";
            nextBtn.classList.add("menu-page-btn");
            nextBtn.innerHTML = "›";
            nextBtn.disabled = (currentPage === totalPages);
            nextBtn.addEventListener("click", function() {
                currentPage++;
                applyFilterAndPagination();
            });
            paginationContainer.appendChild(nextBtn);
        }

        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                currentFilter = this.getAttribute('data-filter') || "all";
                currentPage = 1; 
                applyFilterAndPagination();
            });
        });

        applyFilterAndPagination();
    }

    updateCartUI();
});