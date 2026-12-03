# 🚀 PentaSync — Plateforme Web Mobile-First, Thème WordPress Premium & Dashboard Analytics en Temps Réel

> **Auteur :** PentaSync  
> **Version :** v1.0  
> **Licence :** Commerciale Standard  
> **Contact / Support :** contact@pentasync.digital | WhatsApp : +237 691 373 864

---

## 📋 Présentation Générale

**PentaSync** est une solution web hybride *mobile-first*, moderne, ultra-rapide et tout-en-un. Elle transforme tout site vitrine ou e-commerce en une plateforme interactive permettant la prise de commande et de réservation directes sur **WhatsApp Business**, couplée à un **système de suivi analytique en temps réel** (anti-coulage).

Conçu spécifiquement pour les **Restaurants, Snacks, Fast-Foods, Hôtels, Résidences meublées et Boutiques en ligne**, PentaSync combine une expérience client fluide sans application à télécharger (via QR Code sur table ou présentoir) avec un outil de gestion financière complet à la racine du projet.

La couche CMS est entièrement administrable sans compétences techniques avancées grâce aux **Custom Fields natifs WordPress**, à **WooCommerce** et à la compatibilité totale avec **Elementor**.

---

## 📸 Aperçu de l'Interface & Fonctionnalités

### 1. Tableau de Bord Analytics en Temps Réel & Anti-Coulage (Module Racine)
![Dashboard Analytics](screenshots/04-page-tableau-bord-1.jpeg)
![Dashboard Analytics](screenshots/05-page-tableau-bord-2.jpeg)
*Suivi en direct du chiffre d'affaires, du panier moyen, de la répartition par canal (QR Code sur table vs Web Direct) et de la ventilation des encaissements (Cash vs Mobile Money / Orange Money).*

### 2. Interface de Validation & Gestion des Commandes
![Validation des Commandes](screenshots/03-page-valider-commande.jpeg)
![Page Commande](screenshots/02-page-commande.jpeg)
*Module d'administration permettant de vérifier les paiements reçus et d'incrémenter la caisse en attente.*

### 3. Expérience Client Mobile-First & Mode Sombre
![Interface Mobile QR Code](screenshots/01-accueil-resto.jpeg)
*Navigation fluide en Mode Sombre : scan du QR Code, sélection des produits/chambres et transfert du ticket de commande structuré vers WhatsApp.*

---

## 🏗️ Architecture & Structure du Projet

Le projet PentaSync adopte une architecture modulaire et hybride, séparant la couche vitrine/gestion de contenu du moteur d'analyse temps réel :

```bash
pentasync-project/
├── themes/
│   ├── pentasync/              # Thème WordPress principal (Catalogues, Menus, Formulaires)
│   └── pentasync-child/        # Thème enfant - Personnalisation, mode sombre
│       └── demo-data/          # 3 packs de démo prêts à importer
│           ├── hotel/          # Hôtels & Résidences meublées
│           │   ├── content.xml
│           │   ├── customizer.dat
│           │   └── screenshot.png
│           ├── resto/          # Restaurants
│           │   ├── content.xml
│           │   ├── customizer.dat
│           │   └── screenshot.png
│           └── snack/          # Snacks & Fast-Foods
│               ├── content.xml
│               ├── customizer.dat
│               └── screenshot.png
├── dashboard-mobile.php        # App/Module autonome à la racine (Suivi CA en temps réel, KPI, Caisses)
├── generer-json-auto.php       # Génère automatiquement le JSON pour PowerBI Desktop
├── valider-commandes.php       # Module de validation des commandes
├── exports-data/
│   └── ventes-live.json        # Fichier unique généré automatiquement - Données ventes en temps réel lues par PowerBI
├── screenshots/                # Captures d'écran et visuels pour la documentation
│   ├── 01-accueil-resto.jpeg
│   ├── 02-page-commande.jpeg
│   ├── 03-page-valider-commande.jpeg
│   ├── 04-page-tableau-bord-1.jpeg
│   └── 05-page-tableau-bord-2.jpeg
└── README.md                   # Documentation complète du projet
```

---

## 🔥 Caractéristiques & Valeur Métier

