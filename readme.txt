=== Karlflow Widget ===
Contributors: karlflow
Tags: chatbot, quote, lead generation, contact form, artisan
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 0.3.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ajoute le widget Karlflow sur votre site WordPress pour qualifier les demandes clients et generer des devis.

== Description ==

Karlflow Widget ajoute automatiquement le script public Karlflow dans le footer de votre site WordPress.
Le widget permet aux visiteurs de decrire leur projet, de laisser leurs coordonnees et de transmettre une demande de devis a l'artisan configure dans Karlflow.

Le plugin ne demande pas de token artisan dans WordPress. Karlflow identifie le bon compte a partir du domaine du site, qui doit etre renseigne et autorise dans les reglages Karlflow.

= Fonctionnalites =

* Installation sans token artisan dans WordPress.
* Resolution automatique du compte Karlflow a partir du domaine autorise.
* Chargement du widget depuis `https://www.karlflow.fr/widget/chatbot.js`.
* Page de configuration dans Reglages > Karlflow Widget pour verifier l'URL Karlflow.
* Injection automatique du widget sur les pages publiques.

= Service externe =

Ce plugin utilise le service Karlflow, edite par Karlflow.

Lorsque le widget est affiche ou utilise, le navigateur du visiteur contacte `https://www.karlflow.fr` pour charger le script du widget et echanger avec les API Karlflow.
Les donnees transmises peuvent inclure le domaine du site, les messages saisis dans le widget, les coordonnees fournies par le visiteur et les informations necessaires a la generation d'une demande de devis.

Le service externe est necessaire au fonctionnement du widget.

Conditions d'utilisation : https://www.karlflow.fr/cgv
Politique de confidentialite : https://www.karlflow.fr/politique-confidentialite

== Installation ==

1. Installez le plugin depuis le fichier ZIP ou copiez le dossier `karlflow-widget` dans `/wp-content/plugins/`.
2. Activez l'extension depuis le menu Extensions de WordPress.
3. Dans Karlflow, renseignez le domaine exact du site WordPress dans les reglages du widget.
4. Optionnel : allez dans Reglages > Karlflow Widget pour verifier l'URL Karlflow.

== Frequently Asked Questions ==

= Dois-je coller un token Karlflow dans WordPress ? =

Non. Le plugin est generique : Karlflow identifie le bon compte a partir du domaine autorise.

= Pourquoi le widget n'apparait pas ? =

Verifiez que :

* le plugin est actif ;
* l'URL Karlflow est `https://www.karlflow.fr` ou une URL fournie par Karlflow ;
* le domaine exact du site WordPress est renseigne dans Karlflow ;
* le theme WordPress appelle bien `wp_footer()`.

= Puis-je modifier l'URL Karlflow ? =

Oui, dans Reglages > Karlflow Widget. Ne modifiez ce champ que si Karlflow vous le demande.

== Changelog ==

= 0.3.1 =
* Utilise `https://www.karlflow.fr` comme URL Karlflow par defaut.
* Complete la documentation WordPress.org du service externe Karlflow.

= 0.3.0 =
* Injection du widget generique via resolution automatique par domaine.
