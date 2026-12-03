<?php
/**
 * TYPES DE CONTENU (CPT)
 */

if(!defined('ABSPATH')) {
    exist;
}

function pentasync_post_types() {
    // Produits
    register_post_type('products', [
        'labels' => ['name' => 'Produits', 'singular_name' => 'Produit', 'add_new' => 'Ajouter un produit'],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-store',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
        'show_in_rest' => true,
    ]);

    // Services
    register_post_type('services', [
        'labels' => ['name' => 'Services', 'singular_name' => 'Service'],
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-hammer',
        'supports' => ['title', 'editor', 'thumbnail'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'pentasync_post_types');

/* =========================
   TAXONOMIE PRODUITS
========================= */

function pentasync_product_taxonomy() {

    register_taxonomy('product_category', ['products'], [

        'labels' => [
            'name' => 'Catégories Produits',
            'singular_name' => 'Catégorie Produit',
            'search_items' => 'Rechercher une catégorie',
            'all_items' => 'Toutes les catégories',
            'edit_item' => 'Modifier la catégorie',
            'update_item' => 'Mettre à jour la catégorie',
            'add_new_item' => 'Ajouter une catégorie',
            'new_item_name' => 'Nouvelle catégorie',
            'menu_name' => 'Catégories',
        ],

        'hierarchical' => true,

        'public' => true,

        'show_admin_column' => true,

        'show_in_rest' => true,

        'rewrite' => [
            'slug' => 'categorie-produit'
        ]

    ]);

}

add_action('init', 'pentasync_product_taxonomy');