# Kastelgur

A tiny adventure in black & white.

Kastelgur is a small interactive story website built as a custom WordPress theme. Visitors explore a hand-drawn map of the land of Kastelgur, meet three questionable heroes and follow a short choose-your-path quest to the Tower at the edge of the world. It is a student project for Web Design and Development at FH JOANNEUM in Graz, made by Lia Golubenkova in 2026.

## About the website

The main page tells the beginning of the story and shows a large hand-drawn map. Question marks on the map mark eight places, such as the mountains, the village, the lake and the tower. On a computer a short description appears when you hover over a question mark, and on a phone it opens when you tap it.

The characters page introduces the warrior, the mage and the bard. When you hover over a hero, he bows, and when you click, he shows his action pose together with a short description.

The quest leads through four short steps, from the crossroad past a monster to the tower, where the story ends with a joke. A small counter remembers how many times a visitor has clicked "try again". The site also has an imprint page and works on both desktop and mobile, following the Figma design.

## How it is built

The theme is based on the FH JOANNEUM WordPress starter theme called projecttheme. It is a classic PHP theme with plain CSS and JavaScript and does not need a build step. It uses Advanced Custom Fields PRO and ACF Extended for the editable fields, Bootstrap 5 from the starter theme, and Yoast SEO for meta descriptions. The fonts are Jacquard 24 and Inter from Google Fonts. The design was made in Figma.

Each page has its own template file. The main page uses front-page.php, the characters page uses page-characters.php, the four quest steps use the page-quest files, and the imprint uses page-imprint.php. The Kastelgur settings, default texts and editable fields are in the configure folder, the styles are in assets/css, the interactions are in assets/js/kastelgur.js, and the map and hero images are in assets/images/kastelgur.

## Editing the content

All texts can be changed in WordPress without touching the code. The story text of each page is written in the normal page editor. Below the editor there are extra fields for the start button, the about section and the map places on the main page, for the heroes on the characters page, and for the buttons on the quest pages. Writing a word between [gothic] and [/gothic] shows it in red gothic letters.

## Installation

Copy the projecttheme folder into wp-content/themes, install and activate Advanced Custom Fields PRO and ACF Extended, and activate the theme. Then create the pages Home, Characters, Quest, Quest Monster, Quest Tower, Quest End and Imprint with the slugs characters, quest, quest-monster, quest-tower, quest-end and imprint. Set Home as the static homepage, choose "Post name" for the permalinks, and add Home, Characters and Quest to the main menu and Imprint to the footer menu. When WP Admin is opened for the first time, the empty pages are filled with the Kastelgur texts automatically.

## Credits

Concept, illustrations, design and texts by Lia Golubenkova. Starter theme by FH JOANNEUM.