- 📲 **Commandes & Réservations WhatsApp en 1 Clic :** Le client sélectionne ses produits/chambres et génère automatiquement un message WhatsApp structuré prêt à l'envoi.
- 📊 **Tableau de Bord & Analytics en Temps Réel :** Calcul dynamique du CA total, du panier moyen, du volume de commandes et analyse comparative des canaux (Table vs Web).
- 🔐 **Contrôle Anti-Coulage & Encaissements :** Suivi instantané des modes de règlement (Cash vs Mobile Money / Orange Money) pour une transparence totale de la caisse.
- ⚡ **Vitesse Éclair & SEO :** Temps de chargement < 2 secondes, architecture légère, sans extensions lourdes inutiles.
- ⚙️ **Back-Office Simplifié :** Gestion dynamique des prix, catégories et disponibilités via les Custom Fields et l'outil de personnalisation WordPress.
- 📱 **Mobile-First & Design Sombre :** Ergonomie pensée pour smartphone avec une esthétique Dark Mode tendance et lisible.
- 💰 **Modèle Sans Abonnement :** Aucune commission prélevée sur les transactions.

---

## 🛠️ Stack & Spécifications Techniques

- **Back-End CMS :** WordPress Core (PHP 8+), Custom Fields natifs, WooCommerce API.
- **Module Business Analytics (Racine) :** Scripts autonome PHP (`dashboard-mobile.php`, `generer-json-auto.php`) de traitement des événements de vente, gestion des métriques financières et génération du flux JSON pour PowerBI.
- **Front-End & UI :** JavaScript (ES6+), HTML5, CSS3 / Flexbox (Responsive & Dark Mode natif).
- **Intégrations :** WhatsApp Business API (Payloads de commande automatisés), Elementor (Free/Pro), PowerBI Desktop.
- **Base de données :** MySQL 5.7+ / MariaDB 10.3+.

---

## 🚀 Guide d'Installation Pas à Pas

### Étape 1 — Déploiement des Thèmes WordPress
1. Connectez-vous au tableau de bord WordPress.
2. Rendez-vous dans : **Apparence → Thèmes → Ajouter → Téléverser un thème**.
3. Téléversez et installez `pentasync.zip` *(ne pas l'activer immédiatement)*.
4. Téléversez et installez `pentasync-child.zip`.
5. Activez le **Thème Enfant (PentaSync Child)** afin de préserver vos personnalisations lors des mises à jour.

### Étape 2 — Importation du Contenu de Démo (`demo-data/`)
1. Allez dans : **Outils → Importer → WordPress**.
2. Choisissez le pack qui correspond à votre activité dans `themes/pentasync-child/demo-data/` :
   - `hotel/` : Pour Hôtels et Résidences meublées
   - `resto/` : Pour Restaurants
   - `snack/` : Pour Snacks et Fast-Foods
3. Importez le fichier `content.xml` du dossier choisi.
4. Importez ensuite le fichier `customizer.dat` pour récupérer les couleurs, logos et réglages WhatsApp de la démo.
5. Attribuez les éléments à un compte administrateur et validez l'importation.

### Étape 3 — Configuration du Module Analytics à la Racine
1. Vérifiez que `dashboard-mobile.php` et `valider-commandes.php` sont bien accessibles à la racine de votre installation.
2. Assurez-vous que le dossier `exports-data/` possède les droits d'écriture pour permettre la mise à jour automatique du fichier `ventes-live.json`.
3. Configurez vos numéros de réception WhatsApp et les paramètres de caisse.

---

## ⚙️ Personnalisation & Réglages

La configuration visuelle s'effectue directement depuis l'outil de personnalisation WordPress :

`Apparence → Personnaliser`

**Options configurables en temps réel :**
- Identity & Logos (Dark/Light variants)
- Palette de couleurs principales (`#0F0F0F`, `#E50914`, etc.)
- Numéro WhatsApp professionnel de réception
- Textes et CTA des boutons de commande
- Modèles d'affichage pour Restauration et Hôtellerie

---

## 📞 Support & Licence

- **Développeur / Éditeur :** PentaSync Digital Solutions
- **Contact :** `contact@pentasync.digital` | **Tel / WhatsApp :** `+237 691 373 864`
- **Licence :** Distribué sous licence commerciale standard. La revente, distribution ou copie non autorisée du code source est strictement interdite.

---
*PentaSync v1.0 — Conçu pour digitaliser et sécuriser l'activité commerciale des établissements de restauration, d'hôtellerie et de vente directe.*