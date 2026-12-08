# 🚀 PentaSync — Mobile-First Web Platform, Premium WordPress Theme & Real-Time Analytics Dashboard

> **Author:** PentaSync  
> **Version:** v1.0  
> **License:** Standard Commercial  
> **Contact / Support:** contact@pentasync.digital | WhatsApp: +237 691 373 864  
> **Live Demo Platform:** [https://pentasyncdemo.orbiteplus.com/](https://pentasyncdemo.orbiteplus.com/)

---

## 🌐 Project Overview (English Summary)

**PentaSync** is a modern, lightweight, mobile-first web solution designed to transform showcase websites and online stores into interactive ordering and reservation platforms. It enables direct ordering via **WhatsApp Business** combined with a **real-time backend analytics dashboard** to monitor revenue, track payment channels, and prevent internal loss/leakage.

Built specifically for **Restaurants, Fast-Food Outlets, Hotels, Furnished Rentals, and E-commerce Stores**, PentaSync provides a frictionless customer experience (QR Code ordering without downloading any apps) alongside a robust financial tracking module built at the project root.

The live interactive demo is accessible at: **[https://pentasyncdemo.orbiteplus.com/](https://pentasyncdemo.orbiteplus.com/)**

---

## 📋 Présentation Générale (Français)

**PentaSync** est une solution web hybride *mobile-first*, moderne, ultra-rapide et tout-en-un. Elle transforme tout site vitrine ou e-commerce en une plateforme interactive permettant la prise de commande et de réservation directes sur **WhatsApp Business**, couplée à un **système de suivi analytique en temps réel** (anti-coulage).

🔗 **Démo en ligne :** [https://pentasyncdemo.orbiteplus.com/](https://pentasyncdemo.orbiteplus.com/)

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

## 🔥 Key Features / Caractéristiques

- 📲 **WhatsApp Ordering:** Instant order generation sent directly to WhatsApp Business payload.
- 📊 **Real-Time Analytics:** Dynamic revenue tracking, average order value, and source analytics.
- 🔐 **Anti-Fraud Controls:** Payment method segregation (Cash vs Mobile Money / Orange Money).
- ⚡ **Lightning Fast:** Load time < 2 seconds with clean lightweight architecture.
- 💰 **Direct Revenue Link:** Accessible directly via [https://pentasyncdemo.orbiteplus.com/](https://pentasyncdemo.orbiteplus.com/).

---

## 🛠️ Tech Stack / Spécifications Techniques

- **Back-End CMS:** WordPress Core (PHP 8+), Custom Fields, WooCommerce API.
- **Business Analytics Module:** Autonomous PHP scripts (`dashboard-mobile.php`, `generer-json-auto.php`) feeding dynamic JSON streams into PowerBI Desktop.
- **Front-End & UI:** JavaScript (ES6+), HTML5, CSS3 / Flexbox (Responsive Dark Mode).
- **Integrations:** WhatsApp Business API, Elementor, PowerBI Desktop.
- **Database:** MySQL 5.7+ / MariaDB 10.3+.

---

## 📞 Support & License

- **Developer / Publisher:** PentaSync Digital Solutions
- **Contact:** `contact@pentasync.digital` | **Tel / WhatsApp:** `+237 691 373 864`
- **Demo:** [https://pentasyncdemo.orbiteplus.com/](https://pentasyncdemo.orbiteplus.com/)
- **License:** Distributed under standard commercial license. Unauthorized redistribution is prohibited.

---
*PentaSync v1.0 — Designed to digitalize and secure retail, hospitality, and direct-sales businesses.*
