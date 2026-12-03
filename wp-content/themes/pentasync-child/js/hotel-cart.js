document.addEventListener('DOMContentLoaded', function () {
    'use strict';
    
    const CART_STORAGE_KEY = 'penta_hotel_cart';

    const currencySymbol = (typeof pentaHotelData !== 'undefined' && pentaHotelData.currencySymbol) 
        ? pentaHotelData.currencySymbol 
        : 'FCFA';

    function getCart() {
        return JSON.parse(localStorage.getItem(CART_STORAGE_KEY)) || [];
    }

    function saveCart(cart) {
        localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
        updateCartUI();
    }

    function updateCartUI() {
        const cart = getCart();
        const cartBar = document.getElementById('penta-cart-bar');
        const cartCount = document.getElementById('cart-count');
        const cartTotalText = document.getElementById('cart-total-text');
        const modalTotalText = document.getElementById('modal-cart-total');
        const cartItemsContainer = document.getElementById('cart-items-container');

        if (!cartBar) return;

        let totalItems = 0;
        let totalPrice = 0;

        if (cartItemsContainer) {
            cartItemsContainer.innerHTML = '';
        }

        if (cart.length === 0) {
            cartBar.style.display = 'none';
            if (cartItemsContainer) {
                cartItemsContainer.innerHTML = '<p class="empty-cart-msg" style="text-align:center; padding:20px; color:#888;">Votre panier de réservation est vide.</p>';
            }
        } else {
            cartBar.style.display = 'flex';

            cart.forEach((item, index) => {
                totalItems += item.qty;
                totalPrice += item.price * item.qty;

                if (cartItemsContainer) {
                    const itemRow = document.createElement('div');
                    itemRow.className = 'cart-item-row';
                    itemRow.setAttribute('data-id', item.id);
                    
                    const defaultPlaceholder = 'https://placehold.co/60x60/222222/ffffff?text=Chambre';
                    const imgSrc = (item.image && item.image.trim() !== '') ? item.image : defaultPlaceholder;

                    itemRow.innerHTML = `
                        <img src="${imgSrc}" alt="${item.title}" class="cart-item-thumb">
                        <div class="cart-item-info">
                            <span class="cart-item-title">${item.title}</span>
                            <span class="cart-item-price">${(item.price * item.qty).toLocaleString()} ${currencySymbol}</span>
                        </div>
                        <div class="cart-item-actions">
                            <button type="button" class="btn-qty-minus" data-index="${index}" title="Diminuer">
                                <i class="fa-solid fa-minus"></i>
                            </button>
                            <span class="cart-item-qty">${item.qty}</span>
                            <button type="button" class="btn-qty-plus" data-index="${index}" title="Augmenter">
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                        <button type="button" class="btn-remove-item" data-index="${index}" title="Supprimer">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    `;
                    cartItemsContainer.appendChild(itemRow);
                }
            });
        }

        if (cartCount) cartCount.textContent = totalItems;
        if (cartTotalText) cartTotalText.textContent = totalPrice.toLocaleString() + ' ' + currencySymbol;
        if (modalTotalText) modalTotalText.textContent = totalPrice.toLocaleString() + ' ' + currencySymbol;
    }

    // =========================================================================
    // 1. FORMULAIRE DE RÉSERVATION RAPIDE HÔTEL + ENREGISTREMENT MYSQL SÉCURISÉ
    // =========================================================================
    const quickBookForm = document.getElementById('hotel-quick-book');
    if (quickBookForm) {
        quickBookForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const checkin    = document.getElementById('hb-checkin') ? document.getElementById('hb-checkin').value : '';
            const checkout   = document.getElementById('hb-checkout') ? document.getElementById('hb-checkout').value : '';
            const roomType   = document.getElementById('hb-room-type') ? document.getElementById('hb-room-type').value : '';
            const roomsCount = document.getElementById('hb-rooms-count') ? document.getElementById('hb-rooms-count').value : '';
            const guests     = document.getElementById('hb-guests') ? document.getElementById('hb-guests').value : '';

            const bookingId = "HOTEL-RES-" + Math.floor(100000 + Math.random() * 900000);

            const hotelBookingPayload = {
                id_commande: bookingId,
                type_interaction: "Réservation Hôtel",
                table_canal: "Site Web Direct (Hôtel)",
                categorie: "Hébergement",
                nom_article: `Chambre: ${roomType} (${roomsCount} ch, ${guests} pers)`,
                quantite: parseInt(roomsCount) || 1,
                prix_unitaire: 0,
                total_ligne: 0,
                mode_paiement: "N/A"
            };

            const ajaxUrl = 'https://pentasyncdemo.orbiteplus.com/wp-admin/admin-ajax.php?action=save_pentasync_interaction';

            // Envoi ultra-fiable mobile/desktop avec keepalive
            try {
                fetch(ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(hotelBookingPayload),
                    keepalive: true
                }).catch(err => console.error("Erreur enregistrement réservation hôtel :", err));
            } catch (e) {
                console.log("Erreur catch :", e);
            }

            const waPhone = (typeof pentaHotelData !== 'undefined' && pentaHotelData.waNumber) 
                ? pentaHotelData.waNumber 
                : "237600000000";

            let rawTemplate = (typeof pentaHotelData !== 'undefined' && pentaHotelData.msgBooking) 
                ? pentaHotelData.msgBooking 
                : "🛎️ *DEMANDE DE RÉSERVATION DIRECTE*\n\n📅 *Date d'arrivée :* {checkin}\n📅 *Date de départ :* {checkout}\n🏨 *Type d'hébergement :* {room_type}\n🔑 *Nombre de chambres :* {rooms_count}\n👥 *Occupants :* {guests}";

            let template = rawTemplate.replace(/\\n/g, '\n');
            let message = template
                .replace(/{checkin}/g, checkin)
                .replace(/{checkout}/g, checkout)
                .replace(/{room_type}/g, roomType)
                .replace(/{rooms_count}/g, roomsCount)
                .replace(/{guests}/g, guests);

            const waUrl = `https://wa.me/${waPhone.replace(/[^0-9]/g, '')}?text=${encodeURIComponent(message)}`;
            
            setTimeout(function() {
                window.location.href = waUrl;
            }, 300);
        });
    }

    // =========================================================================
    // 2. ÉCOUTEUR GLOBAL POUR LES CLICS (TABS, PANIER & MODAL) + MYSQL
    // =========================================================================
    document.addEventListener('click', function (e) {

        const tabBtn = e.target.closest('.hotel-tab-btn');
        if (tabBtn) {
            e.preventDefault();
            const targetId = tabBtn.getAttribute('data-target');

            document.querySelectorAll('.hotel-tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.hotel-tab-pane').forEach(pane => pane.classList.remove('active'));

            tabBtn.classList.add('active');
            const targetPane = document.getElementById(targetId);
            if (targetPane) {
                targetPane.classList.add('active');
            }
            return;
        }

        const btnAdd = e.target.closest('.btn-add-hotel-cart-js');
        if (btnAdd) {
            e.preventDefault();
            const id = btnAdd.getAttribute('data-id');
            const title = btnAdd.getAttribute('data-title');
            const price = parseFloat(btnAdd.getAttribute('data-price')) || 0;
            const image = btnAdd.getAttribute('data-image') || '';

            let cart = getCart();
            const existingIndex = cart.findIndex(item => item.id === id);

            if (existingIndex > -1) {
                cart[existingIndex].qty += 1;
            } else {
                cart.push({ id, title, price, image, qty: 1 });
            }

            saveCart(cart);

            const originalText = btnAdd.innerHTML;
            btnAdd.innerHTML = 'Ajouté ! <i class="fa-solid fa-check"></i>';
            btnAdd.style.background = '#28a745';
            setTimeout(() => {
                btnAdd.innerHTML = originalText;
                btnAdd.style.background = '';
            }, 1200);
            return;
        }

        const btnPlus = e.target.closest('.btn-qty-plus');
        if (btnPlus) {
            const index = parseInt(btnPlus.getAttribute('data-index'));
            let cart = getCart();
            if (cart[index]) {
                cart[index].qty += 1;
                saveCart(cart);
            }
            return;
        }

        const btnMinus = e.target.closest('.btn-qty-minus');
        if (btnMinus) {
            const index = parseInt(btnMinus.getAttribute('data-index'));
            let cart = getCart();
            if (cart[index]) {
                if (cart[index].qty > 1) {
                    cart[index].qty -= 1;
                } else {
                    cart.splice(index, 1);
                }
                saveCart(cart);
            }
            return;
        }

        const btnRemove = e.target.closest('.btn-remove-item');
        if (btnRemove) {
            const index = parseInt(btnRemove.getAttribute('data-index'));
            let cart = getCart();
            cart.splice(index, 1);
            saveCart(cart);
            return;
        }

        if (e.target.closest('#open-cart-modal')) {
            const modal = document.getElementById('penta-cart-modal');
            if (modal) modal.style.display = 'flex';
            return;
        }

        if (e.target.closest('#close-cart-modal') || e.target.classList.contains('cart-modal')) {
            const modal = document.getElementById('penta-cart-modal');
            if (modal) modal.style.display = 'none';
            return;
        }

        if (e.target.closest('#btn-clear-cart') || e.target.closest('#btn-empty-cart-modal')) {
            if (confirm('Voulez-vous vraiment vider votre panier ?')) {
                saveCart([]);
                const modal = document.getElementById('penta-cart-modal');
                if (modal) modal.style.display = 'none';
            }
            return;
        }

        // --- VALIDATION DU PANIER HÔTEL + ENREGISTREMENT MYSQL GROUPÉ ---
        if (e.target.closest('#btn-send-whatsapp-cart')) {
            const cart = getCart();
            if (cart.length === 0) return;

            const orderId = "HOTEL-CART-" + Math.floor(100000 + Math.random() * 900000);
            let itemsList = [];
            let total = 0;

            cart.forEach(item => {
                const subtotal = item.price * item.qty;
                total += subtotal;
                itemsList.push(`* ${item.title} (x${item.qty}) : ${subtotal.toLocaleString()} ${currencySymbol}`);
            });

            // Payload global pour l'hôtel (avec gestion du tableau items si votre back-end le gère, ou boucle propre)
            const hotelGlobalPayload = {
                id_commande: orderId,
                type_interaction: "Commande Panier Hôtel",
                table_canal: "Site Web Direct (Hôtel)",
                mode_paiement: "Mobile Money",
                items: cart
            };

            const ajaxUrl = 'https://pentasyncdemo.orbiteplus.com/wp-admin/admin-ajax.php?action=save_pentasync_interaction';

            // Envoi ultra-fiable sécurisé avec keepalive pour mobile et desktop
            try {
                fetch(ajaxUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(hotelGlobalPayload),
                    keepalive: true
                }).catch(err => console.error("Erreur enregistrement panier hôtel :", err));
            } catch (e) {
                console.log("Erreur catch :", e);
            }

            const waPhone = (typeof pentaHotelData !== 'undefined' && pentaHotelData.waNumber) 
                ? pentaHotelData.waNumber 
                : "237600000000";

            let rawTemplate = (typeof pentaHotelData !== 'undefined' && pentaHotelData.msgCart) 
                ? pentaHotelData.msgCart 
                : "🛎️ *NOUVELLE DEMANDE DE RÉSERVATION HÔTEL (PANIER)*\n----------------------------------\n{items}\n----------------------------------\n💰 *Total estimé :* {total}";

            let template = rawTemplate.replace(/\\n/g, '\n');
            let formattedTotal = `${total.toLocaleString()} ${currencySymbol}`;
            let message = template
                .replace(/{items}/g, itemsList.join('\n'))
                .replace(/{total}/g, formattedTotal);

            const waUrl = `https://wa.me/${waPhone.replace(/[^0-9]/g, '')}?text=${encodeURIComponent(message)}`;
            
            saveCart([]);
            const modal = document.getElementById('penta-cart-modal');
            if (modal) modal.style.display = 'none';

            setTimeout(function() {
                window.location.href = waUrl;
            }, 300);
        }
    });

    updateCartUI();
});